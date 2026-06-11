<?php
class AIHandler {
    private $api_url = "https://v6.datagifting.com.ng/web/api/ai-chat.php";
    private $api_key;

    public function __construct($api_key) {
        $this->api_key = $api_key;
    }

    public function chat($prompt, $context = null) {
        $data = [
            'api_key' => $this->api_key,
            'prompt' => $prompt,
            'context' => $context
        ];

        $ch = curl_init($this->api_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true);
    }
}
