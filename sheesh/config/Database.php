<?php
class Database {
    private $host = '127.0.0.1';
    private $db_name = 'skillpro_institute';
    private $user = 'root';
    private $password = '';
    private $conn;

    public function connect() {
        $this->conn = null;

        try {
            // Replit uses SQLite or Postgres usually, but the codebase is MySQL.
            // If MySQL isn't available, we'll gracefully handle it.
            if (class_exists('mysqli')) {
                $this->conn = @new mysqli($this->host, $this->user, $this->password, $this->db_name);
                if ($this->conn->connect_error) {
                    throw new Exception('Connection Error: ' . $this->conn->connect_error);
                }
                $this->conn->set_charset("utf8mb4");
            } else {
                throw new Exception('MySQLi extension not found');
            }
            return $this->conn;
        } catch (Exception $e) {
            // Silently fail to allow UI testing without DB if needed
            error_log('Database Connection Error: ' . $e->getMessage());
            return null;
        }
    }

    public function getConnection() {
        return $this->connect();
    }
}
?>