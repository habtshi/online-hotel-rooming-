<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../config/database.php';
include_once '../../models/Property.php';
include_once '../../models/View.php';

$database = new Database();
$db = $database->getConnection();

$property = new Property($db);
$view = new View($db);

$type = isset($_GET['type']) ? $_GET['type'] : '';

if($type) {
    $stmt = $property->readByType($type);
} else {
    echo json_encode(array("success" => false, "message" => "Type parameter required"));
    exit;
}

$properties_arr = array();

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $view_count = $view->getViewsByProperty($row['id']);
    
    $property_item = array(
        "id" => $row['id'],
        "title" => $row['title'],
        "type" => $row['type'],
        "image" => $row['image_url'],
        "location" => $row['location'],
        "price" => $row['price'],
        "date" => $row['availability_date'],
        "description" => $row['description'],
        "featured" => (bool)$row['featured'],
        "view_count" => $view_count
    );
    
    array_push($properties_arr, $property_item);
}

echo json_encode(array("success" => true, "data" => $properties_arr));
?>