<?php

class Issue {

    private $conn;
    private $table = "issues";

    public function __construct($db){
        $this->conn = $db;
    }

    public function create($data){

        $query = "INSERT INTO " . $this->table . " 
                 (project_id, title, description, status, priority, assigned_to, created_by) 
                 VALUES (:project_id, :title, :description, :status, :priority, :assigned_to, :created_by)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":project_id", $data->project_id);
        $stmt->bindParam(":title", $data->title);
        $stmt->bindParam(":description", $data->description);
        $stmt->bindParam(":status", $data->status);
        $stmt->bindParam(":priority", $data->priority);
        $stmt->bindParam(":assigned_to", $data->assigned_to);
        $stmt->bindParam(":created_by", $data->created_by);

        return $stmt->execute();
    }

    public function getIssuesByProject($projectId, $userId){

    $query = "SELECT * FROM " . $this->table . " 
              WHERE project_id = :project_id 
              AND is_deleted = 0";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(":project_id", $projectId);
    $stmt->execute();

    return $stmt;
}

public function updateIssue($id, $userId, $data){

    $query = "UPDATE " . $this->table . "
              SET 
                title = :title,
                description = :description,
                status = :status,
                priority = :priority
              WHERE id = :id 
              AND is_deleted = 0";

    $stmt = $this->conn->prepare($query);

    $stmt->bindParam(":title", $data->title);
    $stmt->bindParam(":description", $data->description);
    $stmt->bindParam(":status", $data->status);
    $stmt->bindParam(":priority", $data->priority);
    $stmt->bindParam(":id", $id);

    $stmt->execute();
return $stmt->rowCount() > 0;
}

public function deleteIssue($id){

    $query = "UPDATE " . $this->table . " 
              SET is_deleted = 1 
              WHERE id = :id";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(":id", $id);

    $stmt->execute();
    return $stmt->rowCount() > 0;
}

public function getIssueById($id){

    $query = "SELECT * FROM " . $this->table . "
              WHERE id = :id 
              AND is_deleted = 0";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(":id", $id);
    $stmt->execute();

    return $stmt;
}




}
?>
