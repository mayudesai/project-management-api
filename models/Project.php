<?php

class Project {

    private $conn;
    private $table = "projects";

    public $name;
    public $description;
    public $created_by;

    public function __construct($db){
        $this->conn = $db;
    }

    public function create(){
        $query = "INSERT INTO " . $this->table . " 
                  (name, description, created_by) 
                  VALUES (:name, :description, :created_by)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":created_by", $this->created_by);

        return $stmt->execute();
    }

    public function getUserProjects($userId){
        $query = "SELECT * FROM " . $this->table . " 
          WHERE created_by = :user_id AND is_deleted = 0";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(":user_id", $userId);
    $stmt->execute();

    return $stmt;
}

public function getProjectById($id, $userId){
    $query = "SELECT * FROM " . $this->table . " 
              WHERE id = :id AND created_by = :user_id 
              AND is_deleted = 0";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(":id", $id);
    $stmt->bindParam(":user_id", $userId);
    $stmt->execute();

    return $stmt;
}

public function updateProject($id, $userId, $name, $description){
    $query = "UPDATE " . $this->table . " 
              SET name = :name, description = :description 
              WHERE id = :id AND created_by = :user_id";

    $stmt = $this->conn->prepare($query);

    $stmt->bindParam(":name", $name);
    $stmt->bindParam(":description", $description);
    $stmt->bindParam(":id", $id);
    $stmt->bindParam(":user_id", $userId);

    return $stmt->execute();
}

public function deleteProject($id, $userId){
    $query = "UPDATE " . $this->table . " 
              SET is_deleted = 1 
              WHERE id = :id AND created_by = :user_id";

    $stmt = $this->conn->prepare($query);

    $stmt->bindParam(":id", $id);
    $stmt->bindParam(":user_id", $userId);

    return $stmt->execute();
}



}
?>
