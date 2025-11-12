<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

if ($method == 'POST') {
    if (isset($input['action'])) {
        switch ($input['action']) {
            case 'login':
                login($db, $input);
                break;
            case 'register':
                register($db, $input);
                break;
            default:
                http_response_code(400);
                echo json_encode(array("message" => "Invalid action"));
        }
    }
}

function login($db, $input) {
    if (!isset($input['name']) || !isset($input['password'])) {
        http_response_code(400);
        echo json_encode(array("error" => array("message" => "Name and password required")));
        return;
    }

    $query = "SELECT id, email, full_name, role, unit FROM users WHERE full_name = :name LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":name", $input['name']);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // For demo purposes, accept any password
        // In production, verify password: password_verify($input['password'], $row['password_hash'])
        
        echo json_encode(array(
            "error" => null,
            "user" => array(
                "id" => $row['id'],
                "email" => $row['email'],
                "full_name" => $row['full_name'],
                "role" => $row['role'],
                "unit" => $row['unit']
            )
        ));
    } else {
        http_response_code(401);
        echo json_encode(array("error" => array("message" => "User not found")));
    }
}

function register($db, $input) {
    if (!isset($input['name']) || !isset($input['password']) || !isset($input['role'])) {
        http_response_code(400);
        echo json_encode(array("message" => "Name, password and role required"));
        return;
    }

    $id = 'user-' . time();
    $email = strtolower(str_replace(' ', '.', $input['name'])) . '@ug.edu.gh';
    $password_hash = password_hash($input['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO users (id, email, full_name, role, unit, password_hash) VALUES (:id, :email, :name, :role, :unit, :password_hash)";
    $stmt = $db->prepare($query);
    
    $stmt->bindParam(":id", $id);
    $stmt->bindParam(":email", $email);
    $stmt->bindParam(":name", $input['name']);
    $stmt->bindParam(":role", $input['role']);
    $stmt->bindParam(":unit", $input['unit']);
    $stmt->bindParam(":password_hash", $password_hash);

    if ($stmt->execute()) {
        echo json_encode(array(
            "message" => "User registered successfully",
            "user" => array(
                "id" => $id,
                "email" => $email,
                "full_name" => $input['name'],
                "role" => $input['role'],
                "unit" => $input['unit']
            )
        ));
    } else {
        http_response_code(500);
        echo json_encode(array("message" => "Registration failed"));
    }
}
?>