<?php
require_once __DIR__ . '/../app/Database.php';
require_once __DIR__ . '/../app/Auth.php';
require_once __DIR__ . '/../app/APKBuilder.php';

Auth::startSession();

if (!Auth::isAdmin()) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'failed', 'message' => 'Unauthorized']);
    exit;
}

$action = $_GET['action'] ?? '';

if ($action === 'build') {
    $version = $_POST['version'] ?? '1.0.0';
    $result = APKBuilder::initiateBuild($version, []);

    // Redirect back or return JSON
    header('Location: /admin/apk?success=1&ref=' . $result['ref_id']);
    exit;
}
