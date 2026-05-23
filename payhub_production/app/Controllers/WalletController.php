<?php

namespace PayHub\Controllers;

use PayHub\Classes\Wallet;
use PayHub\Classes\APIProxy;

/**
 * Wallet Controller
 */
class WalletController extends BaseController
{
    private $wallet;

    public function __construct($db, $auth)
    {
        parent::__construct($db, $auth);
        
        $apiProxy = new APIProxy($db, [
            'datagifting_api_key' => DATAGIFTING_API_KEY,
            'paystack_secret_key' => PAYSTACK_SECRET_KEY
        ]);
        
        $this->wallet = new Wallet($db, $apiProxy);
    }

    /**
     * View wallet
     */
    public function view()
    {
        $this->requireAuth();
        
        $userId = $this->auth->getUserId();
        $wallet = $this->wallet->getWallet($userId);

        return $this->json(['data' => $wallet]);
    }

    /**
     * Get balance
     */
    public function getBalance()
    {
        $this->requireAuth();
        
        $userId = $this->auth->getUserId();
        $balance = $this->wallet->getBalance($userId);

        return $this->json(['balance' => $balance]);
    }

    /**
     * Fund wallet
     */
    public function fund()
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->json(['error' => 'Method not allowed'], 405);
        }

        try {
            $data = json_decode(file_get_contents('php://input'), true);

            $userId = $this->auth->getUserId();
            $result = $this->wallet->fundWallet(
                $userId,
                $data['amount'] ?? 0,
                $data['gateway'] ?? 'paystack'
            );

            return $this->json(['success' => true, 'data' => $result]);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Verify payment
     */
    public function verifyPayment()
    {
        $this->requireAuth();

        try {
            $paymentId = $_GET['payment_id'] ?? 0;
            $this->wallet->verifyAndCredit($paymentId);

            return $this->json(['success' => true]);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }
    }
}
