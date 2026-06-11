<?php
require_once __DIR__ . '/../app/Database.php';
require_once __DIR__ . '/../app/Auth.php';
require_once __DIR__ . '/../app/AIHandler.php';

Auth::startSession();

if (!Auth::isLoggedIn()) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'failed', 'message' => 'Unauthorized']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$prompt = $input['prompt'] ?? '';
$context = $input['context'] ?? null;

// In real app, AI API Key would be in DB or Config
$ai_handler = new AIHandler('YOUR_DEEPSEEK_API_KEY');
$response = $ai_handler->chat($prompt, $context);

header('Content-Type: application/json');
echo json_encode($response);
