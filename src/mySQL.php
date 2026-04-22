<?php
require_once 'constants.php';

class MySQL{
    private $conn;

    function __construct(){
        $this->conn = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
        $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
    }

    function getUsers(){
        try {
            $sql = "SELECT username FROM users";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
        return $stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Failed to users: " . $e->getMessage(), 3, __DIR__ . '/sql_errors.log');
            return false;
        }
    }
}