<?php

namespace PayHub\Classes;

/**
 * Wallet Management
 * Handles balance operations, transactions, settlements
 */
class Wallet
{
    private $db;
    private $apiProxy;

    public function __construct($db, $apiProxy)
    {
        $this->db = $db;
        $this->apiProxy = $apiProxy;
    }

    /**
     * Get wallet by user ID
     */
    public function getWallet($userId)
    {
        return $this->db->fetchOne(
            "SELECT * FROM wallets WHERE user_id = ?",
            [$userId]
        );
    }

    /**
     * Get balance
     */
    public function getBalance($userId)
    {
        $wallet = $this->getWallet($userId);
        return $wallet ? $wallet['balance'] : 0;
    }

    /**
     * Fund wallet (top-up)
     */
    public function fundWallet($userId, $amount, $gateway = 'paystack')
    {
        if ($amount <= 0) {
            throw new \Exception("Invalid amount");
        }

        try {
            $this->db->beginTransaction();

            // Create payment record
            $paymentId = $this->db->insert('payments', [
                'user_id' => $userId,
                'amount' => $amount,
                'gateway' => $gateway,
                'status' => 'pending'
            ]);

            // Initialize with payment gateway
            if ($gateway === 'paystack') {
                $user = $this->db->fetchOne("SELECT email FROM users WHERE id = ?", [$userId]);
                $response = $this->apiProxy->initPaystackTransaction($user['email'], $amount, [
                    'payment_id' => $paymentId,
                    'user_id' => $userId
                ]);

                $this->db->update('payments',
                    ['payment_reference' => $response['data']['reference']],
                    ['id' => $paymentId]
                );
            }

            $this->db->commit();

            return [
                'payment_id' => $paymentId,
                'status' => 'pending'
            ];
        } catch (\Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    /**
     * Verify and credit wallet
     */
    public function verifyAndCredit($paymentId)
    {
        $payment = $this->db->fetchOne(
            "SELECT * FROM payments WHERE id = ?",
            [$paymentId]
        );

        if (!$payment) {
            throw new \Exception("Payment not found");
        }

        if ($payment['status'] !== 'pending') {
            throw new \Exception("Payment already processed");
        }

        try {
            $this->db->beginTransaction();

            // Verify with gateway
            if ($payment['gateway'] === 'paystack') {
                $response = $this->apiProxy->verifyPaystackPayment($payment['payment_reference']);
                
                if ($response['data']['status'] !== 'success') {
                    throw new \Exception("Payment verification failed");
                }
            }

            // Update payment status
            $this->db->update('payments',
                ['status' => 'completed', 'completed_at' => date('Y-m-d H:i:s')],
                ['id' => $paymentId]
            );

            // Credit wallet
            $this->db->update('wallets',
                [
                    'balance' => new \PDOExpression('balance + ' . $payment['amount']),
                    'lifetime_earned' => new \PDOExpression('lifetime_earned + ' . $payment['amount']),
                    'monthly_earned' => new \PDOExpression('monthly_earned + ' . $payment['amount'])
                ],
                ['user_id' => $payment['user_id']]
            );

            // Send email notification
            $this->sendNotification($payment['user_id'], 'wallet_funded', [
                'amount' => $payment['amount'],
                'reference' => $payment['payment_reference']
            ]);

            $this->db->commit();

            return true;
        } catch (\Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    /**
     * Debit wallet for transaction
     */
    public function debitWallet($userId, $amount, $transactionType, $description = '')
    {
        $wallet = $this->getWallet($userId);

        if ($wallet['balance'] < $amount) {
            throw new \Exception("Insufficient balance");
        }

        try {
            $this->db->beginTransaction();

            // Debit wallet
            $this->db->update('wallets',
                [
                    'balance' => new \PDOExpression('balance - ' . $amount),
                    'lifetime_spent' => new \PDOExpression('lifetime_spent + ' . $amount),
                    'monthly_spent' => new \PDOExpression('monthly_spent + ' . $amount),
                    'transaction_count' => new \PDOExpression('transaction_count + 1'),
                    'last_transaction_at' => date('Y-m-d H:i:s')
                ],
                ['user_id' => $userId]
            );

            $this->db->commit();

            return true;
        } catch (\Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    /**
     * Process transaction with cashback
     */
    public function processTransaction($userId, $transactionData)
    {
        $amount = $transactionData['amount'];
        $commission = $transactionData['commission'] ?? 0;
        $cashback = $this->calculateCashback($userId, $amount);

        try {
            $this->db->beginTransaction();

            // Debit wallet
            $this->debitWallet($userId, $amount + $commission, $transactionData['type']);

            // Create transaction record
            $transactionId = $this->db->insert('transactions', [
                'user_id' => $userId,
                'transaction_type' => $transactionData['type'],
                'network' => $transactionData['network'] ?? null,
                'amount' => $amount,
                'commission' => $commission,
                'cashback' => $cashback,
                'final_amount' => $amount + $commission,
                'recipient_phone' => $transactionData['phone'] ?? null,
                'description' => $transactionData['description'] ?? '',
                'status' => 'pending',
                'reference_id' => uniqid('TXN_')
            ]);

            // Process with API provider
            $apiResponse = $this->callProvider($transactionData);

            if ($apiResponse['status'] === 'success' || $apiResponse['status'] === 'pending') {
                $this->db->update('transactions',
                    [
                        'status' => 'processing',
                        'external_reference' => $apiResponse['transaction_id'] ?? null,
                        'gateway_used' => $apiResponse['provider'] ?? 'datagifting'
                    ],
                    ['id' => $transactionId]
                );

                // Credit cashback
                if ($cashback > 0) {
                    $this->db->update('wallets',
                        ['balance' => new \PDOExpression('balance + ' . $cashback)],
                        ['user_id' => $userId]
                    );
                }
            } else {
                // Failed transaction - refund user
                $this->db->update('wallets',
                    ['balance' => new \PDOExpression('balance + ' . ($amount + $commission))],
                    ['user_id' => $userId]
                );

                $this->db->update('transactions',
                    ['status' => 'failed', 'failure_reason' => $apiResponse['message'] ?? 'Transaction failed'],
                    ['id' => $transactionId]
                );
            }

            $this->db->commit();

            return [
                'transaction_id' => $transactionId,
                'status' => $apiResponse['status'],
                'reference' => $apiResponse['transaction_id'] ?? null
            ];
        } catch (\Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    /**
     * Calculate cashback
     */
    private function calculateCashback($userId, $amount)
    {
        $user = $this->db->fetchOne("SELECT kyc_level FROM users WHERE id = ?", [$userId]);
        $kycLevel = $user['kyc_level'] ?? 'L0';

        // Cashback rates by KYC level
        $rates = [
            'L0' => 0.005, // 0.5%
            'L1' => 0.01,  // 1%
            'L2' => 0.015, // 1.5%
            'L3' => 0.02   // 2%
        ];

        $rate = $rates[$kycLevel] ?? 0;
        return round($amount * $rate, 2);
    }

    /**
     * Call appropriate API provider
     */
    private function callProvider($transactionData)
    {
        $type = $transactionData['type'];
        $network = $transactionData['network'] ?? null;
        $phone = $transactionData['phone'] ?? null;
        $amount = $transactionData['amount'];

        try {
            if ($type === 'airtime') {
                return $this->apiProxy->processVTU($network, $phone, $amount, 'airtime');
            } elseif ($type === 'data') {
                return $this->apiProxy->purchaseData($network, $phone, $transactionData['plan_id'], $amount);
            } elseif ($type === 'utility') {
                return $this->apiProxy->payUtilityBill(
                    $transactionData['service'],
                    $transactionData['customer_id'],
                    $amount,
                    $transactionData['service_id']
                );
            }

            return ['status' => 'failed', 'message' => 'Unknown transaction type'];
        } catch (\Exception $e) {
            return ['status' => 'failed', 'message' => $e->getMessage()];
        }
    }

    /**
     * Send wallet notification
     */
    private function sendNotification($userId, $type, $data = [])
    {
        $user = $this->db->fetchOne("SELECT email FROM users WHERE id = ?", [$userId]);

        $templates = [
            'wallet_funded' => [
                'subject' => 'Wallet Funded Successfully',
                'template' => 'wallet_funded'
            ],
            'transaction_success' => [
                'subject' => 'Transaction Completed',
                'template' => 'transaction_success'
            ],
            'transaction_failed' => [
                'subject' => 'Transaction Failed',
                'template' => 'transaction_failed'
            ]
        ];

        if (isset($templates[$type])) {
            $this->db->insert('email_queue', [
                'user_id' => $userId,
                'recipient_email' => $user['email'],
                'subject' => $templates[$type]['subject'],
                'template_name' => $templates[$type]['template'],
                'template_data' => json_encode($data)
            ]);
        }
    }
}

/**
 * PDOExpression for raw SQL expressions
 */
class PDOExpression
{
    private $expression;

    public function __construct($expression)
    {
        $this->expression = $expression;
    }

    public function __toString()
    {
        return $this->expression;
    }
}
