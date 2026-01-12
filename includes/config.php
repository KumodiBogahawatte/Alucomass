<?php
// Prevent multiple inclusions
if (defined('CONFIG_LOADED')) {
    return;
}
define('CONFIG_LOADED', true);

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'alucomass_db');

// Site configurations
define('SITE_NAME', 'Alucomass (Pvt) Ltd');
define('SITE_EMAIL', 'alucomass@gmail.com');
define('SITE_PHONE', '+94 71 7300 911');
define('SITE_ADDRESS', 'No 11/2, Galawetimodara Rd, Nalluruwa, Panadura');
define('SITE_MAP_LINK', 'https://maps.app.goo.gl/BVwktDEBFdWN15JYA');

// Admin configuration
define('ADMIN_PATH', '/admin');

// Upload directories
define('UPLOAD_DIR', 'assets/uploads/');
define('PRODUCT_IMAGE_DIR', UPLOAD_DIR . 'products/');
define('CATEGORY_IMAGE_DIR', UPLOAD_DIR . 'categories/');

// Database connection
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Helper function to sanitize input
if (!function_exists('sanitize_input')) {
    function sanitize_input($data) {
        return htmlspecialchars(strip_tags(trim($data)));
    }
}

// Helper function to generate slug
if (!function_exists('generate_slug')) {
    function generate_slug($string) {
        $string = strtolower($string);
        $string = preg_replace('/[^a-z0-9-]/', '-', $string);
        $string = preg_replace('/-+/', '-', $string);
        return trim($string, '-');
    }
}
?>