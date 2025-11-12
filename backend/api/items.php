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
        getItems($db);
        break;
    case 'POST':
        createItem($db, $input);
        break;
    case 'PUT':
        updateItem($db, $input);
        break;
    case 'DELETE':
        deleteItem($db, $input);
        break;
}

function getItems($db) {
    $query = "SELECT * FROM items ORDER BY name";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $items = array();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $items[] = $row;
    }
    
    echo json_encode($items);
}

function createItem($db, $input) {
    $query = "INSERT INTO items (id, name, category, current_stock, unit_price, unit_of_measure, reorder_level) VALUES (:id, :name, :category, :stock, :price, :unit, :reorder)";
    $stmt = $db->prepare($query);
    
    $id = 'item-' . time();
    $stmt->bindParam(":id", $id);
    $stmt->bindParam(":name", $input['name']);
    $stmt->bindParam(":category", $input['category']);
    $stmt->bindParam(":stock", $input['current_stock']);
    $stmt->bindParam(":price", $input['unit_price']);
    $stmt->bindParam(":unit", $input['unit_of_measure']);
    $stmt->bindParam(":reorder", $input['reorder_level']);
    
    if($stmt->execute()) {
        echo json_encode(array("message" => "Item created successfully", "id" => $id));
    } else {
        http_response_code(500);
        echo json_encode(array("message" => "Failed to create item"));
    }
}

function updateItem($db, $input) {
    $query = "UPDATE items SET name = :name, category = :category, current_stock = :stock, unit_price = :price, unit_of_measure = :unit, reorder_level = :reorder WHERE id = :id";
    $stmt = $db->prepare($query);
    
    $stmt->bindParam(":id", $input['id']);
    $stmt->bindParam(":name", $input['name']);
    $stmt->bindParam(":category", $input['category']);
    $stmt->bindParam(":stock", $input['current_stock']);
    $stmt->bindParam(":price", $input['unit_price']);
    $stmt->bindParam(":unit", $input['unit_of_measure']);
    $stmt->bindParam(":reorder", $input['reorder_level']);
    
    if($stmt->execute()) {
        echo json_encode(array("message" => "Item updated successfully"));
    } else {
        http_response_code(500);
        echo json_encode(array("message" => "Failed to update item"));
    }
}

function deleteItem($db, $input) {
    $query = "DELETE FROM items WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $input['id']);
    
    if($stmt->execute()) {
        echo json_encode(array("message" => "Item deleted successfully"));
    } else {
        http_response_code(500);
        echo json_encode(array("message" => "Failed to delete item"));
    }
}
?>