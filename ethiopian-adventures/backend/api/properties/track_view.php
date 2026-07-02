<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../config/database.php';
include_once '../../models/View.php';

$database = new Database();
$db = $database->getConnection();

$view = new View($db);

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->property_id)) {
    $view->property_id = $data->property_id;
    $view->user_id = $data->user_id ?? 0;
    
    if($view->track()) {
        echo json_encode(array("success" => true, "message" => "View tracked"));
    } else {
        echo json_encode(array("success" => false, "message" => "Unable to track view"));
    }
} else {
    echo json_encode(array("success" => false, "message" => "Missing property ID"));
}
?>