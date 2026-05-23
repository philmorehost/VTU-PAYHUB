<?php

namespace PayHub\Controllers;

use PayHub\Classes\Wallet;
use PayHub\Classes\APIProxy;

/**
 * Transaction Controller
 */
class TransactionController extends BaseController
{
    private $wallet;
    private $apiProxy;

    public function __construct($db, $auth)
    {
        parent::__construct($db, $auth);
        
        $this->apiProxy = new APIProxy($db, [
            'datagifting_api_key' => DATAGIFTING_API_KEY,
            'paystack_secret_key' => PAYSTACK_SECRET_KEY
        ]);
        
        $this->wallet = new Wallet($db, $this->apiProxy);
    }

    /**
     * Get transaction history
     */
    public function history()
    {
        $this->requireAuth();

        $userId = $this->auth->getUserId();
        $limit = $_GET['limit'] ?? 50;
        $offset = $_GET['offset'] ?? 0;

        $transactions = $this->db->fetchAll(
            "SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC LIMIT ? OFFSET ?",
            [$userId, $limit, $offset]
        );

        return $this->json(['data' => $transactions]);
    }

    /**
     * Buy airtime
     */
    public function buyAirtime()
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->json(['error' => 'Method not allowed'], 405);
        }

        try {
            $data = json_decode(file_get_contents('php://input'), true);

            $userId = $this->auth->getUserId();

            $transactionData = [
                'type' => 'airtime',
                'network' => $data['network'] ?? '',
                'phone' => $data['phone'] ?? '',
                'amount' => $data['amount'] ?? 0,
                'description' => "{$data['network']} Airtime"
            ];

            $result = $this->wallet->processTransaction($userId, $transactionData);

            return $this->json(['success' => true, 'data' => $result], 201);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Buy data
     */
    public function buyData()
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->json(['error' => 'Method not allowed'], 405);
        }

        try {
            $data = json_decode(file_get_contents('php://input'), true);

            $userId = $this->auth->getUserId();

            $transactionData = [
                'type' => 'data',
                'network' => $data['network'] ?? '',
                'phone' => $data['phone'] ?? '',
                'amount' => $data['amount'] ?? 0,
                'plan_id' => $data['plan_id'] ?? '',
                'description' => "{$data['size']} {$data['network']} Data"
            ];

            $result = $this->wallet->processTransaction($userId, $transactionData);

            return $this->json(['success' => true, 'data' => $result], 201);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Pay utility bill
     */
    public function payBill()
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->json(['error' => 'Method not allowed'], 405);
        }

        try {
            $data = json_decode(file_get_contents('php://input'), true);

            $userId = $this->auth->getUserId();

            $transactionData = [
                'type' => 'utility',
                'service' => $data['service'] ?? '',
                'customer_id' => $data['customer_id'] ?? '',
                'amount' => $data['amount'] ?? 0,
                'service_id' => $data['service_id'] ?? '',
                'description' => "Utility Bill - {$data['service']}"
            ];

            $result = $this->wallet->processTransaction($userId, $transactionData);

            return $this->json(['success' => true, 'data' => $result], 201);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }
    }
}
