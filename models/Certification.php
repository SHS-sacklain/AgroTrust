<?php
require_once '../config/database.php';

class Certification {
    private $conn;
    private $table_name = "certifications";

    public $id;
    public $user_id;
    public $certification_type;
    public $certification_standard;
    public $duration;
    public $farm_name;
    public $farm_size;
    public $latitude;
    public $longitude;
    public $farming_method;
    public $product_name;
    public $product_type;
    public $harvest_date;
    public $expected_yield;
    public $organic_practices;
    public $status;
    public $fee;
    public $payment_method;
    public $payment_status;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET user_id=:user_id, certification_type=:certification_type, 
                  certification_standard=:certification_standard, duration=:duration,
                  farm_name=:farm_name, farm_size=:farm_size, latitude=:latitude, 
                  longitude=:longitude, farming_method=:farming_method, 
                  product_name=:product_name, product_type=:product_type, 
                  harvest_date=:harvest_date, expected_yield=:expected_yield, 
                  organic_practices=:organic_practices, fee=:fee, 
                  payment_method=:payment_method";

        $stmt = $this->conn->prepare($query);

        // Sanitize inputs
        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        $this->certification_type = htmlspecialchars(strip_tags($this->certification_type));
        $this->certification_standard = htmlspecialchars(strip_tags($this->certification_standard));
        $this->duration = htmlspecialchars(strip_tags($this->duration));
        $this->farm_name = htmlspecialchars(strip_tags($this->farm_name));
        $this->farm_size = htmlspecialchars(strip_tags($this->farm_size));
        $this->latitude = htmlspecialchars(strip_tags($this->latitude));
        $this->longitude = htmlspecialchars(strip_tags($this->longitude));
        $this->farming_method = htmlspecialchars(strip_tags($this->farming_method));
        $this->product_name = htmlspecialchars(strip_tags($this->product_name));
        $this->product_type = htmlspecialchars(strip_tags($this->product_type));
        $this->harvest_date = htmlspecialchars(strip_tags($this->harvest_date));
        $this->expected_yield = htmlspecialchars(strip_tags($this->expected_yield));
        $this->organic_practices = htmlspecialchars(strip_tags($this->organic_practices));
        $this->fee = htmlspecialchars(strip_tags($this->fee));
        $this->payment_method = htmlspecialchars(strip_tags($this->payment_method));

        // Bind parameters
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":certification_type", $this->certification_type);
        $stmt->bindParam(":certification_standard", $this->certification_standard);
        $stmt->bindParam(":duration", $this->duration);
        $stmt->bindParam(":farm_name", $this->farm_name);
        $stmt->bindParam(":farm_size", $this->farm_size);
        $stmt->bindParam(":latitude", $this->latitude);
        $stmt->bindParam(":longitude", $this->longitude);
        $stmt->bindParam(":farming_method", $this->farming_method);
        $stmt->bindParam(":product_name", $this->product_name);
        $stmt->bindParam(":product_type", $this->product_type);
        $stmt->bindParam(":harvest_date", $this->harvest_date);
        $stmt->bindParam(":expected_yield", $this->expected_yield);
        $stmt->bindParam(":organic_practices", $this->organic_practices);
        $stmt->bindParam(":fee", $this->fee);
        $stmt->bindParam(":payment_method", $this->payment_method);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function read($user_id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt;
    }
}
?>