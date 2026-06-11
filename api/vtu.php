<?php
require_once __DIR__ . '/../app/Database.php';
require_once __DIR__ . '/../app/Auth.php';
require_once __DIR__ . '/../app/VTUProvider.php';
require_once __DIR__ . '/../app/Mailer.php';

Auth::startSession();

if (!Auth::isLoggedIn()) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'failed', 'message' => 'Unauthorized']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$type = $input['type'] ?? '';
$params = $input['params'] ?? [];

$provider = new DataGiftingProvider('YOUR_PROVIDER_API_KEY');
$manager = new ServiceManager($provider);

$result = $manager->route($type, $params);

if ($result['status'] === 'success') {
    // Deduct from wallet and log transaction in real implementation
    $user = Auth::getUser();
    Mailer::sendTransactionAlert($user['email'], $type, $params['amount'], 'successful');
}

header('Content-Type: application/json');
echo json_encode($result);
