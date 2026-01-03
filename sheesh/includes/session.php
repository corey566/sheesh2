<?php

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => isset($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    session_start();
}

if (isset($_SESSION['last_activity']) && time() - $_SESSION['last_activity'] > 3600) {
    session_destroy();
    session_start();
}

$_SESSION['last_activity'] = time();

if (empty($_SESSION['ip_address'])) {
    $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'];
}

if ($_SESSION['ip_address'] !== $_SERVER['REMOTE_ADDR']) {
    session_destroy();
    // Use relative path for routing fix
    header('Location: login.php');
    exit;
}

?>