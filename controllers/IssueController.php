<?php

include_once "./models/Issue.php";
include_once "./middleware/AuthMiddleware.php";

class IssueController {

    private $db;

    public function __construct($db){
        $this->db = $db;
    }

    public function createIssue($data){

        if(
            !isset($data->project_id) ||
            !isset($data->title)
        ){
            http_response_code(400);
            return ["message" => "Project ID and Title are required"];
        }

        $user = AuthMiddleware::verifyToken();

            // ⭐ CHECK PROJECT OWNERSHIP ⭐
    $projectId = $data->project_id;

    $query = "SELECT created_by, is_deleted FROM projects WHERE id = :id";
    $stmt = $this->db->prepare($query);
    $stmt->bindParam(":id", $projectId);
    $stmt->execute();
    $project = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$project){
        http_response_code(404);
        return ["message" => "Project Not Found"];
    }

    if($project['is_deleted'] == 1){
        http_response_code(400);
        return ["message" => "Project is deleted"];
    }

    if($project['created_by'] != $user->id){
        http_response_code(403);
        return ["message" => "Only Project Owner can create issues"];
    }

        // ⭐ IF OWNER → ALLOW ISSUE CREATION
        $issue = new Issue($this->db);

        $data->description = $data->description ?? '';
        $data->status = $data->status ?? 'todo';
        $data->priority = $data->priority ?? 'medium';
        $data->assigned_to = $data->assigned_to ?? null;
        $data->created_by = $user->id;

        if($issue->create($data)){
            http_response_code(201);
            return ["message" => "Issue Created Successfully"];
        } else {
            http_response_code(500);
            return ["message" => "Failed to Create Issue"];
        }
    }

    public function getIssues($projectId){

    if(!$projectId){
        http_response_code(400);
        return ["message" => "Project ID Required"];
    }

    $user = AuthMiddleware::verifyToken();

    $issue = new Issue($this->db);

    $stmt = $issue->getIssuesByProject($projectId, $user->id);

    $issues = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return $issues;
}

public function updateIssue($issueId, $data){

    if(!$issueId){
        http_response_code(400);
        return ["message" => "Issue ID Required"];
    }

    if(!isset($data->title)){
        http_response_code(400);
        return ["message" => "Issue title required"];
    }

    $user = AuthMiddleware::verifyToken();

    $issue = new Issue($this->db);

    $data->description = $data->description ?? '';
    $data->status = $data->status ?? 'todo';
    $data->priority = $data->priority ?? 'medium';

    $updated = $issue->updateIssue($issueId, $user->id, $data);

    if($updated){
        return ["message" => "Issue Updated Successfully"];
    } else {
        http_response_code(400);
        return ["message" => "Issue Not Found or Not Allowed"];
    }
}

public function deleteIssue($issueId){

    if(!$issueId){
        http_response_code(400);
        return ["message" => "Issue ID Required"];
    }

    $user = AuthMiddleware::verifyToken();

    $issue = new Issue($this->db);

    $deleted = $issue->deleteIssue($issueId);

    if($deleted){
        return ["message" => "Issue Deleted (Archived) Successfully"];
    } else {
        http_response_code(400);
        return ["message" => "Issue Not Found or Not Allowed"];
    }
}

public function getIssue($issueId){

    if(!$issueId){
        http_response_code(400);
        return ["message" => "Issue ID Required"];
    }

    $user = AuthMiddleware::verifyToken();

    $issue = new Issue($this->db);

    $stmt = $issue->getIssueById($issueId);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if($data){
        return $data;
    } else {
        http_response_code(404);
        return ["message" => "Issue Not Found"];
    }
}




}
?>
