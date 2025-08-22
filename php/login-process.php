<?php
include '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    // In a real application, you would verify against database
    // This is a simplified example
    if ($email === 'test@example.com' && $password === 'password') {
        session_start();
        $_SESSION['user_id'] = 1;
        $_SESSION['user_name'] = 'Test User';
        header("Location: ../dashboard.php");
        exit();
    } else {
        header("Location: ../login.php?error=invalid_credentials");
        exit();
    }
}
?>