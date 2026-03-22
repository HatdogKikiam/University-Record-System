<?php
// University Record System Configuration

// Database settings (update with your creds)
define('DB_HOST', 'localhost');
define('DB_NAME', 'university_records');
define('DB_USER', 'root');
define('DB_PASS', '');

// App settings
define('APP_URL', 'http://localhost:8000');
define('APP_NAME', 'University Record System');
define('SESSION_TIMEOUT', 1800); // 30 min

// Security
ini_set('display_errors', 0);
error_reporting(E_ALL);
session_start();

// CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

date_default_timezone_set('UTC'); // Adjust as needed
?>

