<?php

include_once "./controllers/IssueController.php";
include_once "./config/database.php";

$database = new Database();
$db = $database->getConnection();

$issueController = new IssueController($db);

$requestMethod = $_SERVER["REQUEST_METHOD"];
$action = trim($_GET['route'] ?? '');

$data = json_decode(file_get_contents("php://input"));

// CREATE ISSUE
if ($action === "createIssue" && $requestMethod === "POST") {
    $response = $issueController->createIssue($data);
    echo json_encode($response);
}

// GET ISSUES
else if ($action === "getIssues" && $requestMethod === "GET") {

    $projectId = $_GET['project_id'] ?? null;

    $response = $issueController->getIssues($projectId);
    echo json_encode($response);
}

// UPDATE ISSUE
else if ($action === "updateIssue" && $requestMethod === "PUT") {

    $issueId = $_GET['id'] ?? null;

    $response = $issueController->updateIssue($issueId, $data);
    echo json_encode($response);
}

// DELETE ISSUE
else if ($action === "deleteIssue" && $requestMethod === "DELETE") {

    $issueId = $_GET['id'] ?? null;

    $response = $issueController->deleteIssue($issueId);
    echo json_encode($response);
}

// GET SINGLE ISSUE
else if ($action === "getIssue" && $requestMethod === "GET") {

    $issueId = $_GET['id'] ?? null;

    $response = $issueController->getIssue($issueId);
    echo json_encode($response);
}



else {
    http_response_code(405);
    echo json_encode(["message" => "Invalid Request"]);
}

?>
