<?php
require_once 'includes/config.php';
require_once 'includes/auth_functions.php';

$auth = new AdminAuth((new Database())->getConnection());
$result = $auth->logout();

if ($result['success']) {
    header('Location: login.php');
} else {
    echo "Logout failed: " . $result['message'];
}
exit();
?>