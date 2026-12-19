<?php
// XAMPP usually uses root with a blank password. Change these if needed.
$dbHost = 'localhost';
$dbName = 'gym_training';
$dbUser = 'root';
$dbPass = '';

session_start();
try {
    $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4", $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    exit(
        'Database connection failed. Start MySQL in XAMPP, import database.sql in phpMyAdmin and check config.php.'
    );
}

function h($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
function redirect($page) {
    header('Location: ' . $page);
    exit;
}
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function verify_csrf() {
    return isset($_POST['csrf_token']) &&
        is_string($_POST['csrf_token']) &&
        hash_equals(csrf_token(), $_POST['csrf_token']);
}
function require_login() {
    if (empty($_SESSION['user_id'])) {
        redirect('login.php');
    }
}
