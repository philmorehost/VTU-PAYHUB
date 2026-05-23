<?php

namespace PayHub\Classes;

/**
 * API Proxy Service
 * Server-side HTTP client for DataGifting, Paystack, and other APIs
 * Hides sensitive keys from client, handles rate limiting and caching
 */
class APIProxy
{
    private $db;
    private $config;
    private $cache = [];
    private $rateLimits = [];

    public function __construct($db, $config)
    {
        $this->db = $db;
        $this->config = $config;
    }

    /**
     * Call DataGifting API
     * Primary VTU provider
     */
    public function callDataGifting($endpoint, $params = [], $method = 'POST', $userId = null)
    {
        $url = "https://v6.datagifting.com.ng/web/api/{$endpoint}";
        
        // Rate limiting check
        if ($userId && !$this->checkRateLimit($userId, 'datagifting')) {
            throw new \Exception("Rate limit exceeded for DataGifting");
        }

        $headers = [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->config['datagifting_api_key']
        ];

        $response = $this->makeRequest($url, $params, $headers, $method);

        // Log API call
        if ($userId) {
            $this->logAPICall($userId, $endpoint, $params, $response, 'datagifting');
        }

        return $response;
    }

    /**
     * Call Paystack API
     * Payment gateway
     */
    public function callPaystack($endpoint, $params = [], $method = 'POST', $userId = null)
    {
        $url = "https://api.paystack.co/{$endpoint}";
        
        $headers = [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->config['paystack_secret_key']
        ];

        $response = $this->makeRequest($url, $params, $headers, $method);

        if ($userId) {
            $this->logAPICall($userId, $endpoint, $params, $response, 'paystack');
        }

        return $response;
    }

    /**
     * Initialize Paystack transaction
     */
    public function initPaystackTransaction($email, $amount, $metadata = [])
    {
        $params = [
            'email' => $email,
            'amount' => intval($amount * 100), // Convert to kobo
            'metadata' => $metadata
        ];

        return $this->callPaystack('transaction/initialize', $params);
    }

    /**
     * Verify Paystack payment
     */
    public function verifyPaystackPayment($reference)
    {
        return $this->callPaystack("transaction/verify/{$reference}", [], 'GET');
    }

    /**
     * Get VTU Services from DataGifting
     */
    public function getServices()
    {
        $cacheKey = 'services_list';
        
        if (isset($this->cache[$cacheKey])) {
            return $this->cache[$cacheKey];
        }

        $services = $this->callDataGifting('services');
        
        $this->cache[$cacheKey] = $services;
        
        return $services;
    }

    /**
     * Get network identifiers (Airtime carriers)
     */
    public function getNetworks()
    {
        return $this->callDataGifting('networks');
    }

    /**
     * Validate phone number against network
     */
    public function validatePhone($phone, $network = null)
    {
        $params = ['phone' => $phone];
        
        if ($network) {
            $params['network'] = $network;
        }

        return $this->callDataGifting('validate-phone', $params);
    }

    /**
     * Process VTU transaction
     */
    public function processVTU($network, $phone, $amount, $transactionType = 'airtime')
    {
        $params = [
            'network' => strtoupper($network),
            'mobile_number' => $phone,
            'amount' => $amount,
            'request_id' => uniqid('vtu_'),
            'type' => $transactionType
        ];

        return $this->callDataGifting('topup', $params);
    }

    /**
     * Process data purchase
     */
    public function purchaseData($network, $phone, $planId, $dataSize)
    {
        $params = [
            'network' => strtoupper($network),
            'mobile_number' => $phone,
            'plan_id' => $planId,
            'data_size' => $dataSize,
            'request_id' => uniqid('data_')
        ];

        return $this->callDataGifting('data/purchase', $params);
    }

    /**
     * Process utility bill payment
     */
    public function payUtilityBill($service, $customerId, $amount, $serviceId)
    {
        $params = [
            'service_id' => $serviceId,
            'service_type' => strtoupper($service),
            'customer_id' => $customerId,
            'amount' => $amount,
            'request_id' => uniqid('util_')
        ];

        return $this->callDataGifting('bills/pay', $params);
    }

    /**
     * Get transaction status
     */
    public function getTransactionStatus($transactionRef)
    {
        return $this->callDataGifting('transaction/status', ['transaction_id' => $transactionRef]);
    }

    /**
     * AI Chat API (DeepSeek)
     */
    public function callAIChat($userId, $prompt, $context = null)
    {
        $params = [
            'api_key' => $this->config['datagifting_api_key'],
            'prompt' => $prompt
        ];

        if ($context) {
            $params['context'] = $context;
        }

        $response = $this->callDataGifting('ai-chat', $params, 'POST', $userId);

        return $response;
    }

    /**
     * AI Confirm transaction
     */
    public function confirmAITransaction($userId, $sessionId)
    {
        $params = [
            'api_key' => $this->config['datagifting_api_key'],
            'session_id' => $sessionId
        ];

        return $this->callDataGifting('ai-confirm', $params, 'POST', $userId);
    }

    /**
     * Make HTTP request
     */
    private function makeRequest($url, $params, $headers, $method = 'POST')
    {
        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_SSL_VERIFYPEER => true
        ]);

        if ($method !== 'GET' && !empty($params)) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            throw new \Exception("API Request Error: {$error}");
        }

        if ($httpCode >= 400) {
            throw new \Exception("API Error: HTTP {$httpCode}");
        }

        return json_decode($response, true);
    }

    /**
     * Check rate limit
     */
    private function checkRateLimit($userId, $provider, $limit = 1000)
    {
        $key = "{$userId}_{$provider}";
        
        if (!isset($this->rateLimits[$key])) {
            $this->rateLimits[$key] = 0;
        }

        if ($this->rateLimits[$key] >= $limit) {
            return false;
        }

        $this->rateLimits[$key]++;
        return true;
    }

    /**
     * Log API call
     */
    private function logAPICall($userId, $endpoint, $params, $response, $provider)
    {
        $this->db->insert('api_logs', [
            'user_id' => $userId,
            'endpoint' => $endpoint,
            'method' => 'POST',
            'request_data' => json_encode($params),
            'response_status' => 200,
            'response_code' => $response['status'] ?? 'unknown',
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 500)
        ]);
    }
}
