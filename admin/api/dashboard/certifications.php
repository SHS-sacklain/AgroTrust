<?php
header('Content-Type: application/json');
require_once '../includes/config.php';
require_once '../includes/auth_functions.php';
require_once '../../includes/database.php';

$auth = requireAdminPermission([ROLE_SUPER_ADMIN, ROLE_ADMIN, ROLE_INSPECTOR]);
$database = new Database();
$db = $database->getConnection();

try {
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
    $status = isset($_GET['status']) ? $_GET['status'] : null;
    $search = isset($_GET['search']) ? $_GET['search'] : null;

    $offset = ($page - 1) * $limit;

    // Build query
    $query = "SELECT c.*, u.first_name, u.last_name, u.email, u.phone 
              FROM certifications c 
              JOIN users u ON c.farmer_id = u.id";
    
    $where = [];
    $params = [];

    if ($status) {
        $where[] = "c.status = :status";
        $params[':status'] = $status;
    }

    if ($search) {
        $where[] = "(c.product_name LIKE :search OR u.first_name LIKE :search OR u.last_name LIKE :search)";
        $params[':search'] = "%$search%";
    }

    if (!empty($where)) {
        $query .= " WHERE " . implode(" AND ", $where);
    }

    $query .= " ORDER BY c.created_at DESC LIMIT :limit OFFSET :offset";

    $stmt = $db->prepare($query);
    
    // Bind parameters
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    $certifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get total count
    $countQuery = "SELECT COUNT(*) as total FROM certifications c JOIN users u ON c.farmer_id = u.id";
    if (!empty($where)) {
        $countQuery .= " WHERE " . implode(" AND ", $where);
    }

    $countStmt = $db->prepare($countQuery);
    foreach ($params as $key => $value) {
        if ($key !== ':limit' && $key !== ':offset') {
            $countStmt->bindValue($key, $value);
        }
    }
    $countStmt->execute();
    $total = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];

    echo json_encode([
        "success" => true,
        "data" => $certifications,
        "pagination" => [
            "page" => $page,
            "limit" => $limit,
            "total" => $total,
            "pages" => ceil($total / $limit)
        ]
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Server error: " . $e->getMessage()]);
}
?>