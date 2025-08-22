<?php
require_once 'config.php';

class Auth {
    private $conn;
    private $table_name = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    // User registration
    public function register($first_name, $last_name, $email, $phone, $nid, $password, $role = 'farmer') {
        if ($this->emailExists($email)) {
            return array("success" => false, "message" => "Email already registered");
        }

        if ($this->nidExists($nid)) {
            return array("success" => false, "message" => "NID already registered");
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO " . $this->table_name . " 
                  SET first_name=?, last_name=?, email=?, phone=?, nid=?, password=?, role=?";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $first_name);
        $stmt->bindParam(2, $last_name);
        $stmt->bindParam(3, $email);
        $stmt->bindParam(4, $phone);
        $stmt->bindParam(5, $nid);
        $stmt->bindParam(6, $hashed_password);
        $stmt->bindParam(7, $role);

        if ($stmt->execute()) {
            return array("success" => true, "message" => "User registered successfully");
        }

        return array("success" => false, "message" => "Registration failed");
    }

    // User login
    public function login($email, $password) {
        $query = "SELECT id, first_name, last_name, email, password, role, is_active 
                  FROM " . $this->table_name . " 
                  WHERE email = ? LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (password_verify($password, $row['password'])) {
                if (!$row['is_active']) {
                    return array("success" => false, "message" => "Account deactivated");
                }

                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_email'] = $row['email'];
                $_SESSION['user_role'] = $row['role'];
                $_SESSION['user_name'] = $row['first_name'] . ' ' . $row['last_name'];

                return array(
                    "success" => true, 
                    "message" => "Login successful",
                    "user" => array(
                        "id" => $row['id'],
                        "name" => $row['first_name'] . ' ' . $row['last_name'],
                        "email" => $row['email'],
                        "role" => $row['role']
                    )
                );
            }
        }

        return array("success" => false, "message" => "Invalid email or password");
    }

    // Admin login with security key
    public function adminLogin($email, $password, $admin_key) {
        if (!$this->verifyAdminKey($admin_key)) {
            return array("success" => false, "message" => "Invalid admin security key");
        }

        $result = $this->login($email, $password);
        
        if ($result['success'] && $result['user']['role'] === 'admin') {
            return $result;
        }

        return array("success" => false, "message" => "Admin access denied");
    }

    // Verify admin security key
    private function verifyAdminKey($key) {
        $query = "SELECT id FROM admin_keys WHERE key_value = ? AND is_active = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $key);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }

    // Check if email exists
    private function emailExists($email) {
        $query = "SELECT id FROM " . $this->table_name . " WHERE email = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $email);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }

    // Check if NID exists
    private function nidExists($nid) {
        $query = "SELECT id FROM " . $this->table_name . " WHERE nid = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $nid);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }

    // Logout
    public function logout() {
        session_unset();
        session_destroy();
        return array("success" => true, "message" => "Logged out successfully");
    }

    // Check if user is logged in
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    // Get current user
    public function getCurrentUser() {
        if ($this->isLoggedIn()) {
            return array(
                "id" => $_SESSION['user_id'],
                "email" => $_SESSION['user_email'],
                "role" => $_SESSION['user_role'],
                "name" => $_SESSION['user_name']
            );
        }
        return null;
    }

    // Enhanced registration with farmer details
    public function registerWithDetails($first_name, $last_name, $email, $phone, $nid, $password, $farm_name = null, $farm_size = null, $farming_method = null) {
        if ($this->emailExists($email)) {
            return array("success" => false, "message" => "Email already registered");
        }

        if ($this->nidExists($nid)) {
            return array("success" => false, "message" => "NID already registered");
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO " . $this->table_name . " 
                  SET first_name=?, last_name=?, email=?, phone=?, nid=?, password=?, role='farmer',
                      farm_name=?, farm_size=?, farming_method=?";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $first_name);
        $stmt->bindParam(2, $last_name);
        $stmt->bindParam(3, $email);
        $stmt->bindParam(4, $phone);
        $stmt->bindParam(5, $nid);
        $stmt->bindParam(6, $hashed_password);
        $stmt->bindParam(7, $farm_name);
        $stmt->bindParam(8, $farm_size);
        $stmt->bindParam(9, $farming_method);

        if ($stmt->execute()) {
            $this->logNIDVerification($nid, 'pending', 'Awaiting manual verification');
            return array("success" => true, "message" => "User registered successfully");
        }

        return array("success" => false, "message" => "Registration failed");
    }

    // Verify NID number (simulated government API)
    public function verifyNID($nid_number, $first_name, $last_name) {
        $simulated_verification = [
            'status' => 'verified',
            'details' => [
                'nid_number' => $nid_number,
                'name' => $first_name . ' ' . $last_name,
                'verification_date' => date('Y-m-d H:i:s'),
                'authority' => 'Bangladesh Election Commission'
            ]
        ];

        sleep(2);
        return $simulated_verification;
    }

    // Log NID verification attempt
    private function logNIDVerification($nid_number, $status, $remarks) {
        $query = "INSERT INTO nid_verifications (nid_number, verification_status, remarks) 
                  VALUES (?, ?, ?)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $nid_number);
        $stmt->bindParam(2, $status);
        $stmt->bindParam(3, $remarks);
        
        return $stmt->execute();
    }

    // Get NID verification status
    public function getNIDVerificationStatus($nid_number) {
        $query = "SELECT verification_status, remarks, verification_date 
                  FROM nid_verifications 
                  WHERE nid_number = ? 
                  ORDER BY created_at DESC 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $nid_number);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        
        return null;
    }
}
?>

