<?php

include_once "./controllers/ProjectMemberController.php";
include_once "./config/database.php";

$database = new Database();
$db = $database->getConnection();

$controller = new ProjectMemberController($db);

$requestMethod = $_SERVER["REQUEST_METHOD"];
$action = trim($_GET['route'] ?? '');

$data = json_decode(file_get_contents("php://input"));

if($action === "addMember" && $requestMethod === "POST"){
    $response = $controller->addMember($data);
    echo json_encode($response);
}

else if($action === "getMembers" && $requestMethod === "GET"){

    $projectId = $_GET['project_id'] ?? null;

    $response = $controller->getMembers($projectId);
    echo json_encode($response);
}

else if($action === "removeMember" && $requestMethod === "DELETE"){

    $projectId = $_GET['project_id'] ?? null;
    $userId = $_GET['user_id'] ?? null;

    $response = $controller->removeMember($projectId, $userId);
    echo json_encode($response);
}


else {
    http_response_code(405);
    echo json_encode(["message" => "Invalid Request"]);
}
?>
