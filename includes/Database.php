<?php

class Database {
    private $host = 'localhost';
    private $db_name = 'printhub_egypt';
    private $username = 'root';
    private $password = '';
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            error_log("Connection error: " . $exception->getMessage());
            // In a production environment, you might want to throw a custom exception or return a more generic error.
            die("Database connection failed. Please try again later.");
        }

        return $this->conn;
    }
}

?>