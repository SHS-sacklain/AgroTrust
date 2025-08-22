<?php
require_once '../config/database.php';

class Auth {
    private $conn;
    private $table_name = "users";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function validateToken($token) {
        if (empty($token)) {
            return false;
        }

        try {
            $query = "SELECT id, name, email, user_type, wallet_balance 
                      FROM " . $this->table_name . " 
                      WHERE auth_token = :token AND token_expiry > NOW()";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':token', $token);
            $stmt->execute();

            return $stmt->rowCount() > 0 ? $stmt->fetch(PDO::FETCH_ASSOC) : false;
        } catch(PDOException $exception) {
            return false;
        }
    }

    public function requireAuth() {
        $headers = apache_request_headers();
        $token = isset($headers['Authorization']) ? str_replace('Bearer ', '', $headers['Authorization']) : null;

        // ✅ যদি হেডারে না থাকে, session/cookie থেকেও খুঁজবে
        if (!$token) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            if (isset($_SESSION['auth_token'])) {
                $token = $_SESSION['auth_token'];
            } elseif (isset($_COOKIE['auth_token'])) {
                $token = $_COOKIE['auth_token'];
            }
        }

        if (!$token) {
            http_response_code(401);
            echo json_encode([
                "success" => false,
                "message" => "Access denied. Token required."
            ]);
            exit;
        }

        $user = $this->validateToken($token);
        if (!$user) {
            http_response_code(401);
            echo json_encode([
                "success" => false,
                "message" => "Invalid or expired token."
            ]);
            exit;
        }

        return $user;
    }
}
?>
