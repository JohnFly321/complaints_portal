<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'complaints_portal_recovery';
    private $username = 'root';
    private $password = ''; // Default XAMPP password is empty
    private $conn;

    // Method to establish the connection
    public function getConnection() {
        $this->conn = null;

        try {
            // Create a new PDO instance
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password
            );
            
            // Set PDO error mode to exception (catches errors cleanly)
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Set default fetch mode to associative array
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

        } catch(PDOException $exception) {
            // In a live environment, you would log this. For now, we die gracefully.
            die("Connection Error: " . $exception->getMessage());
        }

        return $this->conn;
    }
}
?>