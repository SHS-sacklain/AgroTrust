<?php
header("Access-Control-Allow-Origin: http://localhost");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../../config/database.php';
require_once '../../config/constants.php';

// ===== Auth Class =====
class Auth {
    private $conn;
    private $table_name = "users";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function validateToken($token) {
        if (empty($token)) return false;

        try {
            $query = "SELECT id, name, email, user_type, wallet_balance 
                      FROM " . $this->table_name . " 
                      WHERE auth_token = :token AND token_expiry > NOW()";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':token', $token);
            $stmt->execute();

            return $stmt->rowCount() > 0 ? $stmt->fetch(PDO::FETCH_ASSOC) : false;
        } catch(PDOException $exception) {
            return false;
        }
    }

    public function requireAuth() {
        $headers = apache_request_headers();
        $token = isset($headers['Authorization']) ? str_replace('Bearer ', '', $headers['Authorization']) : null;

        if (!$token) {
            session_start();
            if (isset($_SESSION['auth_token'])) {
                $token = $_SESSION['auth_token'];
            } elseif (isset($_COOKIE['auth_token'])) {
                $token = $_COOKIE['auth_token'];
            }
        }

        if (!$token) {
            http_response_code(401);
            echo json_encode(["success" => false, "message" => "Access denied. Token required."]);
            exit;
        }

        $user = $this->validateToken($token);
        if (!$user) {
            http_response_code(401);
            echo json_encode(["success" => false, "message" => "Invalid or expired token."]);
            exit;
        }

        return $user;
    }
}

// ===== Secure Certificate Verification API =====
try {
    $auth = new Auth();
    $user = $auth->requireAuth(); // ✅ Only authorized users can access

    // Get certificate ID
    $certificate_id = isset($_GET['id']) ? $_GET['id'] : (isset($_POST['id']) ? $_POST['id'] : '');
    if (empty($certificate_id)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Certificate ID is required"]);
        exit;
    }

    $database = new Database();
    $conn = $database->getConnection();
    
    $query = "SELECT 
                c.*, 
                u.name as farmer_name,
                cd.file_path as product_image,
                c.product_image as product_image_url
              FROM certifications c
              LEFT JOIN users u ON c.user_id = u.id
              LEFT JOIN certification_documents cd ON c.id = cd.certification_id 
                   AND cd.document_type = 'product_photos'
              WHERE c.certificate_number = :certificate_id OR c.id = :certificate_id
              ORDER BY cd.uploaded_at DESC
              LIMIT 1";
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':certificate_id', $certificate_id);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        $certificate = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $created_date = new DateTime($certificate['created_at']);
        $expiry_date = clone $created_date;
        $expiry_date->modify('+' . $certificate['duration'] . ' years');
        $current_date = new DateTime();
        
        $status = $certificate['status'];
        $is_expired = $current_date > $expiry_date;
        if ($status === 'approved' && $is_expired) {
            $status = 'expired';
        }
        
        $response = [
            'success' => true,
            'data' => [
                'certificateId' => $certificate['certificate_number'],
                'status' => $status,
                'productName' => $certificate['product_name'],
                'farmName' => $certificate['farm_name'],
                'farmLocation' => 'Bangladesh',
                'certifiedDate' => date('d M Y', strtotime($certificate['created_at'])),
                'expiryDate' => date('d M Y', $expiry_date->getTimestamp()),
                'blockchainTx' => $certificate['blockchain_tx_hash'],
                'blockNumber' => $certificate['block_number'],
                'productImage' => !empty($certificate['product_image_url']) 
                    ? $certificate['product_image_url']
                    : 'https://via.placeholder.com/300x300/f8f9fa/cccccc?text=' . urlencode($certificate['product_name']),
                'farmerName' => $certificate['farmer_name']
            ]
        ];
        
        http_response_code(200);
        echo json_encode($response);
    } else {
        http_response_code(404);
        echo json_encode(["success" => false, "message" => "Product not found. Please check the certification ID and try again."]);
    }
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Database error: " . $e->getMessage()]);
}
?>
