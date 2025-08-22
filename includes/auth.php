<?php
class Auth {
    private $conn;
    private $table_name = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function emailExists($email) {
        $query = "SELECT id FROM users WHERE email = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$email]);
        return $stmt->rowCount() > 0;
    }

    public function nidExists($nid) {
        $query = "SELECT id FROM users WHERE nid = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$nid]);
        return $stmt->rowCount() > 0;
    }

    public function register($firstName, $lastName, $email, $phone, $nid, $password, $role, $farmName=null, $farmSize=null, $farmingMethod=null) {
        try {
            $passwordHash = password_hash($password, PASSWORD_BCRYPT);
            $query = "INSERT INTO users 
                (first_name, last_name, email, phone, nid, password, user_type, farm_name, farm_size, farming_method, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$firstName, $lastName, $email, $phone, $nid, $passwordHash, $role, $farmName, $farmSize, $farmingMethod]);
            return ["success" => true];
        } catch (PDOException $e) {
            return ["success" => false, "message" => $e->getMessage()];
        }
    }
}
?>
