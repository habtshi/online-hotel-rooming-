<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../config/database.php';
include_once '../../models/User.php';

$database = new Database();
$db = $database->getConnection();

$user = new User($db);

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->username) && !empty($data->email) && !empty($data->password)) {
    $user->username = $data->username;
    
    if($user->usernameExists()) {
        echo json_encode(array("success" => false, "message" => "Username already exists"));
    } else {
        $user->email = $data->email;
        $user->password = password_hash($data->password, PASSWORD_DEFAULT);
        $user->role = 'user';
        
        if($user->create()) {
            echo json_encode(array(
                "success" => true,
                "message" => "User registered successfully"
            ));
        } else {
            echo json_encode(array("success" => false, "message" => "Unable to register user"));
        }
    }
} else {
    echo json_encode(array("success" => false, "message" => "Missing required fields"));
}
?>