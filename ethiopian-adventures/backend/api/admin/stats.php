<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../config/database.php';
include_once '../../models/View.php';
include_once '../../models/Booking.php';

$database = new Database();
$db = $database->getConnection();

$view = new View($db);
$booking = new Booking($db);

$stats = $view->getStats();
$stats['total_bookings'] = $booking->getCount();

echo json_encode(array("success" => true, "data" => $stats));
?>