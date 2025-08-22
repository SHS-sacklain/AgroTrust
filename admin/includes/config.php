<?php
// Admin-specific configuration
define('ADMIN_BASE_URL', 'http://localhost/agrotrust/admin/');
define('ADMIN_SESSION_TIMEOUT', 3600); // 1 hour

// Admin roles
define('ROLE_SUPER_ADMIN', 'super_admin');
define('ROLE_ADMIN', 'admin');
define('ROLE_INSPECTOR', 'inspector');
define('ROLE_SUPPORT', 'support');

// Start session with admin-specific settings
session_set_cookie_params([
    'lifetime' => ADMIN_SESSION_TIMEOUT,
    'path' => '/agrotrust/admin/',
    'domain' => '',
    'secure' => false,
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

// Auto-logout after timeout
if (isset($_SESSION['admin_last_activity']) && 
    (time() - $_SESSION['admin_last_activity'] > ADMIN_SESSION_TIMEOUT)) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit();
}

$_SESSION['admin_last_activity'] = time();
?>