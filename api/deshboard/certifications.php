<?php
header('Content-Type: application/json');
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth_functions.php';

$user_id = authenticate();

if (!$user_id) {
    http_response_code(401);
    echo json_encode(["success" => false, "message" => "Unauthorized"]);
    exit();
}

$database = new Database();
$db = $database->getConnection();

try {
    $query = "SELECT c.*, 
                     CASE 
                         WHEN c.status = 'approved' AND c.expiry_date > CURDATE() THEN 'active'
                         WHEN c.status = 'approved' AND c.expiry_date <= CURDATE() THEN 'expired'
                         ELSE c.status
                     END as display_status
              FROM certifications c 
              WHERE c.farmer_id = :user_id 
              ORDER BY c.created_at DESC 
              LIMIT 5";

    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();

    $certifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "success" => true,
        "data" => $certifications
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Server error: " . $e->getMessage()]);
}
?>
