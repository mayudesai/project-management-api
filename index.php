<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

include_once "./config/database.php";

$route = trim($_GET['route'] ?? '');

if ($route === "register" || $route === "login") {
    include "./routes/userRoutes.php";
}

else if ($route === "createProject"  
        || $route === "getProjects" 
        || $route === "getProject"
        || $route === "updateProject"
        || $route === "deleteProject" ) {
    include "./routes/projectRoutes.php";
}

else if (
    $route === "createIssue" ||
    $route === "getIssues" ||
    $route === "getIssue" ||
    $route === "updateIssue" ||
    $route === "deleteIssue"
) {
    include "./routes/issueRoutes.php";
}

else if (
    $route === "addMember" ||
    $route === "getMembers" ||
    $route === "removeMember"
) {
    include "./routes/projectMemberRoutes.php";
}

else if (
    $route === "createStory" ||
    $route === "getStories" ||
    $route === "updateStory" ||
    $route === "deleteStory"
) {
    include "./routes/storyRoutes.php";
}


else {
    echo json_encode(["message" => "API Working"]);
}

?>
