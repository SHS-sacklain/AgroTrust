<?php
session_start();
require_once '../config/database.php'; 

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        $database = new Database();
        $conn = $database->getConnection();

        // Prepare SQL statement
        $stmt = $conn->prepare("SELECT id, first_name, last_name, email, password FROM users WHERE email = :email LIMIT 1");
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() === 1) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verify password
            if (password_verify($password, $user['password'])) {
                // Login successful
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                $_SESSION['user_email'] = $user['email'];

                // Redirect to dashboard
                header("Location: dashboard.php");
                exit;
            } else {
                $message = "Invalid password.";
            }
        } else {
            $message = "No user found with this email.";
        }
    } else {
        $message = "Please fill in both fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | AgroTrust</title>
    <link rel="stylesheet" href="/agrotrust/CSS/auth.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<body>
    <div class="auth-container">
        <div class="auth-logo">
            <img src="../assets/logob.png" alt="AgroTrust Logo">
            <h1>AgroTrust</h1>
            <p>Blockchain-Powered Organic Certification</p>
        </div>

        <div class="auth-card">
            <h2>Login to Your Account</h2>
            
            <form id="loginForm">
                <div class="form-group">
                    <label for="loginEmail">Email Address</label>
                    <div class="input-with-icon">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="loginEmail" name="email" placeholder="your@email.com" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="loginPassword">Password</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="loginPassword" name="password" placeholder="••••••••" required>
                        <button type="button" class="toggle-password" aria-label="Show password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember"> Remember me
                    </label>
                    <a href="forgot-password.html" class="forgot-password">Forgot password?</a>
                </div>

                <button type="submit" class="btn-auth" id="loginBtn">
                    <span>Login</span>
                    <i class="fas fa-spinner fa-spin" id="loginSpinner"></i>
                </button>

                <!-- Admin Login Option -->
                <div class="admin-option">
                    <button type="button" class="admin-toggle" id="adminToggle">
                        <i class="fas fa-cog"></i> Admin Login
                    </button>
                    <div class="admin-login" id="adminLogin">
                        <div class="form-group">
                            <label for="adminKey">Admin Security Key</label>
                            <div class="input-with-icon">
                                <i class="fas fa-key"></i>
                                <input type="password" id="adminKey" name="adminKey" placeholder="Enter admin security key">
                            </div>
                        </div>
                        <p class="admin-note">Note: Admin access is restricted to authorized personnel only.</p>
                    </div>
                </div>

                <div class="auth-divider">
                    <span>or continue with</span>
                </div>

                
                <div class="social-login">
                    <button type="button" class="btn-social google" id="googleLogin">
                        <i class="fab fa-google"></i> Google
                    </button>
                    <button type="button" class="btn-social facebook" id="facebookLogin">
                        <i class="fab fa-facebook-f"></i> Facebook
                    </button>
                </div>

                <div class="auth-footer">
                    Don't have an account? <a href="register.php">Register now</a>
                </div>
            </form>
        </div>

        <div class="auth-background">
            <div class="background-image"></div>
            <div class="background-overlay"></div>
        </div>
    </div>

    <script>
        // Toggle admin login section
        document.getElementById('adminToggle').addEventListener('click', function() {
            const adminLogin = document.getElementById('adminLogin');
            if (adminLogin.style.display === 'block') {
                adminLogin.style.display = 'none';
            } else {
                adminLogin.style.display = 'block';
            }
        });
        
        // Form submission handling
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const adminLogin = document.getElementById('adminLogin');
            const adminKey = document.getElementById('adminKey').value;
            
            // Show loading spinner
            document.getElementById('loginSpinner').style.display = 'inline-block';
            
            // Check if admin login is being attempted
            if (adminLogin.style.display === 'block') {
                if (!adminKey) {
                    alert('Please enter admin security key');
                    document.getElementById('loginSpinner').style.display = 'none';
                    return;
                }
                // Here you would typically verify admin credentials
                console.log('Admin login attempted with key:', adminKey);
            } else {
                // Regular user login
                const email = document.getElementById('loginEmail').value;
                const password = document.getElementById('loginPassword').value;
                console.log('User login attempted with:', email, password);
            }
            
            // Simulate login process
            setTimeout(function() {
                document.getElementById('loginSpinner').style.display = 'none';
                alert('Login functionality would be implemented here');
            }, 1500);
        });
        
        // Toggle password visibility (if not already in auth.js)
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function() {
                const passwordInput = this.previousElementSibling;
                const icon = this.querySelector('i');
                
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    passwordInput.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });
        });
    </script>
</body>
</html>