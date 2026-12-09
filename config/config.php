<?php
declare(strict_types=1);
// Prevent direct access
if (basename($_SERVER['PHP_SELF']) === 'config.php') {
    http_response_code(403);
    exit('Forbidden');
}

// Environment: 'local' or 'production'
define('APP_ENV', 'local');

// Base URL (no trailing slash). Update for production domain e.g. https://pokharacafe.com
define('BASE_URL', 'http://localhost/pokhara-cafe');

// Database Credentials
define('DB_HOST', '127.0.0.1;port=3308');
define('DB_NAME', 'pokhara_cafe');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Paths
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_PATH', ROOT_PATH . '/uploads');

// Timezone
date_default_timezone_set('Asia/Kathmandu');

// Error Reporting
if (APP_ENV === 'production') {
    error_reporting(0);
    ini_set('display_errors', '0');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
}

// Secure Session Configuration
if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}