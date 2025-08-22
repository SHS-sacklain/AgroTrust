<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgroTrust - Blockchain Organic Certification</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">
                <img src="assets/logob.png" alt="AgroTrust Logo">
                <h1>AgroTrust</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#how-it-works">How It Works</a></li>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="verify.php">Verify Certificate</a></li>
                    <li>
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <a href="logout.php" class="btn-login">Logout</a>
                        <?php else: ?>
                            <a href="login.php" class="btn-login">Login</a>
                        <?php endif; ?>
                    </li>
                </ul>
            </nav>
        </div>
    </header>