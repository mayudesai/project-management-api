<?php

include_once "./controllers/UserController.php";

$database = new Database();
$db = $database->getConnection();

$userController = new UserController($db);

$requestMethod = $_SERVER["REQUEST_METHOD"];
$action = $_GET['route'] ?? '';

$data = json_decode(file_get_contents("php://input"));

if($action == "register" && $requestMethod == "POST"){
    $response = $userController->register($data);
    echo json_encode($response);
}

else if($action == "login" && $requestMethod == "POST"){
    $response = $userController->login($data);
    echo json_encode($response);
}

else {
    http_response_code(405);
    echo json_encode(["message" => "Invalid Request"]);
}

?>
