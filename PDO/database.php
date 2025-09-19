<?php
class Database {
    // Database connection details
    private $host = 'localhost';
    private $db_name = 'PDO_data'; 
    private $username = 'root';         
    private $password = '';            
    private $conn;

    // Establish database connection
    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }

        return $this->conn;
    }

    // Create method
    public function create($query, $params) {
        $stmt = $this->getConnection()->prepare($query);
        return $stmt->execute($params);
    }

    // Read method
    public function read($query, $params = []) {
        $stmt = $this->getConnection()->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Update method
    public function update($query, $params) {
        $stmt = $this->getConnection()->prepare($query);
        return $stmt->execute($params);
    }

    // Delete method
    public function delete($query, $params) {
        $stmt = $this->getConnection()->prepare($query);
        return $stmt->execute($params);
    }
}
?>
