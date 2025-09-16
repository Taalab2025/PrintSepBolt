<?php

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'u671773932_PrintSep14');
define('DB_PASS', 'u671773932_P');
define('DB_NAME', 'u671773932_PrintSep14');

// Application settings
define('APP_NAME', 'PrintHub Egypt API');
define('APP_URL', 'https://pm.taalabprojs.com/');
define('DEBUG_MODE', true);

// Security settings
define('CSRF_TOKEN_SECRET', 'YOUR_VERY_STRONG_CSRF_SECRET_KEY_HERE');
define('SESSION_NAME', 'PHPSESSID');
define('SESSION_LIFETIME', 3600); // 1 hour

// Logging settings
define('LOG_FILE', __DIR__ . '/../logs/app.log');

// API settings
define('API_VERSION', 'v1');

// Error reporting
ini_set('display_errors', DEBUG_MODE ? 1 : 0);
ini_set('display_startup_errors', DEBUG_MODE ? 1 : 0);
error_reporting(DEBUG_MODE ? E_ALL : 0);

// Set default timezone
date_default_timezone_set('Africa/Cairo');

// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_set_cookie_params(SESSION_LIFETIME, '/', '', false, true);
    session_name(SESSION_NAME);
    session_start();
}

?>