<?php
require_once 'config.php';
require_once '../includes/database.php';

class AdminAuth {
    private $conn;
    private $table_name = "admin_users";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Admin login
    public function login($username, $password) {
        $query = "SELECT id, username, email, password, role, full_name, is_active 
                  FROM " . $this->table_name . " 
                  WHERE username = :username OR email = :username 
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (password_verify($password, $admin['password'])) {
                if (!$admin['is_active']) {
                    return ["success" => false, "message" => "Account deactivated"];
                }

                // Update last login
                $this->updateLastLogin($admin['id']);

                // Set session variables
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_email'] = $admin['email'];
                $_SESSION['admin_role'] = $admin['role'];
                $_SESSION['admin_name'] = $admin['full_name'];
                $_SESSION['admin_logged_in'] = true;

                // Log login action
                $this->logAction($admin['id'], 'login', 'admin_users', $admin['id']);

                return [
                    "success" => true, 
                    "message" => "Login successful",
                    "admin" => $admin
                ];
            }
        }

        return ["success" => false, "message" => "Invalid credentials"];
    }

    // Update last login timestamp
    private function updateLastLogin($admin_id) {
        $query = "UPDATE " . $this->table_name . " 
                  SET last_login = NOW() 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $admin_id);
        $stmt->execute();
    }

    // Log admin actions
    public function logAction($admin_id, $action, $table_name, $record_id = null, $old_values = null, $new_values = null) {
        $query = "INSERT INTO admin_audit_log 
                  (admin_id, action, table_name, record_id, old_values, new_values, ip_address, user_agent) 
                  VALUES (:admin_id, :action, :table_name, :record_id, :old_values, :new_values, :ip_address, :user_agent)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':admin_id', $admin_id);
        $stmt->bindParam(':action', $action);
        $stmt->bindParam(':table_name', $table_name);
        $stmt->bindParam(':record_id', $record_id);
        $stmt->bindParam(':old_values', $old_values);
        $stmt->bindParam(':new_values', $new_values);
        $stmt->bindParam(':ip_address', $_SERVER['REMOTE_ADDR']);
        $stmt->bindParam(':user_agent', $_SERVER['HTTP_USER_AGENT']);
        
        return $stmt->execute();
    }

    // Check if admin is logged in
    public function isLoggedIn() {
        return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
    }

    // Check admin role
    public function hasRole($required_role) {
        return isset($_SESSION['admin_role']) && $_SESSION['admin_role'] === $required_role;
    }

    // Check permission (multiple roles)
    public function hasPermission($allowed_roles) {
        return isset($_SESSION['admin_role']) && in_array($_SESSION['admin_role'], $allowed_roles);
    }

    // Get current admin
    public function getCurrentAdmin() {
        if ($this->isLoggedIn()) {
            return [
                "id" => $_SESSION['admin_id'],
                "username" => $_SESSION['admin_username'],
                "email" => $_SESSION['admin_email'],
                "role" => $_SESSION['admin_role'],
                "name" => $_SESSION['admin_name']
            ];
        }
        return null;
    }

    // Logout
    public function logout() {
        if ($this->isLoggedIn()) {
            $this->logAction($_SESSION['admin_id'], 'logout', 'admin_users', $_SESSION['admin_id']);
            
            session_unset();
            session_destroy();
            return ["success" => true, "message" => "Logged out successfully"];
        }
        return ["success" => false, "message" => "Not logged in"];
    }
}

// Admin authentication middleware
function requireAdminAuth() {
    $auth = new AdminAuth((new Database())->getConnection());
    
    if (!$auth->isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
    
    return $auth;
}

function requireAdminRole($required_role) {
    $auth = requireAdminAuth();
    
    if (!$auth->hasRole($required_role)) {
        http_response_code(403);
        echo "Access denied. Insufficient permissions.";
        exit();
    }
    
    return $auth;
}

function requireAdminPermission($allowed_roles) {
    $auth = requireAdminAuth();
    
    if (!$auth->hasPermission($allowed_roles)) {
        http_response_code(403);
        echo "Access denied. Insufficient permissions.";
        exit();
    }
    
    return $auth;
}
?>