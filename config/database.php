<?php

class Database {
    private $host = "localhost";
    private $db_name = "project_management";
    private $username = "root";
    private $password = "";
    public $conn;
    private $port = "3307";


    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};port={$this->port};dbname={$this->db_name}",
                $this->username,
                $this->password
            );

            $this->conn->exec("set names utf8");

        } catch(PDOException $exception) {
            echo "Connection failed: " . $exception->getMessage();
        }

        return $this->conn;
    }
}

?>
