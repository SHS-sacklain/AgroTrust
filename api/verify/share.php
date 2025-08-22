<?php
header("Access-Control-Allow-Origin: http://localhost");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../config/database.php';
require_once '../config/constants.php';

// Get posted data
$data = json_decode(file_get_contents("php://input"), true);

if (empty($data['certificate_id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Certificate ID is required']);
    exit;
}

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    // Query certificate information
    $query = "SELECT certificate_number, product_name FROM certifications WHERE certificate_number = :certificate_id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':certificate_id', $data['certificate_id']);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        $certificate = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Generate shareable URL
        $share_url = BASE_URL . "verify-product.html?id=" . urlencode($certificate['certificate_number']);
        
        // Generate share text
        $share_text = "Check out this " . $certificate['product_name'] . " verified by AgroTrust! " . $share_url;
        
        $response = [
            'success' => true,
            'data' => [
                'share_url' => $share_url,
                'share_text' => $share_text,
                'social_media' => [
                    'facebook' => 'https://www.facebook.com/sharer/sharer.php?u=' . urlencode($share_url),
                    'twitter' => 'https://twitter.com/intent/tweet?text=' . urlencode($share_text),
                    'whatsapp' => 'https://wa.me/?text=' . urlencode($share_text)
                ]
            ]
        ];
        
        echo json_encode($response);
    } else {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Certificate not found']);
    }
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>