<?php
/**
 * Stage 4: Completion
 */

// Check if we have all required session data
if (!isset($_SESSION['db_config']) || !isset($_SESSION['admin_config'])) {
    header('Location: ?stage=3');
    exit;
}

$dbConfig = $_SESSION['db_config'];
$adminConfig = $_SESSION['admin_config'];

// Generate encryption key
$encryptionKey = bin2hex(random_bytes(32));
$jwtSecret = bin2hex(random_bytes(32));

// Create config.php
$configContent = <<<PHP
<?php

// Database Configuration
define('DB_HOST', '{$dbConfig['host']}');
define('DB_NAME', '{$dbConfig['name']}');
define('DB_USER', '{$dbConfig['user']}');
define('DB_PASSWORD', '{$dbConfig['password']}');

// Application Settings
define('APP_NAME', 'PayHub');
define('APP_VERSION', '2.4.0-stable');
define('APP_ENV', 'production');
define('APP_DEBUG', false);

// Security
define('ENCRYPTION_KEY', '{$encryptionKey}');
define('JWT_SECRET', '{$jwtSecret}');
define('SESSION_LIFETIME', 3600);
define('CSRF_TOKEN_LIFETIME', 3600);

// Payment Gateway Keys
define('PAYSTACK_PUBLIC_KEY', '');
define('PAYSTACK_SECRET_KEY', '{$adminConfig['paystack_key']}');

// API Provider Keys
define('DATAGIFTING_API_KEY', '{$adminConfig['datagifting_key']}');
define('CLUBKONNECT_API_KEY', '');
define('VTPASS_API_KEY', '');

// Email Configuration
define('MAIL_FROM', '{$adminConfig['smtp_user']}');
define('MAIL_FROM_NAME', 'PayHub');
define('SMTP_HOST', '{$adminConfig['smtp_host']}');
define('SMTP_PORT', 587);
define('SMTP_USER', '{$adminConfig['smtp_user']}');
define('SMTP_PASSWORD', '{$adminConfig['smtp_password']}');

// Paths
define('BASE_PATH', __DIR__);
define('APP_PATH', BASE_PATH . '/app');
define('VIEWS_PATH', BASE_PATH . '/views');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('STORAGE_PATH', BASE_PATH . '/storage');
define('LOGS_PATH', BASE_PATH . '/logs');

// Admin Configuration
define('ADMIN_EMAIL', '{$adminConfig['email']}');
define('ADMIN_PHONE', '{$adminConfig['phone']}');

// Feature Flags
define('FEATURE_2FA', true);
define('FEATURE_BIOMETRIC', true);
define('FEATURE_AI_ASSISTANT', true);
define('FEATURE_RESELLER_PORTAL', true);
define('FEATURE_AUTO_KYC', true);

// Autoloader
spl_autoload_register(function (\$class) {
    if (strpos(\$class, 'PayHub\\\\') === 0) {
        \$path = str_replace('PayHub\\\\', '', \$class);
        \$path = str_replace('\\\\', '/', \$path);
        \$file = APP_PATH . '/' . \$path . '.php';
        
        if (file_exists(\$file)) {
            require_once \$file;
        }
    }
});

// Error Handling
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Security Headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');
header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
header('Content-Security-Policy: default-src \\'self\\'');

// Timezone
date_default_timezone_set('Africa/Lagos');
PHP;

// Write config
if (file_put_contents($rootPath . '/config/config.php', $configContent)) {
    // Create admin user in database
    try {
        $pdo = new PDO(
            "mysql:host={$dbConfig['host']};dbname={$dbConfig['name']};charset=utf8mb4",
            $dbConfig['user'],
            $dbConfig['password'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        $passwordHash = password_hash($adminConfig['password'], PASSWORD_BCRYPT, ['cost' => 12]);

        $pdo->prepare("INSERT INTO users (email, phone, password_hash, firstname, lastname, user_type, status, kyc_level, kyc_status) VALUES (?, ?, ?, 'Super', 'Admin', 'super_admin', 'active', 'L3', 'verified')")
            ->execute([$adminConfig['email'], $adminConfig['phone'], $passwordHash]);

        $success = true;
    } catch (Exception $e) {
        $success = false;
        $error = $e->getMessage();
    }
} else {
    $success = false;
    $error = "Could not write config.php";
}

// Clean up session
session_destroy();
?>

<h2 class="text-2xl font-bold mb-4">🎉 Setup Complete!</h2>

<?php if ($success): ?>
<div class="bg-green-500 bg-opacity-20 border border-green-400 rounded-lg p-4 mb-6">
    <p class="font-semibold text-green-100">✓ PayHub has been successfully installed!</p>
</div>

<div class="space-y-4 mb-8">
    <div class="bg-purple-700 bg-opacity-30 rounded-lg p-4">
        <h3 class="font-semibold mb-2">📋 Next Steps:</h3>
        <ol class="text-sm text-purple-100 space-y-2 ml-4">
            <li>1. <strong>Set up Cron Jobs:</strong> Add these to your crontab for automation:
                <pre class="bg-black bg-opacity-30 rounded p-2 mt-1 text-xs overflow-x-auto">
# Run settlement every hour
0 * * * * php /path/to/payhub/cron/settlement.php

# Check failover every 5 minutes
*/5 * * * * php /path/to/payhub/cron/failover-check.php

# Process email queue every minute
* * * * * php /path/to/payhub/cron/email-queue.php
                </pre>
            </li>
            <li>2. <strong>Configure SSL:</strong> Set up HTTPS certificate</li>
            <li>3. <strong>Test Payment Gateway:</strong> Verify Paystack integration</li>
            <li>4. <strong>Verify Email:</strong> Ensure SMTP is working</li>
            <li>5. <strong>Backup Config:</strong> Store config.php securely</li>
        </ol>
    </div>

    <div class="bg-blue-500 bg-opacity-20 border border-blue-400 rounded-lg p-4">
        <h3 class="font-semibold mb-2">🔐 Important:</h3>
        <ul class="text-sm text-blue-100 space-y-1">
            <li>• Delete the <code>/install</code> directory after setup</li>
            <li>• Move <code>config.php</code> outside web root</li>
            <li>• Change file permissions: <code>chmod 600 config.php</code></li>
            <li>• Set <code>APP_DEBUG = false</code> in production</li>
        </ul>
    </div>
</div>

<div class="flex gap-4">
    <a href="/public/index.php?user=admin" class="flex-1 bg-green-500 hover:bg-green-600 text-white font-bold py-3 rounded-lg text-center">
        Go to Admin Dashboard
    </a>
    <a href="/public/index.php" class="flex-1 border border-purple-300 hover:bg-purple-300 hover:bg-opacity-10 text-white font-bold py-3 rounded-lg text-center">
        Visit Landing Page
    </a>
</div>

<?php else: ?>
<div class="bg-red-500 bg-opacity-20 border border-red-400 rounded-lg p-4 mb-6">
    <p class="text-red-100">✗ Installation failed: <?php echo $error ?? 'Unknown error'; ?></p>
</div>

<div>
    <a href="?stage=3" class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 rounded-lg text-center inline-block w-full">
        Try Again
    </a>
</div>
<?php endif; ?>
