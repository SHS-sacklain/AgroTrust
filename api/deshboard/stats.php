<?php
header('Content-Type: application/json');
require_once '../../includes/config.php';
require_once '../../includes/database.php';
require_once '../../includes/auth_functions.php';

// Verify authentication
$user_id = authenticate();

if (!$user_id) {
    http_response_code(401);
    echo json_encode(["success" => false, "message" => "Unauthorized"]);
    exit();
}

$database = new Database();
$db = $database->getConnection();

try {
    // Get dashboard statistics
    $stats = [];
    
    // Active certifications count
    $query = "SELECT COUNT(*) as count FROM certifications 
              WHERE farmer_id = :user_id AND status = 'approved' 
              AND expiry_date > CURDATE()";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();
    $stats['active_certifications'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // Pending applications count
    $query = "SELECT COUNT(*) as count FROM certifications 
              WHERE farmer_id = :user_id 
              AND status IN ('submitted', 'under_review', 'draft')";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();
    $stats['pending_applications'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // Wallet balance (simplified)
    $query = "SELECT COALESCE(SUM(amount), 0) as balance FROM payments 
              WHERE user_id = :user_id AND status = 'completed' 
              AND payment_type = 'wallet_topup'";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();
    $wallet_balance = $stmt->fetch(PDO::FETCH_ASSOC)['balance'];
    
    // Subtract certification fees
    $query = "SELECT COALESCE(SUM(fee_amount), 0) as spent FROM certifications 
              WHERE farmer_id = :user_id AND fee_paid = TRUE";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();
    $spent = $stmt->fetch(PDO::FETCH_ASSOC)['spent'];
    
    $stats['wallet_balance'] = $wallet_balance - $spent;
    $stats['wallet_balance_bdt'] = $stats['wallet_balance'];
    $stats['wallet_balance_agt'] = round($stats['wallet_balance'] / 15, 2); // 1 AGT = 15 BDT

    // Unread notifications count
    $query = "SELECT COUNT(*) as count FROM notifications 
              WHERE user_id = :user_id AND is_read = FALSE";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $user_id);
    $stmt->execute();
    $stats['unread_notifications'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    echo json_encode([
        "success" => true,
        "data" => $stats
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Server error: " . $e->getMessage()]);
}
?>