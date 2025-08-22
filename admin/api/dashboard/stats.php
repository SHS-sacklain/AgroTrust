<?php
header('Content-Type: application/json');
require_once '../includes/config.php';
require_once '../includes/auth_functions.php';
require_once '../../includes/database.php';

// Verify admin authentication
$auth = requireAdminAuth();
$admin = $auth->getCurrentAdmin();

$database = new Database();
$db = $database->getConnection();

try {
    // Get dashboard statistics
    $stats = [];
    
    // Total certifications
    $query = "SELECT COUNT(*) as count FROM certifications";
    $stmt = $db->query($query);
    $stats['total_certifications'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // Total farmers
    $query = "SELECT COUNT(*) as count FROM users WHERE role = 'farmer' AND is_active = TRUE";
    $stmt = $db->query($query);
    $stats['total_farmers'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // Pending inspections
    $query = "SELECT COUNT(*) as count FROM certifications WHERE status = 'under_review'";
    $stmt = $db->query($query);
    $stats['pending_inspections'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // Total revenue
    $query = "SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE status = 'completed'";
    $stmt = $db->query($query);
    $stats['total_revenue'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Recent activities (last 7 days)
    $query = "SELECT COUNT(*) as count FROM admin_audit_log 
              WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
    $stmt = $db->query($query);
    $stats['recent_activities'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // Pending disputes
    $query = "SELECT COUNT(*) as count FROM certifications WHERE status = 'rejected'";
    $stmt = $db->query($query);
    $stats['pending_disputes'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    echo json_encode([
        "success" => true,
        "data" => $stats,
        "admin" => $admin
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Server error: " . $e->getMessage()]);
}
?>