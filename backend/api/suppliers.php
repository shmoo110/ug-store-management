<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch($method) {
    case 'GET':
        getSuppliers($db);
        break;
    case 'POST':
        createSupplier($db, $input);
        break;
    case 'PUT':
        updateSupplier($db, $input);
        break;
    case 'DELETE':
        deleteSupplier($db, $input);
        break;
}

function getSuppliers($db) {
    $query = "SELECT * FROM suppliers ORDER BY name";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $suppliers = array();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $suppliers[] = $row;
    }
    
    echo json_encode($suppliers);
}

function createSupplier($db, $input) {
    $query = "INSERT INTO suppliers (id, name, contact_person, phone, email, address, tin_number) VALUES (:id, :name, :contact_person, :phone, :email, :address, :tin_number)";
    $stmt = $db->prepare($query);
    
    $id = 'supplier-' . time();
    $stmt->bindParam(":id", $id);
    $stmt->bindParam(":name", $input['name']);
    $stmt->bindParam(":contact_person", $input['contact_person']);
    $stmt->bindParam(":phone", $input['phone']);
    $stmt->bindParam(":email", $input['email']);
    $stmt->bindParam(":address", $input['address']);
    $stmt->bindParam(":tin_number", $input['tin_number']);
    
    if($stmt->execute()) {
        echo json_encode(array("message" => "Supplier created successfully", "id" => $id));
    } else {
        http_response_code(500);
        echo json_encode(array("message" => "Failed to create supplier"));
    }
}

function updateSupplier($db, $input) {
    $query = "UPDATE suppliers SET name = :name, contact_person = :contact_person, phone = :phone, email = :email, address = :address, tin_number = :tin_number WHERE id = :id";
    $stmt = $db->prepare($query);
    
    $stmt->bindParam(":id", $input['id']);
    $stmt->bindParam(":name", $input['name']);
    $stmt->bindParam(":contact_person", $input['contact_person']);
    $stmt->bindParam(":phone", $input['phone']);
    $stmt->bindParam(":email", $input['email']);
    $stmt->bindParam(":address", $input['address']);
    $stmt->bindParam(":tin_number", $input['tin_number']);
    
    if($stmt->execute()) {
        echo json_encode(array("message" => "Supplier updated successfully"));
    } else {
        http_response_code(500);
        echo json_encode(array("message" => "Failed to update supplier"));
    }
}

function deleteSupplier($db, $input) {
    $query = "DELETE FROM suppliers WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $input['id']);
    
    if($stmt->execute()) {
        echo json_encode(array("message" => "Supplier deleted successfully"));
    } else {
        http_response_code(500);
        echo json_encode(array("message" => "Failed to delete supplier"));
    }
}
?>