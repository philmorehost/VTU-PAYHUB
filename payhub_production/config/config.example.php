<?php

/**
 * PayHub Configuration File
 * Generated during installation - DO NOT EDIT MANUALLY
 * 
 * Move this file outside web root in production:
 * mv config.php ../config.php
 * Update bootstrap: require_once(__DIR__ . '/../config.php');
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'payhub_db');
define('DB_USER', 'root');
define('DB_PASSWORD', '');

// Application Settings
define('APP_NAME', 'PayHub');
define('APP_VERSION', '2.4.0-stable');
define('APP_ENV', 'production'); // development, staging, production
define('APP_DEBUG', false);

// Security
define('ENCRYPTION_KEY', ''); // Generated during install
define('JWT_SECRET', ''); // Generated during install
define('SESSION_LIFETIME', 3600); // 1 hour
define('CSRF_TOKEN_LIFETIME', 3600);

// Payment Gateway Keys
define('PAYSTACK_PUBLIC_KEY', '');
define('PAYSTACK_SECRET_KEY', '');

// API Provider Keys
define('DATAGIFTING_API_KEY', '');
define('CLUBKONNECT_API_KEY', '');
define('VTPASS_API_KEY', '');

// Email Configuration
define('MAIL_FROM', '');
define('MAIL_FROM_NAME', 'PayHub');
define('SMTP_HOST', '');
define('SMTP_PORT', 587);
define('SMTP_USER', '');
define('SMTP_PASSWORD', '');

// Paths
define('BASE_PATH', __DIR__);
define('APP_PATH', BASE_PATH . '/app');
define('VIEWS_PATH', BASE_PATH . '/views');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('STORAGE_PATH', BASE_PATH . '/storage');
define('LOGS_PATH', BASE_PATH . '/logs');

// API Configuration
define('API_RATE_LIMIT', 1000); // Per user per hour
define('API_TIMEOUT', 30); // seconds
define('CACHE_ENABLED', true);
define('CACHE_TTL', 3600);

// Admin Configuration
define('ADMIN_EMAIL', '');
define('ADMIN_PHONE', '');

// Feature Flags
define('FEATURE_2FA', true);
define('FEATURE_BIOMETRIC', true);
define('FEATURE_AI_ASSISTANT', true);
define('FEATURE_RESELLER_PORTAL', true);
define('FEATURE_AUTO_KYC', true);

// Autoloader
spl_autoload_register(function ($class) {
    if (strpos($class, 'PayHub\\') === 0) {
        $path = str_replace('PayHub\\', '', $class);
        $path = str_replace('\\', '/', $path);
        $file = APP_PATH . '/' . $path . '.php';
        
        if (file_exists($file)) {
            require_once $file;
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
header('Content-Security-Policy: default-src \'self\'');

// Timezone
date_default_timezone_set('Africa/Lagos');
