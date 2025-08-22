<?php
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

require_once '../../middleware/auth.php';
require_once '../../models/Certification.php';
require_once '../../middleware/upload.php';

// Get authentication token
$auth = new Auth();
$user = $auth->requireAuth();

// Get posted data
$data = json_decode(file_get_contents("php://input"), true);

// Validate required fields
$required_fields = ['certification_type', 'certification_standard', 'duration', 'farm_name', 
                   'farm_size', 'farming_method', 'product_name', 'product_type', 
                   'harvest_date', 'expected_yield', 'organic_practices', 'payment_method'];

foreach ($required_fields as $field) {
    if (empty($data[$field])) {
        http_response_code(400);
        echo json_encode(array("message" => "Missing required field: " . $field));
        exit;
    }
}

// Calculate fee based on duration
require_once '../../config/constants.php';
global $CERTIFICATION_FEES;
$fee = isset($CERTIFICATION_FEES[$data['duration']]) ? $CERTIFICATION_FEES[$data['duration']] : 0;

// Create certification
$certification = new Certification();
$certification->user_id = $user['id'];
$certification->certification_type = $data['certification_type'];
$certification->certification_standard = $data['certification_standard'];
$certification->duration = $data['duration'];
$certification->farm_name = $data['farm_name'];
$certification->farm_size = $data['farm_size'];
$certification->latitude = $data['latitude'] ?? null;
$certification->longitude = $data['longitude'] ?? null;
$certification->farming_method = $data['farming_method'];
$certification->product_name = $data['product_name'];
$certification->product_type = $data['product_type'];
$certification->harvest_date = $data['harvest_date'];
$certification->expected_yield = $data['expected_yield'];
$certification->organic_practices = $data['organic_practices'];
$certification->fee = $fee;
$certification->payment_method = $data['payment_method'];

$certification_id = $certification->create();

if ($certification_id) {
    // Process file uploads if any
    $fileUpload = new FileUpload();
    $uploaded_files = array();
    
    if (!empty($_FILES)) {
        foreach ($_FILES as $key => $file) {
            $upload_result = $fileUpload->handleUpload($file, $key);
            
            if (isset($upload_result['error'])) {
                // Log error but don't stop the process
                error_log("File upload error: " . $upload_result['error']);
                continue;
            }
            
            // Save document record
            if ($fileUpload->saveDocumentRecord($certification_id, $key, 
                $upload_result['filename'], $upload_result['filepath'])) {
                $uploaded_files[] = $upload_result['filename'];
            }
        }
    }
    
    http_response_code(201);
    echo json_encode(array(
        "message" => "Certification application submitted successfully.",
        "certification_id" => $certification_id,
        "uploaded_files" => $uploaded_files
    ));
} else {
    http_response_code(500);
    echo json_encode(array("message" => "Unable to create certification."));
}
?>