<?php

class Database {
    private $host     = "localhost";
    private $db_name  = "hospital_db_08";
    private $username = "root";
    private $password = "";       // Change if your MySQL has a password
    public  $conn;

    public function getConnection() {
        $this->conn = null;

        $this->conn = mysqli_connect(
            $this->host,
            $this->username,
            $this->password,
            $this->db_name
        );

        if (!$this->conn) {
            die(json_encode([
                "status"  => false,
                "message" => "Database connection failed: " . mysqli_connect_error()
            ]));
        }

        return $this->conn;
    }
}