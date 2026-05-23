<?php
require_once __DIR__ . '/../app/Database.php';
require_once __DIR__ . '/../app/Auth.php';

Auth::startSession();

$action = $_GET['action'] ?? '';

if ($action === 'login') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (Auth::login($email, $password)) {
        header('Location: /dashboard');
    } else {
        $_SESSION['login_error'] = 'Invalid email or password';
        header('Location: /login');
    }
    exit;
} elseif ($action === 'register') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (Auth::register($name, $email, $password)) {
        header('Location: /dashboard');
    } else {
        $_SESSION['reg_error'] = 'Registration failed. Email might be taken.';
        header('Location: /register');
    }
    exit;
} elseif ($action === 'logout') {
    Auth::logout();
    header('Location: /');
    exit;
}
