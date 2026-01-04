<?php

include_once "./controllers/ProjectController.php";
include_once "./config/database.php";

$database = new Database();
$db = $database->getConnection();

$projectController = new ProjectController($db);

$requestMethod = $_SERVER["REQUEST_METHOD"];
$action = trim($_GET['route'] ?? '');

$data = json_decode(file_get_contents("php://input"));

// CREATE PROJECT
if ($action === "createProject" && $requestMethod === "POST") {
    $response = $projectController->create($data);
    echo json_encode($response);
}

// GET ALL PROJECTS
else if ($action === "getProjects" && $requestMethod === "GET") {
    $response = $projectController->getProjects();
    echo json_encode($response);
}

// GET SINGLE PROJECT
else if ($action === "getProject" && $requestMethod === "GET") {

    $projectId = $_GET['id'] ?? null;

    if(!$projectId){
        http_response_code(400);
        echo json_encode(["message" => "Project ID Required"]);
        exit;
    }

    $response = $projectController->getProject($projectId);
    echo json_encode($response);
}

// UPDATE PROJECT
else if ($action === "updateProject" && $requestMethod === "PUT") {

    $projectId = $_GET['id'] ?? null;

    if(!$projectId){
        http_response_code(400);
        echo json_encode(["message" => "Project ID Required"]);
        exit;
    }

    $response = $projectController->updateProject($projectId, $data);
    echo json_encode($response);
}

// DELETE PROJECT
else if ($action === "deleteProject" && $requestMethod === "DELETE") {

    $projectId = $_GET['id'] ?? null;

    if(!$projectId){
        http_response_code(400);
        echo json_encode(["message" => "Project ID Required"]);
        exit;
    }

    $response = $projectController->deleteProject($projectId);
    echo json_encode($response);
}


// INVALID
else {
    http_response_code(405);
    echo json_encode(["message" => "Invalid Request"]);
}

?>
