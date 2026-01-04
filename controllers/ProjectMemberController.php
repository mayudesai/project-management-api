<?php

include_once "./models/ProjectMember.php";
include_once "./middleware/AuthMiddleware.php";

class ProjectMemberController {

    private $db;

    public function __construct($db){
        $this->db = $db;
    }

    public function addMember($data){

        if(
            !isset($data->project_id) ||
            !isset($data->user_id)
        ){
            http_response_code(400);
            return ["message" => "Project ID and User ID are required"];
        }

        $user = AuthMiddleware::verifyToken();
        $projectId = $data->project_id;
        $memberId = $data->user_id;

        // CHECK PROJECT
        $query = "SELECT created_by, is_deleted 
                  FROM projects 
                  WHERE id = :id";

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

        // ONLY OWNER CAN ADD MEMBER
        if($project['created_by'] != $user->id){
            http_response_code(403);
            return ["message" => "Only Project Owner can add members"];
        }

        $member = new ProjectMember($this->db);

        // CHECK IF ALREADY MEMBER
        if($member->isAlreadyMember($projectId, $memberId)){
            http_response_code(400);
            return ["message" => "User is already a member of this project"];
        }

        if($member->addMember($projectId, $memberId)){
            return ["message" => "Member Added Successfully"];
        } else {
            http_response_code(500);
            return ["message" => "Failed to Add Member"];
        }
    }

    public function getMembers($projectId){

    if(!$projectId){
        http_response_code(400);
        return ["message" => "Project ID Required"];
    }

    $user = AuthMiddleware::verifyToken();

    // CHECK PROJECT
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

    // OWNER OR MEMBER CAN VIEW MEMBERS
    $member = new ProjectMember($this->db);
    $stmtMembers = $member->getMembers($projectId);
    $members = $stmtMembers->fetchAll(PDO::FETCH_ASSOC);

    return $members;
}

public function removeMember($projectId, $memberId){

    if(!$projectId || !$memberId){
        http_response_code(400);
        return ["message" => "Project ID and User ID are required"];
    }

    $user = AuthMiddleware::verifyToken();

    // CHECK PROJECT
    $query = "SELECT created_by, is_deleted 
              FROM projects 
              WHERE id = :id";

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

    // ONLY OWNER CAN REMOVE
    if($project['created_by'] != $user->id){
        http_response_code(403);
        return ["message" => "Only Project Owner can remove members"];
    }

    // OPTIONAL: Prevent Removing Self
    if($memberId == $user->id){
        http_response_code(400);
        return ["message" => "Owner cannot remove themselves"];
    }

    $member = new ProjectMember($this->db);

    if($member->removeMember($projectId, $memberId)){
        return ["message" => "Member Removed Successfully"];
    } 
    else {
        http_response_code(400);
        return ["message" => "User is not a member of this project"];
    }
}


}
?>
