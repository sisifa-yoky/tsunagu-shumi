<?php

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');

    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax'
    ]);

    session_start();
}

function db_conn() {
    // Local XAMPP settings remain the default.
    $db_host = 'localhost';
    $db_name = 'gs_db_class';
    $db_user = 'root';
    $db_pass = '';

    // On Sakura, create db_config.php from db_config.example.php
    // and enter the production database credentials there.
    $config_file = __DIR__ . '/db_config.php';
    if (is_file($config_file)) {
        $production = require $config_file;
        if (!is_array($production)) {
            exit('Database configuration is invalid.');
        }

        $db_host = $production['host'] ?? '';
        $db_name = $production['name'] ?? '';
        $db_user = $production['user'] ?? '';
        $db_pass = $production['pass'] ?? '';
    }

    if ($db_host === '' || $db_name === '' || $db_user === '') {
        exit('Database configuration is incomplete.');
    }

    $dsn = "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4";

    try {
        return new PDO($dsn, $db_user, $db_pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
    } catch (PDOException $e) {
        // Do not expose database credentials or server details to visitors.
        error_log('Database connection failed: ' . $e->getMessage());
        exit('Database connection failed. Please check the server configuration.');
    }
}

function category_label($name) {
    $labels = [
        'Places' => '場所',
        'Music' => '音楽',
        'Movies & Series' => '映画・ドラマ',
        'Books' => '本',
        'Food & Recipes' => '食べもの',
        'Hobbies & Others' => '趣味・その他'
    ];
    return $labels[$name] ?? $name;
}

function h($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function current_user() {
    if (!is_logged_in()) {
        return null;
    }

    $pdo = db_conn();

    $stmt = $pdo->prepare(
        'SELECT id, username, email, bio FROM users WHERE id = ?'
    );

    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!$user) {
        $_SESSION = [];
        session_destroy();
        return null;
    }

    return $user;
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf() {
    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        http_response_code(403);
        exit('Invalid request. Please go back and try again.');
    }
}

function valid_http_url($url) {
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        return false;
    }

    $scheme = strtolower((string)parse_url($url, PHP_URL_SCHEME));

    return in_array($scheme, ['http', 'https'], true);
}

function redirect($location) {
    header('Location: ' . $location);
    exit;
}
