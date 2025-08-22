<?php
require_once '../config/constants.php';

class FileUpload {
    public function handleUpload($file, $type) {
        $response = array();
        
        // Check for errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $response['error'] = "File upload error: " . $file['error'];
            return $response;
        }
        
        // Check file size
        if ($file['size'] > MAX_FILE_SIZE) {
            $response['error'] = "File is too large. Maximum size is 5MB.";
            return $response;
        }
        
        // Check file type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        global $ALLOWED_FILE_TYPES;
        if (!in_array($mime_type, $ALLOWED_FILE_TYPES)) {
            $response['error'] = "Invalid file type. Only JPEG, PNG, GIF images and PDF documents are allowed.";
            return $response;
        }
        
        // Create upload directory if it doesn't exist
        if (!file_exists(UPLOAD_PATH)) {
            mkdir(UPLOAD_PATH, 0777, true);
        }
        
        // Generate unique filename
        $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $new_filename = uniqid() . '_' . time() . '.' . $file_extension;
        $upload_path = UPLOAD_PATH . $new_filename;
        
        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $upload_path)) {
            $response['success'] = true;
            $response['filename'] = $new_filename;
            $response['filepath'] = $upload_path;
            $response['filetype'] = $type;
            return $response;
        } else {
            $response['error'] = "Failed to move uploaded file.";
            return $response;
        }
    }
    
    public function saveDocumentRecord($certification_id, $document_type, $filename, $filepath) {
        require_once '../config/database.php';
        $database = new Database();
        $conn = $database->getConnection();
        
        $query = "INSERT INTO certification_documents (certification_id, document_type, file_name, file_path) 
                  VALUES (:certification_id, :document_type, :file_name, :file_path)";
        
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':certification_id', $certification_id);
        $stmt->bindParam(':document_type', $document_type);
        $stmt->bindParam(':file_name', $filename);
        $stmt->bindParam(':file_path', $filepath);
        
        return $stmt->execute();
    }
}
?>
