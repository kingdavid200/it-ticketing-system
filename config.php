<?php
// Database settings come from config.local.php (not committed) or environment variables.
// Copy config.example.php to config.local.php and fill in your own values.
if (file_exists(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
}
defined('DB_SERVER')   || define('DB_SERVER',   getenv('DB_SERVER')   ?: 'localhost');
defined('DB_USERNAME') || define('DB_USERNAME', getenv('DB_USERNAME') ?: 'ticketing');
defined('DB_PASSWORD') || define('DB_PASSWORD', getenv('DB_PASSWORD') ?: '');
defined('DB_NAME')     || define('DB_NAME',     getenv('DB_NAME')     ?: 'ticketing');

mysqli_report(MYSQLI_REPORT_OFF);
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($link === false) {
    error_log('DB connection failed: ' . mysqli_connect_error());
    die('Could not connect to the database.');
}
mysqli_set_charset($link, 'utf8mb4');
date_default_timezone_set('Asia/Manila');

// Session cookie hardening: not readable from JavaScript, not sent on cross-site requests.
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
ini_set('session.use_strict_mode', '1');

// Escape a value for HTML output (prevents stored/reflected XSS).
function e($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
