
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../config/database.php';
include_once '../../models/User.php';

$database = new Database();
$db = $database->getConnection();

$user = new User($db);

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        $stmt = $user->getAdmins();
        $users_arr = array();
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            array_push($users_arr, $row);
        }
        
        echo json_encode(array("success" => true, "data" => $users_arr));
        break;
        
    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->username) && !empty($data->email) && !empty($data->password)) {
            $user->username = $data->username;
            $user->email = $data->email;
            $user->password = password_hash($data->password, PASSWORD_DEFAULT);
            $user->role = 'admin';
            
            if($user->usernameExists()) {
                echo json_encode(array("success" => false, "message" => "Username already exists"));
            } else {
                if($user->create()) {
                    echo json_encode(array("success" => true, "message" => "Admin registered successfully"));
                } else {
                    echo json_encode(array("success" => false, "message" => "Unable to register admin"));
                }
            }
        } else {
            echo json_encode(array("success" => false, "message" => "Missing required fields"));
        }
        break;
        
    case 'DELETE':
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->id)) {
            $user->id = $data->id;
            
            if($user->delete()) {
                echo json_encode(array("success" => true, "message" => "Admin deleted successfully"));
            } else {
                echo json_encode(array("success" => false, "message" => "Unable to delete admin"));
            }
        } else {
            echo json_encode(array("success" => false, "message" => "Missing user ID"));
        }
        break;
        
    default:
        echo json_encode(array("success" => false, "message" => "Method not allowed"));
}
?>