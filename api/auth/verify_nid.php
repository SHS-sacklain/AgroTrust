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
if (!isset($input['nid']) || empty(trim($input['nid']))) {
    http_response_code(400);
    echo json_encode(array("success" => false, "message" => "NID number is required"));
    exit();
}

if (!isset($input['firstName']) || empty(trim($input['firstName']))) {
    http_response_code(400);
    echo json_encode(array("success" => false, "message" => "First name is required"));
    exit();
}

if (!isset($input['lastName']) || empty(trim($input['lastName']))) {
    http_response_code(400);
    echo json_encode(array("success" => false, "message" => "Last name is required"));
    exit();
}

// Validate NID format
if (!preg_match('/^\d{10}$/', $input['nid'])) {
    http_response_code(400);
    echo json_encode(array("success" => false, "message" => "Invalid NID format. Must be exactly 10 digits"));
    exit();
}

// Initialize database and auth
$database = new Database();
$db = $database->getConnection();
$auth = new Auth($db);

try {
    // Check if NID is already registered
    if ($auth->nidExists($input['nid'])) {
        http_response_code(409);
        echo json_encode(array("success" => false, "message" => "NID already registered with another account"));
        exit();
    }

    // Simulate NID verification with government API
    $verification_result = $auth->verifyNID(
        trim($input['nid']),
        trim($input['firstName']),
        trim($input['lastName'])
    );

    // Log verification attempt
    $auth->logNIDVerification(
        $input['nid'],
        $verification_result['status'],
        $verification_result['status'] === 'verified' ? 'Automatically verified' : 'Verification failed'
    );

    if ($verification_result['status'] === 'verified') {
        http_response_code(200);
        echo json_encode(array(
            "success" => true,
            "message" => "NID verification successful",
            "data" => $verification_result
        ));
    } else {
        http_response_code(400);
        echo json_encode(array(
            "success" => false,
            "message" => "NID verification failed. Please ensure your details match government records.",
            "data" => $verification_result
        ));
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(array("success" => false, "message" => "Verification error: " . $e->getMessage()));
}
?>