<?php
require_once 'app/Database.php';
require_once 'app/Auth.php';

Auth::startSession();

// Check if system is installed
if (!file_exists('config/config.php')) {
    header('Location: install/index.php');
    exit;
}

// Basic router
$request = $_SERVER['REQUEST_URI'];
$base_path = ''; // Adjust if not in root

$route = str_replace($base_path, '', $request);
$route = parse_url($route, PHP_URL_PATH);

switch ($route) {
    case '/':
    case '/index.php':
        include 'views/landing.php';
        break;
    case '/login':
        if (Auth::isLoggedIn()) header('Location: /dashboard');
        $login_error = $_SESSION['login_error'] ?? null;
        unset($_SESSION['login_error']);
        include 'views/login.php';
        break;
    case '/register':
        if (Auth::isLoggedIn()) header('Location: /dashboard');
        $reg_error = $_SESSION['reg_error'] ?? null;
        unset($_SESSION['reg_error']);
        include 'views/register.php';
        break;
    case '/dashboard':
        if (!Auth::isLoggedIn()) header('Location: /login');
        include 'views/dashboard.php';
        break;
    case '/admin/apk':
        if (!Auth::isAdmin()) header('Location: /dashboard');
        include 'views/admin_apk.php';
        break;
    case '/logout':
        header('Location: api/auth.php?action=logout');
        break;
    default:
        // Handle 404
        echo "404 Not Found";
        break;
}
