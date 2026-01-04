<?php

include_once "./models/Project.php";
include_once "./middleware/AuthMiddleware.php";

class ProjectController {

    private $db;

    public function __construct($db){
        $this->db = $db;
    }

    public function create($data){

        if(!isset($data->name)){
            http_response_code(400);
            return ["message" => "Project name required"];
        }

        $user = AuthMiddleware::verifyToken();

        $project = new Project($this->db);
        $project->name = $data->name;
        $project->description = $data->description ?? '';
        $project->created_by = $user->id;

        if($project->create()){
            http_response_code(201);
            return ["message" => "Project Created Successfully"];
        } else {
            http_response_code(500);
            return ["message" => "Failed to create project"];
        }
    }

    public function getProjects(){

    $user = AuthMiddleware::verifyToken();

    $project = new Project($this->db);

    $stmt = $project->getUserProjects($user->id);
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return $projects;
}

public function getProject($projectId){

    $user = AuthMiddleware::verifyToken();

    $project = new Project($this->db);

    $stmt = $project->getProjectById($projectId, $user->id);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if($data){
        return $data;
    } else {
        http_response_code(404);
        return ["message" => "Project Not Found"];
    }
}

public function updateProject($projectId, $data){

    if(!isset($data->name)){
        http_response_code(400);
        return ["message" => "Project name required"];
    }

    $user = AuthMiddleware::verifyToken();

    $project = new Project($this->db);

    $updated = $project->updateProject(
        $projectId,
        $user->id,
        $data->name,
        $data->description ?? ''
    );

    if($updated){
        return ["message" => "Project Updated Successfully"];
    } else {
        http_response_code(400);
        return ["message" => "Project Not Found or Not Allowed"];
    }
}

public function deleteProject($projectId){

    $user = AuthMiddleware::verifyToken();

    $project = new Project($this->db);

    $deleted = $project->deleteProject($projectId, $user->id);

    if($deleted){
        return ["message" => "Project Deleted (Archived) Successfully"];
    } else {
        http_response_code(400);
        return ["message" => "Project Not Found or Not Allowed"];
    }
}




}
?>
