<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Debug: Get raw input
$raw_input = file_get_contents("php://input");
error_log("Raw input received: " . $raw_input);

// Try to decode JSON
$data = json_decode($raw_input);

// Check if JSON decoding worked
if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(array(
        "success" => false, 
        "message" => "JSON decode error: " . json_last_error_msg(),
        "raw_input" => $raw_input,
        "json_error" => json_last_error()
    ));
    exit;
}


if ($data === null) {
    echo json_encode(array(
        "success" => false, 
        "message" => "Data is null after json_decode",
        "raw_input" => $raw_input,
        "content_type" => $_SERVER['CONTENT_TYPE'] ?? 'Not set',
        "request_method" => $_SERVER['REQUEST_METHOD']
    ));
    exit;
}


if(!empty($data->title) && !empty($data->type) && !empty($data->image) && !empty($data->location) && !empty($data->price)) {
    include_once '../../config/database.php';
    include_once '../../models/Property.php';
    
    $database = new Database();
    $db = $database->getConnection();
    
    $property = new Property($db);
    
    $property->title = $data->title;
    $property->type = $data->type;
    $property->image_url = $data->image;
    $property->location = $data->location;
    $property->price = $data->price;
    $property->availability_date = $data->date ?? 'Available now';
    $property->description = $data->description ?? '';
    $property->featured = $data->featured ?? false;
    
    if($property->create()) {
        echo json_encode(array("success" => true, "message" => "Property created successfully"));
    } else {
        echo json_encode(array("success" => false, "message" => "Unable to create property"));
    }
} else {
    echo json_encode(array(
        "success" => false, 
        "message" => "Missing required fields",
        "received_data" => $data,
        "check_title" => !empty($data->title) ? "OK" : "Missing",
        "check_type" => !empty($data->type) ? "OK" : "Missing",
        "check_image" => !empty($data->image) ? "OK" : "Missing",
        "check_location" => !empty($data->location) ? "OK" : "Missing",
        "check_price" => !empty($data->price) ? "OK" : "Missing"
    ));
}
?>