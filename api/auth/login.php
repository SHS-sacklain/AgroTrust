<?php
header('Content-Type: application/json');
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth_functions.php';

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    http_response_code(405);
    echo json_encode(array("success" => false, "message" => "Method not allowed"));
    exit();
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode(array("success" => false, "message" => "Invalid JSON input"));
    exit();
}

// Validate required fields
if (!isset($input['email']) || !isset($input['password'])) {
    http_response_code(400);
    echo json_encode(array("success" => false, "message" => "Email and password are required"));
    exit();
}

// Initialize database and auth
$database = new Database();
$db = $database->getConnection();
$auth = new Auth($db);

$email = trim($input['email']);
$password = trim($input['password']);
$admin_key = isset($input['adminKey']) ? trim($input['adminKey']) : null;

try {
    if ($admin_key) {
        // Admin login
        $result = $auth->adminLogin($email, $password, $admin_key);
    } else {
        // Regular user login
        $result = $auth->login($email, $password);
    }

    if ($result['success']) {
        http_response_code(200);
        echo json_encode($result);
    } else {
        http_response_code(401);
        echo json_encode($result);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(array("success" => false, "message" => "Server error: " . $e->getMessage()));
}
?>
