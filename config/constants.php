<?php
define('BASE_URL', 'http://localhost/agrotrust-backend/');
define('UPLOAD_PATH', $_SERVER['DOCUMENT_ROOT'] . '/agrotrust-backend/uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

// Certification fees
$CERTIFICATION_FEES = [
    '1' => 18000,
    '2' => 32400,
    '3' => 45000
];

// Allowed file types
$ALLOWED_FILE_TYPES = [
    'image/jpeg',
    'image/png',
    'image/gif',
    'application/pdf'
];
?>