<?php
function validateBangladeshiPhone($phone) {
    return preg_match('/^\+8801[3-9]\d{8}$/', $phone);
}

function validateNID($nid) {
    return preg_match('/^\d{10,17}$/', $nid);
}

function validatePasswordStrength($password) {
    if (strlen($password) < 8) return false;
    if (!preg_match('/[A-Z]/', $password)) return false;
    if (!preg_match('/[0-9]/', $password)) return false;
    if (!preg_match('/[^A-Za-z0-9]/', $password)) return false;
    return true;
}

function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)));
}
?>