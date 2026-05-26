<?php

class Database
{
    private $host = "localhost";
    private $db_name = "php-mvc-blog";
    private $username = "root";
    private $password = "";
    public $conn; // PDO connection object

    // Establish a datbase connection  on obj creation
    public function __construct(){
        try{
             // Create a new PDO connection
            $this->conn = new PDO("mysql:host=$this->host;dbname=$this->db_name",$this->username, $this->password);
            // Set character set to UTF-8
            $this->conn->exec("set names uff9");
            // Handle connection errors
            echo "Connection error: " . $exception->getMessage();
        }
    }
}