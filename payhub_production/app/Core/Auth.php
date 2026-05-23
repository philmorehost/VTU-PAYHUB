<?php

namespace PayHub\Core;

use TOTP\Google2FA;

/**
 * Authentication System
 * Handles user sessions, login, registration, 2FA, and API authentication
 */
class Auth
{
    private $db;
    private $sessionName = 'PAYHUB_SESSION';

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    /**
     * Start secure session
     */
    public function startSession()
    {
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.use_strict_mode', 1);
            ini_set('session.use_only_cookies', 1);
            ini_set('session.cookie_httponly', 1);
            ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
            ini_set('session.cookie_samesite', 'Strict');
            
            session_name($this->sessionName);
            session_start();
            
            // Prevent session fixation
            if (!isset($_SESSION['initiated'])) {
                session_regenerate_id(true);
                $_SESSION['initiated'] = true;
            }
        }
    }

    /**
     * Register new user
     */
    public function register($email, $phone, $password, $firstname, $lastname)
    {
        // Validation
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \Exception("Invalid email format");
        }

        if (strlen($password) < 8) {
            throw new \Exception("Password must be at least 8 characters");
        }

        if (!preg_match('/^\+?[1-9]\d{1,14}$/', $phone)) {
            throw new \Exception("Invalid phone number format");
        }

        // Check if user exists
        $existing = $this->db->fetchOne(
            "SELECT id FROM users WHERE email = ? OR phone = ?",
            [$email, $phone]
        );

        if ($existing) {
            throw new \Exception("Email or phone already registered");
        }

        // Hash password
        $passwordHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

        // Create user
        try {
            $this->db->beginTransaction();

            $userId = $this->db->insert('users', [
                'email' => $email,
                'phone' => $phone,
                'password_hash' => $passwordHash,
                'firstname' => $firstname,
                'lastname' => $lastname,
                'user_type' => 'consumer',
                'status' => 'active',
                'kyc_level' => 'L0'
            ]);

            // Create wallet
            $this->db->insert('wallets', [
                'user_id' => $userId,
                'balance' => 0,
            ]);

            // Generate API key
            $apiKey = $this->generateAPIKey($userId);

            $this->db->commit();

            return [
                'user_id' => $userId,
                'email' => $email,
                'api_key' => $apiKey
            ];
        } catch (\Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    /**
     * Login user
     */
    public function login($email, $password, $ipAddress)
    {
        $user = $this->db->fetchOne(
            "SELECT id, email, phone, password_hash, user_type, status, two_fa_enabled FROM users WHERE email = ?",
            [$email]
        );

        if (!$user) {
            throw new \Exception("Invalid credentials");
        }

        if ($user['status'] !== 'active') {
            throw new \Exception("User account is not active");
        }

        if (!password_verify($password, $user['password_hash'])) {
            throw new \Exception("Invalid credentials");
        }

        // Update last login
        $this->db->update('users', 
            ['last_login_at' => date('Y-m-d H:i:s'), 'last_login_ip' => $ipAddress],
            ['id' => $user['id']]
        );

        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['user_type'] = $user['user_type'];
        $_SESSION['logged_in'] = true;

        // If 2FA enabled, return flag for second verification step
        if ($user['two_fa_enabled']) {
            $_SESSION['pending_2fa'] = true;
            return ['requires_2fa' => true, 'user_id' => $user['id']];
        }

        return ['success' => true, 'user_id' => $user['id']];
    }

    /**
     * Verify TOTP code for 2FA
     */
    public function verify2FA($userId, $code)
    {
        $user = $this->db->fetchOne(
            "SELECT two_fa_secret FROM users WHERE id = ?",
            [$userId]
        );

        if (!$user || !$user['two_fa_secret']) {
            throw new \Exception("2FA not enabled for this user");
        }

        $google2fa = new Google2FA();
        if (!$google2fa->verifyKey($user['two_fa_secret'], $code)) {
            throw new \Exception("Invalid 2FA code");
        }

        $_SESSION['pending_2fa'] = false;
        $_SESSION['logged_in'] = true;

        return true;
    }

    /**
     * Check if user is logged in
     */
    public function isLoggedIn()
    {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    /**
     * Get current user ID
     */
    public function getUserId()
    {
        return $_SESSION['user_id'] ?? null;
    }

    /**
     * Get current user
     */
    public function getUser($userId = null)
    {
        $id = $userId ?? $this->getUserId();
        
        if (!$id) {
            return null;
        }

        return $this->db->fetchOne(
            "SELECT id, email, phone, firstname, lastname, user_type, status, kyc_level, kyc_status 
             FROM users WHERE id = ?",
            [$id]
        );
    }

    /**
     * Logout user
     */
    public function logout()
    {
        session_destroy();
        $_SESSION = [];
    }

    /**
     * Generate API key for user
     */
    public function generateAPIKey($userId)
    {
        $key = bin2hex(random_bytes(32));
        $secret = bin2hex(random_bytes(32));

        $this->db->insert('api_keys', [
            'user_id' => $userId,
            'key_type' => 'test',
            'public_key' => $key,
            'secret_key' => password_hash($secret, PASSWORD_BCRYPT),
            'status' => 'active'
        ]);

        return "{$key}.{$secret}";
    }

    /**
     * Validate API key
     */
    public function validateAPIKey($apiKey)
    {
        [$publicKey, $secretKey] = explode('.', $apiKey, 2);

        $keyRecord = $this->db->fetchOne(
            "SELECT ak.user_id, ak.status, ak.rate_limit, u.status as user_status 
             FROM api_keys ak 
             JOIN users u ON ak.user_id = u.id 
             WHERE ak.public_key = ? AND ak.status = 'active'",
            [$publicKey]
        );

        if (!$keyRecord) {
            return false;
        }

        if ($keyRecord['user_status'] !== 'active') {
            return false;
        }

        if (!password_verify($secretKey, $keyRecord['secret_key'])) {
            return false;
        }

        return $keyRecord;
    }

    /**
     * Check permission
     */
    public function hasPermission($permission, $userId = null)
    {
        $id = $userId ?? $this->getUserId();
        $user = $this->getUser($id);

        if (!$user) {
            return false;
        }

        $adminRoles = ['admin', 'super_admin'];

        if (in_array($user['user_type'], $adminRoles)) {
            return true;
        }

        // Add granular permission checks as needed
        return false;
    }
}
