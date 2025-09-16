<?php
// PrintHub Egypt - Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'u671773932_PrintSep15');
define('DB_USER', 'u671773932_PrintSep15');
define('DB_PASS', 'u671773932_P');
define('SITE_URL', 'https://pm.taalabprojs.com');
define('ADMIN_EMAIL', 'admin@printhub.com');

// Security
define('CSRF_TOKEN_NAME', 'csrf_token');
define('SESSION_LIFETIME', 3600);

// File Upload
define('MAX_FILE_SIZE', 10485760); // 10MB
define('UPLOAD_PATH', 'assets/uploads/');

// Email Configuration (Update these)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
?>