<?php

include_once "./models/UserStory.php";
include_once "./middleware/AuthMiddleware.php";

class UserStoryController {

    private $db;

    public function __construct($db){
        $this->db = $db;
    }

    public function createStory($data){

        if(
            !isset($data->project_id) ||
            !isset($data->issue_id) ||
            !isset($data->title) ||
            !isset($data->assigned_to)
        ){
            http_response_code(400);
            return ["message" => "Project ID, Issue ID, Title & Assigned User are required"];
        }

        $user = AuthMiddleware::verifyToken();

        $projectId = $data->project_id;
        $issueId = $data->issue_id;
        $assignedUser = $data->assigned_to;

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

        // ONLY OWNER CAN CREATE STORY
        if($project['created_by'] != $user->id){
            http_response_code(403);
            return ["message" => "Only Project Owner can create user stories"];
        }

        // CHECK ISSUE BELONGS TO PROJECT
        $query = "SELECT id FROM issues WHERE id = :issue_id AND project_id = :project_id AND is_deleted = 0";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":issue_id", $issueId);
        $stmt->bindParam(":project_id", $projectId);
        $stmt->execute();

        if($stmt->rowCount() == 0){
            http_response_code(400);
            return ["message" => "Issue does not belong to this project OR does not exist"];
        }

        // CHECK USER IS PROJECT MEMBER
        $query = "SELECT id FROM project_members WHERE project_id = :project_id AND user_id = :user_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":project_id", $projectId);
        $stmt->bindParam(":user_id", $assignedUser);
        $stmt->execute();

        if($stmt->rowCount() == 0){
            http_response_code(400);
            return ["message" => "Assigned user is not a member of this project"];
        }

        // READY DATA
        $story = new UserStory($this->db);

        $data->description = $data->description ?? '';
        $data->status = $data->status ?? 'todo';
        $data->created_by = $user->id;

        if($story->create($data)){
            http_response_code(201);
            return ["message" => "User Story Created Successfully"];
        }

        http_response_code(500);
        return ["message" => "Failed to create story"];
    }

    public function getStories($issueId){

    if(!$issueId){
        http_response_code(400);
        return ["message" => "Issue ID Required"];
    }

    $user = AuthMiddleware::verifyToken();

    // CHECK ISSUE EXISTS & GET PROJECT ID
    $query = "SELECT project_id, is_deleted 
              FROM issues 
              WHERE id = :id";

    $stmt = $this->db->prepare($query);
    $stmt->bindParam(":id", $issueId);
    $stmt->execute();
    $issue = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$issue){
        http_response_code(404);
        return ["message" => "Issue Not Found"];
    }

    if($issue['is_deleted'] == 1){
        http_response_code(400);
        return ["message" => "Issue is deleted"];
    }

    $projectId = $issue['project_id'];

    // CHECK IF USER IS OWNER OR MEMBER
    $query = "SELECT created_by FROM projects WHERE id = :id";
    $stmt = $this->db->prepare($query);
    $stmt->bindParam(":id", $projectId);
    $stmt->execute();
    $project = $stmt->fetch(PDO::FETCH_ASSOC);

    $isOwner = ($project['created_by'] == $user->id);

    $query = "SELECT id FROM project_members 
              WHERE project_id = :project_id 
              AND user_id = :user_id";

    $stmt = $this->db->prepare($query);
    $stmt->bindParam(":project_id", $projectId);
    $stmt->bindParam(":user_id", $user->id);
    $stmt->execute();

    $isMember = ($stmt->rowCount() > 0);

    if(!$isOwner && !$isMember){
        http_response_code(403);
        return ["message" => "Access Denied"];
    }

    // FETCH STORIES
    $story = new UserStory($this->db);
    $stmt = $story->getStoriesByIssue($issueId);
    $stories = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return $stories;
}

public function updateStory($storyId, $data){

    if(!$storyId){
        http_response_code(400);
        return ["message" => "Story ID is required"];
    }

    $user = AuthMiddleware::verifyToken();

    // GET STORY + PROJECT
    $query = "SELECT project_id, is_deleted FROM user_stories WHERE id = :id";
    $stmt = $this->db->prepare($query);
    $stmt->bindParam(":id", $storyId);
    $stmt->execute();
    $story = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$story){
        http_response_code(404);
        return ["message" => "Story Not Found"];
    }

    if($story['is_deleted'] == 1){
        http_response_code(400);
        return ["message" => "Story is deleted"];
    }

    $projectId = $story['project_id'];

    // CHECK PROJECT OWNER
    $query = "SELECT created_by FROM projects WHERE id = :id";
    $stmt = $this->db->prepare($query);
    $stmt->bindParam(":id", $projectId);
    $stmt->execute();
    $project = $stmt->fetch(PDO::FETCH_ASSOC);

    if($project['created_by'] != $user->id){
        http_response_code(403);
        return ["message" => "Only Project Owner can update story"];
    }

    // VALIDATE DATA
    if(!isset($data->title)){
        http_response_code(400);
        return ["message" => "Title is required"];
    }

    $data->description = $data->description ?? "";
    $data->assigned_to = $data->assigned_to ?? null;

    // CHECK ASSIGNED USER IS PROJECT MEMBER
    if($data->assigned_to){

        $query = "SELECT id FROM project_members 
                  WHERE project_id = :project_id 
                  AND user_id = :user_id";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":project_id", $projectId);
        $stmt->bindParam(":user_id", $data->assigned_to);
        $stmt->execute();

        if($stmt->rowCount() == 0){
            http_response_code(400);
            return ["message" => "Assigned user is not a member of this project"];
        }
    }

    $storyModel = new UserStory($this->db);
    $updated = $storyModel->updateStory($storyId, $data);

    if($updated){
        return ["message" => "Story Updated Successfully"];
    }

    http_response_code(400);
    return ["message" => "No changes made or story not updated"];
}

public function deleteStory($storyId){

    if(!$storyId){
        http_response_code(400);
        return ["message" => "Story ID is required"];
    }

    $user = AuthMiddleware::verifyToken();

    // GET STORY
    $query = "SELECT project_id, is_deleted 
              FROM user_stories 
              WHERE id = :id";

    $stmt = $this->db->prepare($query);
    $stmt->bindParam(":id", $storyId);
    $stmt->execute();
    $story = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$story){
        http_response_code(404);
        return ["message" => "Story Not Found"];
    }

    if($story['is_deleted'] == 1){
        http_response_code(400);
        return ["message" => "Story already deleted"];
    }

    $projectId = $story['project_id'];

    // CHECK PROJECT OWNER
    $query = "SELECT created_by FROM projects WHERE id = :id";
    $stmt = $this->db->prepare($query);
    $stmt->bindParam(":id", $projectId);
    $stmt->execute();
    $project = $stmt->fetch(PDO::FETCH_ASSOC);

    if($project['created_by'] != $user->id){
        http_response_code(403);
        return ["message" => "Only Project Owner can delete story"];
    }

    $storyModel = new UserStory($this->db);

    if($storyModel->deleteStory($storyId)){
        return ["message" => "Story Deleted Successfully"];
    }

    http_response_code(400);
    return ["message" => "Failed to delete story"];
}



}
?>
