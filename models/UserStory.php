<?php

class UserStory {

    private $conn;
    private $table = "user_stories";

    public function __construct($db){
        $this->conn = $db;
    }

    public function create($data){

        $query = "INSERT INTO " . $this->table . "
        (project_id, issue_id, title, description, status, assigned_to, created_by)
        VALUES
        (:project_id, :issue_id, :title, :description, :status, :assigned_to, :created_by)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":project_id", $data->project_id);
        $stmt->bindParam(":issue_id", $data->issue_id);
        $stmt->bindParam(":title", $data->title);
        $stmt->bindParam(":description", $data->description);
        $stmt->bindParam(":status", $data->status);
        $stmt->bindParam(":assigned_to", $data->assigned_to);
        $stmt->bindParam(":created_by", $data->created_by);

        return $stmt->execute();
    }

    public function getStoriesByIssue($issueId){

    $query = "SELECT 
                us.id,
                us.project_id,
                us.issue_id,
                us.title,
                us.description,
                us.status,
                us.assigned_to,
                u.name AS assigned_user_name,
                u.email AS assigned_user_email,
                us.created_by,
                us.created_at,
                us.updated_at
            FROM user_stories us
            JOIN users u 
                ON us.assigned_to = u.id
            WHERE us.issue_id = :issue_id
            AND us.is_deleted = 0";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(":issue_id", $issueId);
    $stmt->execute();

    return $stmt;
}

public function updateStory($id, $data){

    $query = "UPDATE " . $this->table . "
              SET 
                title = :title,
                description = :description,
                assigned_to = :assigned_to
              WHERE id = :id
              AND is_deleted = 0";

    $stmt = $this->conn->prepare($query);

    $stmt->bindParam(":title", $data->title);
    $stmt->bindParam(":description", $data->description);
    $stmt->bindParam(":assigned_to", $data->assigned_to);
    $stmt->bindParam(":id", $id);

    $stmt->execute();
    return $stmt->rowCount() > 0;
}

public function deleteStory($id){

    $query = "UPDATE " . $this->table . "
              SET is_deleted = 1
              WHERE id = :id";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(":id", $id);

    $stmt->execute();
    return $stmt->rowCount() > 0;
}


}
?>
