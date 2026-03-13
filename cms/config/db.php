<?php
// cms/config/db.php

class Database {
    private $host = '127.0.0.1';
    private $user = 'headfuig_CRM';
    private $pass = 'XttWyw[_I2u['; // Existing credential from database.php
    private $name = 'headfuig_CRM';
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->name);
            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }
            $this->conn->set_charset("utf8mb4");
        } catch(Exception $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
