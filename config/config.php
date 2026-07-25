<?php
// Site Configuration
define('SITE_NAME', 'ShopEase');
define('SITE_URL', 'http://localhost/shopease');
define('ADMIN_EMAIL', 'admin@shopease.com');

// Database Configuration
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3307');
define('DB_NAME', 'shopease_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Paths
define('BASE_PATH', dirname(__DIR__));
define('UPLOAD_PATH', BASE_PATH . '/uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads/');

// Session Configuration
define('SESSION_NAME', 'shopease_session');
define('SESSION_LIFETIME', 86400); // 24 hours

// Pagination
define('PRODUCTS_PER_PAGE', 12);
define('ORDERS_PER_PAGE', 10);

// Default Settings
define('DEFAULT_GST', 18);
define('DEFAULT_SHIPPING', 50);
define('FREE_SHIPPING_THRESHOLD', 500);

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Error Reporting (Development)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start Session
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}
