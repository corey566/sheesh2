<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'skillpro_institute';
    private $user = 'root';
    private $password = '';
    private $conn;

    public function connect() {
        $this->conn = null;

        try {
            $this->conn = new mysqli(
                $this->host,
                $this->user,
                $this->password,
                $this->db_name
            );

            if ($this->conn->connect_error) {
                throw new Exception('Connection Error: ' . $this->conn->connect_error);
            }

            $this->conn->set_charset("utf8mb4");
            return $this->conn;
        } catch (Exception $e) {
            error_log('Database Connection Error: ' . $e->getMessage());
            return null;
        }
    }

    public function getConnection() {
        return $this->connect();
    }
}
?>
