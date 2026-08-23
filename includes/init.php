<?php

date_default_timezone_set('Asia/Kuala_Lumpur');

ini_set('session.use_strict_mode', '1');
session_name('KIDZANIA_SESSION');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

require_once __DIR__ . '/functions.php';

// Log out an inactive user after 30 minutes.
if (isset($_SESSION['user_id'], $_SESSION['last_activity']) && time() - $_SESSION['last_activity'] > 1800) {
    $_SESSION = [];
    session_regenerate_id(true);
    setFlash('warning', 'Your session has expired. Please log in again.');
}

if (isset($_SESSION['user_id'])) {
    $_SESSION['last_activity'] = time();
}
