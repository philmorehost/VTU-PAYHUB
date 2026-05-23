<?php

namespace PayHub\Controllers;

use PayHub\Classes\APIProxy;

/**
 * AI Assistant Controller
 */
class AIController extends BaseController
{
    private $apiProxy;

    public function __construct($db, $auth)
    {
        parent::__construct($db, $auth);
        
        $this->apiProxy = new APIProxy($db, [
            'datagifting_api_key' => DATAGIFTING_API_KEY,
            'paystack_secret_key' => PAYSTACK_SECRET_KEY
        ]);
    }

    /**
     * AI Chat endpoint
     */
    public function chat()
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->json(['error' => 'Method not allowed'], 405);
        }

        try {
            $data = json_decode(file_get_contents('php://input'), true);
            $userId = $this->auth->getUserId();
            $prompt = $data['prompt'] ?? '';
            $context = $data['context'] ?? null;

            if (empty($prompt)) {
                return $this->json(['error' => 'Prompt required'], 400);
            }

            // Call AI API
            $response = $this->apiProxy->callAIChat($userId, $prompt, $context);

            return $this->json([
                'data' => $response,
                'requires_confirmation' => $response['requires_confirmation'] ?? false,
                'session_id' => $response['session_id'] ?? null
            ]);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Confirm AI transaction
     */
    public function confirm()
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->json(['error' => 'Method not allowed'], 405);
        }

        try {
            $data = json_decode(file_get_contents('php://input'), true);
            $userId = $this->auth->getUserId();
            $sessionId = $data['session_id'] ?? '';

            if (empty($sessionId)) {
                return $this->json(['error' => 'Session ID required'], 400);
            }

            // Confirm transaction
            $response = $this->apiProxy->confirmAITransaction($userId, $sessionId);

            return $this->json(['data' => $response]);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }
    }
}
