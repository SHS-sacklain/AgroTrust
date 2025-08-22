<?php
header('Content-Type: application/json');
require_once '../../includes/config.php';
require_once '../../includes/auth_functions.php';

$auth = new Auth((new Database())->getConnection());

$result = $auth->logout();

if ($result['success']) {
    // Clear local storage via JavaScript
    echo json_encode([
        "success" => true,
        "message" => "Logged out successfully",
        "redirect" => "login.php"
    ]);
} else {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Logout failed"]);
}
?>