<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../config/database.php';
include_once '../../models/Booking.php';

$database = new Database();
$db = $database->getConnection();

$booking = new Booking($db);

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->property_id) && !empty($data->guest_name) && !empty($data->guest_email)) {
    $booking->user_id = $data->user_id;
    $booking->property_id = $data->property_id;
    $booking->guest_name = $data->guest_name;
    $booking->guest_email = $data->guest_email;
    $booking->guest_phone = $data->guest_phone ?? '';
    $booking->check_in = $data->check_in ?? null;
    $booking->check_out = $data->check_out ?? null;
    $booking->guests = $data->guests ?? 1;
    $booking->special_requests = $data->special_requests ?? '';
    
    if($booking->create()) {
        echo json_encode(array("success" => true, "message" => "Booking created successfully"));
    } else {
        echo json_encode(array("success" => false, "message" => "Unable to create booking"));
    }
} else {
    echo json_encode(array("success" => false, "message" => "Missing required fields"));
}
?>