
<?php
// ===============================
// AgroTrust Configuration & DB Connection
// ===============================

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'agrotrust_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// JWT Secret (generate a strong secret key)
define('JWT_SECRET', 'agrotrust_super_secret_key_2024_bangladesh');
define('JWT_EXPIRE', 86400); // 24 hours

// Base URLs
define('BASE_URL', 'http://localhost/agrotrust/');
define('API_URL', 'http://localhost/agrotrust/api/');

// Enable error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set headers for CORS
header("Access-Control-Allow-Origin: http://localhost");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// ===============================
// Database Connection (PDO)
// ===============================
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Optional: set default fetch mode
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Database connection failed: " . $e->getMessage()
    ]);
    exit;
}
?>
