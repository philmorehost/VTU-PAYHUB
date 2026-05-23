<?php

namespace PayHub\Controllers;

/**
 * Authentication Controller
 */
class AuthController extends BaseController
{
    /**
     * Register user
     */
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->json(['error' => 'Method not allowed'], 405);
        }

        try {
            $data = json_decode(file_get_contents('php://input'), true);

            $result = $this->auth->register(
                $data['email'] ?? '',
                $data['phone'] ?? '',
                $data['password'] ?? '',
                $data['firstname'] ?? '',
                $data['lastname'] ?? ''
            );

            return $this->json(['success' => true, 'user_id' => $result['user_id']], 201);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Login user
     */
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->json(['error' => 'Method not allowed'], 405);
        }

        try {
            $data = json_decode(file_get_contents('php://input'), true);

            $result = $this->auth->login(
                $data['email'] ?? '',
                $data['password'] ?? '',
                $_SERVER['REMOTE_ADDR']
            );

            return $this->json(['success' => true, 'data' => $result]);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 401);
        }
    }

    /**
     * Verify 2FA
     */
    public function verify2FA()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->json(['error' => 'Method not allowed'], 405);
        }

        try {
            $data = json_decode(file_get_contents('php://input'), true);

            $this->auth->verify2FA(
                $data['user_id'] ?? 0,
                $data['code'] ?? ''
            );

            return $this->json(['success' => true]);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Logout user
     */
    public function logout()
    {
        $this->auth->logout();
        $this->redirect('/public/index.php');
    }
}
