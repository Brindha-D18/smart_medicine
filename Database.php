<?php
class Database {
    private $host = 'localhost';
    private $username = 'root';
    private $password = 'root@1234';
    private $dbname = 'smart_medicine_inventory';
    public $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->dbname);
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }

    // ✅ Add a prepare method to support prepared statements
    public function prepare($sql) {
        return $this->conn->prepare($sql);
    }
}
?>
