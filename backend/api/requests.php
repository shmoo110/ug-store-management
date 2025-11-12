<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch($method) {
    case 'GET':
        getRequests($db);
        break;
    case 'POST':
        createRequest($db, $input);
        break;
    case 'PUT':
        updateRequest($db, $input);
        break;
}

function getRequests($db) {
    $query = "SELECT ir.*, u.full_name as requester_name FROM item_requests ir LEFT JOIN users u ON ir.requester_id = u.id ORDER BY ir.created_at DESC";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $requests = array();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $requests[] = $row;
    }
    
    echo json_encode($requests);
}

function createRequest($db, $input) {
    $query = "INSERT INTO item_requests (id, request_number, requester_id, item_name, quantity_requested, purpose) VALUES (:id, :request_number, :requester_id, :item_name, :quantity, :purpose)";
    $stmt = $db->prepare($query);
    
    $id = 'req-' . time();
    $request_number = 'REQ-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
    
    $stmt->bindParam(":id", $id);
    $stmt->bindParam(":request_number", $request_number);
    $stmt->bindParam(":requester_id", $input['requester_id']);
    $stmt->bindParam(":item_name", $input['item_name']);
    $stmt->bindParam(":quantity", $input['quantity_requested']);
    $stmt->bindParam(":purpose", $input['purpose']);
    
    if($stmt->execute()) {
        echo json_encode(array("message" => "Request created successfully", "id" => $id, "request_number" => $request_number));
    } else {
        http_response_code(500);
        echo json_encode(array("message" => "Failed to create request"));
    }
}

function updateRequest($db, $input) {
    $query = "UPDATE item_requests SET status = :status, quantity_approved = :quantity_approved, approver_id = :approver_id, approved_at = NOW() WHERE id = :id";
    $stmt = $db->prepare($query);
    
    $stmt->bindParam(":id", $input['id']);
    $stmt->bindParam(":status", $input['status']);
    $stmt->bindParam(":quantity_approved", $input['quantity_approved']);
    $stmt->bindParam(":approver_id", $input['approver_id']);
    
    if($stmt->execute()) {
        echo json_encode(array("message" => "Request updated successfully"));
    } else {
        http_response_code(500);
        echo json_encode(array("message" => "Failed to update request"));
    }
}
?>