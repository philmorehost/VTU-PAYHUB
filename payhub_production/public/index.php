<?php

// Installer Bootstrap
if (php_sapi_name() !== 'cli' && !isset($_GET['skip_install'])) {
    $configFile = __DIR__ . '/../config/config.php';
    
    if (!file_exists($configFile)) {
        require_once __DIR__ . '/index.php';
        exit;
    }
}

require_once __DIR__ . '/../config/config.php';

// Database Connection
try {
    $dbConfig = [
        'host' => DB_HOST,
        'database' => DB_NAME,
        'username' => DB_USER,
        'password' => DB_PASSWORD,
        'debug' => APP_DEBUG
    ];
    
    $db = \PayHub\Core\Database::getInstance($dbConfig);
} catch (Exception $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Initialize Services
$auth = new \PayHub\Core\Auth($db);
$auth->startSession();

$logger = new \PayHub\Core\Logger($db, LOGS_PATH);

$apiProxy = new \PayHub\Classes\APIProxy($db, [
    'datagifting_api_key' => DATAGIFTING_API_KEY,
    'paystack_secret_key' => PAYSTACK_SECRET_KEY
]);

$wallet = new \PayHub\Classes\Wallet($db, $apiProxy);

// Router
$router = new \PayHub\Core\Router($db, $auth);

// Define Routes
registerRoutes($router);

/**
 * Register application routes
 */
function registerRoutes($router)
{
    // Public routes (no auth required)
    $router->register('GET', '/', 'PageController', 'landing', false);
    $router->register('GET', '/login', 'PageController', 'loginPage', false);
    $router->register('GET', '/register', 'PageController', 'registerPage', false);
    $router->register('POST', '/api/auth/register', 'AuthController', 'register', false);
    $router->register('POST', '/api/auth/login', 'AuthController', 'login', false);
    $router->register('POST', '/api/auth/verify-2fa', 'AuthController', 'verify2FA', false);
    
    // User routes
    $router->register('GET', '/dashboard', 'UserController', 'dashboard', true);
    $router->register('GET', '/profile', 'UserController', 'profile', true);
    $router->register('POST', '/api/profile/update', 'UserController', 'updateProfile', true);
    
    // Wallet routes
    $router->register('GET', '/wallet', 'WalletController', 'view', true);
    $router->register('POST', '/api/wallet/fund', 'WalletController', 'fund', true);
    $router->register('GET', '/api/wallet/balance', 'WalletController', 'getBalance', true);
    
    // Transaction routes
    $router->register('GET', '/transactions', 'TransactionController', 'history', true);
    $router->register('POST', '/api/transactions/airtime', 'TransactionController', 'buyAirtime', true);
    $router->register('POST', '/api/transactions/data', 'TransactionController', 'buyData', true);
    $router->register('POST', '/api/transactions/bills', 'TransactionController', 'payBill', true);
    
    // AI Assistant routes
    $router->register('POST', '/api/ai/chat', 'AIController', 'chat', true);
    $router->register('POST', '/api/ai/confirm', 'AIController', 'confirm', true);
    
    // Admin routes
    $router->register('GET', '/admin/dashboard', 'AdminController', 'dashboard', true);
    $router->register('GET', '/admin/users', 'AdminController', 'users', true);
    $router->register('POST', '/api/admin/user/{id}/credit', 'AdminController', 'creditUser', true);
    
    // API routes (with API key auth)
    $router->register('GET', '/api/v1/services', 'APIController', 'services', false);
    $router->register('GET', '/api/v1/networks', 'APIController', 'networks', false);
}

// Dispatch request
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Remove /public from path for development
$path = str_replace('/public', '', $path);
if (substr($path, 0, 1) !== '/') {
    $path = '/' . $path;
}

try {
    $response = $router->dispatch($method, $path);
    echo $response;
} catch (Exception $e) {
    $logger->error($e->getMessage(), $e);
    
    http_response_code(500);
    echo json_encode(['error' => 'Internal server error']);
}
