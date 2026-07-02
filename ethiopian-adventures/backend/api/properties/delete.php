<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../config/database.php';
include_once '../../models/Property.php';

$database = new Database();
$db = $database->getConnection();

$property = new Property($db);

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->id)) {
    $property->id = $data->id;
    
    if($property->delete()) {
        echo json_encode(array("success" => true, "message" => "Property deleted successfully"));
    } else {
        echo json_encode(array("success" => false, "message" => "Unable to delete property"));
    }
} else {
    echo json_encode(array("success" => false, "message" => "Missing property ID"));
}
?>