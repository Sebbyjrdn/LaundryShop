<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'laundry_pos2');

// Create database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die(json_encode(['error' => 'Database connection failed: ' . $conn->connect_error]));
}

$conn->set_charset("utf8");

// Application Settings
define('APP_NAME', 'Laundry Co. POS System');
define('APP_URL', 'http://localhost/laundry');
define('UPLOAD_PATH', __DIR__ . '/../uploads/');

// Session Configuration
// Always enforce Philippine timezone before any date() usage
date_default_timezone_set('Asia/Manila');
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
$conn->query("SET time_zone = '+08:00'"); // ensure MySQL session uses PH time
