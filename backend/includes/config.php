<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ecommerce_db');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8
$conn->set_charset("utf8");

// Define site configuration
define('SITE_URL', 'http://localhost/E-commerce/');
define('SITE_NAME', 'E-Shop');
define('CURRENCY', '$');

// Session start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include helpers to access Database class
if (!class_exists('Database')) {
    require_once __DIR__ . '/helpers.php';
}

// Create Database instance
$db = new Database($conn);
?>
