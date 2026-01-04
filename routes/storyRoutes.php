<?php

include_once "./controllers/UserStoryController.php";
include_once "./config/database.php";

$database = new Database();
$db = $database->getConnection();

$controller = new UserStoryController($db);

$requestMethod = $_SERVER["REQUEST_METHOD"];
$action = trim($_GET['route'] ?? '');

$data = json_decode(file_get_contents("php://input"));

if($action === "createStory" && $requestMethod === "POST"){
    $response = $controller->createStory($data);
    echo json_encode($response);
}

else if($action === "getStories" && $requestMethod === "GET"){
    
    $issueId = $_GET['issue_id'] ?? null;
    $response = $controller->getStories($issueId);
    echo json_encode($response);
}

else if($action === "updateStory" && $requestMethod === "PUT"){

    $storyId = $_GET['id'] ?? null;
    $response = $controller->updateStory($storyId, $data);
    echo json_encode($response);
}

else if($action === "deleteStory" && $requestMethod === "DELETE"){

    $storyId = $_GET['id'] ?? null;
    $response = $controller->deleteStory($storyId);
    echo json_encode($response);
}


else {
    http_response_code(405);
    echo json_encode(["message" => "Invalid Request"]);
}
?>
