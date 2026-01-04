<?php

class ProjectMember {

    private $conn;
    private $table = "project_members";

    public function __construct($db){
        $this->conn = $db;
    }

    public function isAlreadyMember($projectId, $userId){

        $query = "SELECT id FROM " . $this->table . " 
                  WHERE project_id = :project_id 
                  AND user_id = :user_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":project_id", $projectId);
        $stmt->bindParam(":user_id", $userId);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    public function addMember($projectId, $userId){

        $query = "INSERT INTO " . $this->table . " 
                 (project_id, user_id) 
                 VALUES (:project_id, :user_id)";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":project_id", $projectId);
        $stmt->bindParam(":user_id", $userId);

        return $stmt->execute();
    }

    public function getMembers($projectId){

    $query = "SELECT 
                u.id AS user_id,
                u.name,
                u.email,
                pm.role,
                pm.added_at
              FROM project_members pm
              JOIN users u ON pm.user_id = u.id
              WHERE pm.project_id = :project_id";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(":project_id", $projectId);
    $stmt->execute();

    return $stmt;
}

public function removeMember($projectId, $userId){

    $query = "DELETE FROM " . $this->table . " 
              WHERE project_id = :project_id 
              AND user_id = :user_id";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(":project_id", $projectId);
    $stmt->bindParam(":user_id", $userId);

    $stmt->execute();
    return $stmt->rowCount() > 0;
}


}
?>
