<?php
header('Content-Type: application/json');
require_once '../../includes/database.php';

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    http_response_code(405);
    echo json_encode(["success"=>false,"message"=>"Method not allowed"]);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);

$required = ['firstName','lastName','email','phone','nid','password','confirmPassword'];
foreach($required as $f){
    if(!isset($input[$f]) || empty(trim($input[$f]))){
        http_response_code(400);
        echo json_encode(["success"=>false,"message"=>"Field '$f' is required"]);
        exit();
    }
}

if(!filter_var($input['email'], FILTER_VALIDATE_EMAIL)){
    http_response_code(400);
    echo json_encode(["success"=>false,"message"=>"Invalid email"]);
    exit();
}
if($input['password'] !== $input['confirmPassword']){
    http_response_code(400);
    echo json_encode(["success"=>false,"message"=>"Passwords do not match"]);
    exit();
}

$database = new Database();
$conn = $database->getConnection();

$stmt = $conn->prepare("SELECT id FROM users WHERE email=:email OR nid=:nid");
$stmt->execute([':email'=>$input['email'],':nid'=>$input['nid']]);
if($stmt->rowCount()>0){
    http_response_code(409);
    echo json_encode(["success"=>false,"message"=>"Email or NID already registered"]);
    exit();
}

$hashed = password_hash($input['password'], PASSWORD_DEFAULT);
$insert = $conn->prepare("INSERT INTO users 
(first_name,last_name,email,phone,nid,password,user_type,created_at) 
VALUES (:firstName,:lastName,:email,:phone,:nid,:password,'farmer',NOW())");
$success = $insert->execute([
    ':firstName'=>$input['firstName'],
    ':lastName'=>$input['lastName'],
    ':email'=>$input['email'],
    ':phone'=>$input['phone'],
    ':nid'=>$input['nid'],
    ':password'=>$hashed
]);

if($success){
    http_response_code(201);
    echo json_encode(["success"=>true,"message"=>"Registration successful"]);
}else{
    http_response_code(500);
    echo json_encode(["success"=>false,"message"=>"Registration failed"]);
}
?>
