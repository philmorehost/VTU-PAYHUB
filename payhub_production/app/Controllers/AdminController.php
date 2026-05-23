<?php

namespace PayHub\Controllers;

/**
 * Admin Controller
 */
class AdminController extends BaseController
{
    /**
     * Admin dashboard
     */
    public function dashboard()
    {
        $this->requireAdmin();

        try {
            // Get KPIs
            $stats = [
                'total_users' => $this->db->fetchOne(
                    "SELECT COUNT(*) as count FROM users"
                )['count'],
                'total_transactions' => $this->db->fetchOne(
                    "SELECT COUNT(*) as count FROM transactions"
                )['count'],
                'total_volume' => $this->db->fetchOne(
                    "SELECT SUM(amount) as total FROM transactions WHERE status IN ('success', 'processing')"
                )['total'],
                'pending_kyc' => $this->db->fetchOne(
                    "SELECT COUNT(*) as count FROM users WHERE kyc_status = 'pending'"
                )['count']
            ];

            return $this->json(['data' => $stats]);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get users list
     */
    public function users()
    {
        $this->requireAdmin();

        try {
            $limit = $_GET['limit'] ?? 50;
            $offset = $_GET['offset'] ?? 0;
            $search = $_GET['search'] ?? '';

            $query = "SELECT * FROM users WHERE 1=1";
            $params = [];

            if ($search) {
                $query .= " AND (email LIKE ? OR phone LIKE ?)";
                $params = ["%{$search}%", "%{$search}%"];
            }

            $query .= " ORDER BY created_at DESC LIMIT ? OFFSET ?";
            $params[] = $limit;
            $params[] = $offset;

            $users = $this->db->fetchAll($query, $params);

            return $this->json(['data' => $users]);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Approve KYC
     */
    public function approveKYC()
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->json(['error' => 'Method not allowed'], 405);
        }

        try {
            $data = json_decode(file_get_contents('php://input'), true);
            $userId = $data['user_id'] ?? 0;
            $kycLevel = $data['kyc_level'] ?? 'L1';

            $this->db->update('users',
                [
                    'kyc_level' => $kycLevel,
                    'kyc_status' => 'verified',
                    'kyc_verified_at' => date('Y-m-d H:i:s')
                ],
                ['id' => $userId]
            );

            // Log audit
            $adminId = $this->auth->getUserId();
            $this->db->insert('audit_logs', [
                'admin_id' => $adminId,
                'action_type' => 'kyc_approved',
                'resource_type' => 'user',
                'resource_id' => $userId,
                'new_values' => json_encode(['kyc_level' => $kycLevel])
            ]);

            return $this->json(['success' => true]);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Credit user wallet
     */
    public function creditUser()
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->json(['error' => 'Method not allowed'], 405);
        }

        try {
            $data = json_decode(file_get_contents('php://input'), true);
            $userId = $data['user_id'] ?? 0;
            $amount = $data['amount'] ?? 0;
            $reason = $data['reason'] ?? 'Admin credit';

            $this->db->beginTransaction();

            // Update wallet
            $this->db->update('wallets',
                ['balance' => new \PDOExpression("balance + {$amount}")],
                ['user_id' => $userId]
            );

            // Log audit
            $adminId = $this->auth->getUserId();
            $this->db->insert('audit_logs', [
                'admin_id' => $adminId,
                'action_type' => 'wallet_credited',
                'resource_type' => 'user',
                'resource_id' => $userId,
                'new_values' => json_encode(['amount' => $amount, 'reason' => $reason])
            ]);

            // Send notification
            $user = $this->db->fetchOne("SELECT email FROM users WHERE id = ?", [$userId]);
            $this->db->insert('email_queue', [
                'user_id' => $userId,
                'recipient_email' => $user['email'],
                'subject' => 'Wallet Credited',
                'template_name' => 'wallet_credited',
                'template_data' => json_encode(['amount' => $amount, 'reason' => $reason])
            ]);

            $this->db->commit();

            return $this->json(['success' => true]);
        } catch (\Exception $e) {
            $this->db->rollback();
            return $this->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Get transactions list
     */
    public function transactions()
    {
        $this->requireAdmin();

        try {
            $limit = $_GET['limit'] ?? 50;
            $offset = $_GET['offset'] ?? 0;
            $status = $_GET['status'] ?? '';

            $query = "SELECT * FROM transactions WHERE 1=1";
            $params = [];

            if ($status) {
                $query .= " AND status = ?";
                $params[] = $status;
            }

            $query .= " ORDER BY created_at DESC LIMIT ? OFFSET ?";
            $params[] = $limit;
            $params[] = $offset;

            $transactions = $this->db->fetchAll($query, $params);

            return $this->json(['data' => $transactions]);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Configure service routing
     */
    public function updateRouting()
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->json(['error' => 'Method not allowed'], 405);
        }

        try {
            $data = json_decode(file_get_contents('php://input'), true);

            $this->db->update('service_routing',
                [
                    'provider_name' => $data['provider'] ?? '',
                    'priority' => $data['priority'] ?? 1,
                    'is_active' => $data['is_active'] ?? true
                ],
                ['id' => $data['id'] ?? 0]
            );

            // Log audit
            $adminId = $this->auth->getUserId();
            $this->db->insert('audit_logs', [
                'admin_id' => $adminId,
                'action_type' => 'routing_updated',
                'resource_type' => 'service_routing',
                'resource_id' => $data['id'],
                'new_values' => json_encode($data)
            ]);

            return $this->json(['success' => true]);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }
    }
}

/**
 * PDOExpression helper for raw SQL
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
