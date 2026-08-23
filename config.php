<?php
// Common setup: session, reusable functions and database connection.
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

require_once __DIR__ . '/includes/functions.php';

// End an authenticated session after 30 minutes of inactivity.
if (isset($_SESSION['user_id'], $_SESSION['last_activity']) && time() - $_SESSION['last_activity'] > 1800) {
    $_SESSION = [];
    session_regenerate_id(true);
    setFlash('warning', 'Your session has expired. Please log in again.');
}

if (isset($_SESSION['user_id'])) {
    $_SESSION['last_activity'] = time();
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function getDatabaseConnection(): mysqli
{
    static $connection = null;

    if ($connection instanceof mysqli) {
        return $connection;
    }

    $host = getenv('DB_HOST') ?: 'localhost';
    $username = getenv('DB_USER') ?: 'root';
    $password = getenv('DB_PASS') ?: '';
    $database = getenv('DB_NAME') ?: 'kidzania_eticketing';

    try {
        $connection = new mysqli($host, $username, $password, $database);
        $connection->set_charset('utf8mb4');
    } catch (mysqli_sql_exception $exception) {
        error_log($exception->getMessage());
        http_response_code(500);
        exit('Database connection failed. Please check config.php and import the SQL file.');
    }

    return $connection;
}
