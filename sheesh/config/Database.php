<?php
class Database {
    private $host = '127.0.0.1';
    private $db_name = 'skillpro_institute';
    private $user = 'root';
    private $password = '';
    private $conn;

    public function connect() {
        if ($this->conn !== null) {
            return $this->conn;
        }

        try {
            // Replit environment might not have MySQLi or MySQL running.
            // We'll attempt a connection but gracefully return null if it fails.
            if (class_exists('mysqli')) {
                // Using @ to suppress connection warnings as we handle them via Exception
                $this->conn = @new mysqli($this->host, $this->user, $this->password, $this->db_name);
                
                if ($this->conn->connect_error) {
                    throw new Exception('Connection Error: ' . $this->conn->connect_error);
                }
                
                $this->conn->set_charset("utf8mb4");
            } else {
                throw new Exception('MySQLi extension not available');
            }
            return $this->conn;
        } catch (Exception $e) {
            error_log('Database Connection Error: ' . $e->getMessage());
            $this->conn = null;
            return null;
        }
    }

    public function getConnection() {
        return $this->connect();
    }
}
?>