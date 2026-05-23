<?php

namespace PayHub\Controllers;

/**
 * User Controller
 */
class UserController extends BaseController
{
    /**
     * User dashboard
     */
    public function dashboard()
    {
        $this->requireAuth();

        try {
            $userId = $this->auth->getUserId();
            
            $wallet = $this->db->fetchOne(
                "SELECT * FROM wallets WHERE user_id = ?",
                [$userId]
            );

            $recentTransactions = $this->db->fetchAll(
                "SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC LIMIT 10",
                [$userId]
            );

            return $this->json([
                'data' => [
                    'wallet' => $wallet,
                    'recent_transactions' => $recentTransactions
                ]
            ]);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get user profile
     */
    public function profile()
    {
        $this->requireAuth();

        try {
            $userId = $this->auth->getUserId();
            $user = $this->auth->getUser($userId);

            return $this->json(['data' => $user]);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Update user profile
     */
    public function updateProfile()
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->json(['error' => 'Method not allowed'], 405);
        }

        try {
            $data = json_decode(file_get_contents('php://input'), true);
            $userId = $this->auth->getUserId();

            $updateData = [];

            if (isset($data['firstname'])) $updateData['firstname'] = $data['firstname'];
            if (isset($data['lastname'])) $updateData['lastname'] = $data['lastname'];
            if (isset($data['timezone'])) $updateData['timezone'] = $data['timezone'];
            if (isset($data['notification_email'])) $updateData['notification_email'] = $data['notification_email'] ? 1 : 0;
            if (isset($data['notification_sms'])) $updateData['notification_sms'] = $data['notification_sms'] ? 1 : 0;

            $this->db->update('users', $updateData, ['id' => $userId]);

            return $this->json(['success' => true]);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Get user's API keys
     */
    public function getAPIKeys()
    {
        $this->requireAuth();

        try {
            $userId = $this->auth->getUserId();
            
            $keys = $this->db->fetchAll(
                "SELECT id, name, public_key, status, created_at FROM api_keys WHERE user_id = ? AND deleted_at IS NULL",
                [$userId]
            );

            return $this->json(['data' => $keys]);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Generate new API key
     */
    public function generateAPIKey()
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->json(['error' => 'Method not allowed'], 405);
        }

        try {
            $data = json_decode(file_get_contents('php://input'), true);
            $userId = $this->auth->getUserId();

            $publicKey = bin2hex(random_bytes(32));
            $secretKey = bin2hex(random_bytes(32));

            $this->db->insert('api_keys', [
                'user_id' => $userId,
                'key_type' => $data['key_type'] ?? 'test',
                'public_key' => $publicKey,
                'secret_key' => password_hash($secretKey, PASSWORD_BCRYPT),
                'name' => $data['name'] ?? 'API Key',
                'status' => 'active'
            ]);

            return $this->json([
                'success' => true,
                'api_key' => "{$publicKey}.{$secretKey}",
                'warning' => 'Save this key securely. You will not be able to view it again.'
            ]);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Revoke API key
     */
    public function revokeAPIKey()
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->json(['error' => 'Method not allowed'], 405);
        }

        try {
            $data = json_decode(file_get_contents('php://input'), true);
            $keyId = $data['key_id'] ?? 0;
            $userId = $this->auth->getUserId();

            // Verify key belongs to user
            $key = $this->db->fetchOne(
                "SELECT id FROM api_keys WHERE id = ? AND user_id = ?",
                [$keyId, $userId]
            );

            if (!$key) {
                return $this->json(['error' => 'API key not found'], 404);
            }

            $this->db->update('api_keys',
                ['status' => 'revoked', 'revoked_at' => date('Y-m-d H:i:s')],
                ['id' => $keyId]
            );

            return $this->json(['success' => true]);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }
    }
}
