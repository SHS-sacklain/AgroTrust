<?php
require_once '../../config/database.php';
require_once '../../config/constants.php';

// Include QR code library (you'll need to install a QR code library)
// For example: composer require endroid/qr-code

header("Content-Type: application/json");

$certificate_id = $_GET['id'] ?? '';

if (empty($certificate_id)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Certificate ID required']);
    exit;
}

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    // Query certificate information
    $query = "SELECT certificate_number FROM certifications WHERE id = :id OR certificate_number = :id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':id', $certificate_id);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        $certificate = $stmt->fetch(PDO::FETCH_ASSOC);
        $certificate_number = $certificate['certificate_number'];
        
        // Generate QR code URL
        $qr_url = BASE_URL . "verify.html?id=" . urlencode($certificate_number);
        
        // In a real implementation, you would generate a QR code image here
        // For now, we'll return the URL
        $response = [
            'success' => true,
            'data' => [
                'qr_url' => $qr_url,
                'certificate_id' => $certificate_number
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