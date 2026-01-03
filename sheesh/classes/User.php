<?php
class User {
    private $conn;
    private $table = 'users';

    public $user_id;
    public $username;
    public $email;
    public $password_hash;
    public $role;
    public $created_at;
    public $email_verified;
    public $status;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function register($username, $email, $password, $role = 'student') {
        try {
            if ($this->emailExists($email)) {
                return ['success' => false, 'message' => 'Email already registered'];
            }

            if ($this->usernameExists($username)) {
                return ['success' => false, 'message' => 'Username already taken'];
            }

            $password_hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
            $verification_token = bin2hex(random_bytes(32));

            $query = "INSERT INTO {$this->table}
                     (username, email, password_hash, role, verification_token, status)
                     VALUES (?, ?, ?, ?, ?, 'active')";

            $stmt = $this->conn->prepare($query);

            if (!$stmt) {
                return ['success' => false, 'message' => 'Database error'];
            }

            $stmt->bind_param('sssss', $username, $email, $password_hash, $role, $verification_token);

            if ($stmt->execute()) {
                return [
                    'success' => true,
                    'message' => 'Registration successful. Please verify your email.',
                    'user_id' => $this->conn->insert_id
                ];
            }

            return ['success' => false, 'message' => 'Registration failed'];
        } catch (Exception $e) {
            error_log('Registration Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'An error occurred'];
        }
    }

    public function login($email, $password) {
        try {
            $query = "SELECT * FROM {$this->table} WHERE email = ? AND status = 'active'";
            $stmt = $this->conn->prepare($query);

            if (!$stmt) {
                return ['success' => false, 'message' => 'Database error'];
            }

            $stmt->bind_param('s', $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 0) {
                return ['success' => false, 'message' => 'Invalid email or password'];
            }

            $user = $result->fetch_assoc();

            if (!password_verify($password, $user['password_hash'])) {
                return ['success' => false, 'message' => 'Invalid email or password'];
            }

            $update_query = "UPDATE {$this->table} SET last_login = NOW() WHERE user_id = ?";
            $update_stmt = $this->conn->prepare($update_query);
            $update_stmt->bind_param('i', $user['user_id']);
            $update_stmt->execute();

            return [
                'success' => true,
                'user_id' => $user['user_id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'role' => $user['role']
            ];
        } catch (Exception $e) {
            error_log('Login Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'An error occurred'];
        }
    }

    public function getUserById($user_id) {
        try {
            $query = "SELECT * FROM {$this->table} WHERE user_id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param('i', $user_id);
            $stmt->execute();

            return $stmt->get_result()->fetch_assoc();
        } catch (Exception $e) {
            error_log('Get User Error: ' . $e->getMessage());
            return null;
        }
    }

    public function requestPasswordReset($email) {
        try {
            $query = "SELECT user_id FROM {$this->table} WHERE email = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 0) {
                return ['success' => false, 'message' => 'Email not found'];
            }

            $user = $result->fetch_assoc();
            $reset_token = bin2hex(random_bytes(32));
            $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));

            $update_query = "UPDATE {$this->table} SET reset_token = ?, reset_token_expiry = ? WHERE user_id = ?";
            $update_stmt = $this->conn->prepare($update_query);
            $update_stmt->bind_param('ssi', $reset_token, $expiry, $user['user_id']);

            if ($update_stmt->execute()) {
                return ['success' => true, 'token' => $reset_token];
            }

            return ['success' => false, 'message' => 'Failed to generate reset token'];
        } catch (Exception $e) {
            error_log('Password Reset Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'An error occurred'];
        }
    }

    public function resetPassword($token, $new_password) {
        try {
            $query = "SELECT user_id FROM {$this->table}
                     WHERE reset_token = ? AND reset_token_expiry > NOW()";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param('s', $token);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 0) {
                return ['success' => false, 'message' => 'Invalid or expired reset token'];
            }

            $user = $result->fetch_assoc();
            $password_hash = password_hash($new_password, PASSWORD_BCRYPT, ['cost' => 10]);

            $update_query = "UPDATE {$this->table}
                           SET password_hash = ?, reset_token = NULL, reset_token_expiry = NULL
                           WHERE user_id = ?";
            $update_stmt = $this->conn->prepare($update_query);
            $update_stmt->bind_param('si', $password_hash, $user['user_id']);

            if ($update_stmt->execute()) {
                return ['success' => true, 'message' => 'Password reset successfully'];
            }

            return ['success' => false, 'message' => 'Failed to reset password'];
        } catch (Exception $e) {
            error_log('Password Reset Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'An error occurred'];
        }
    }

    private function emailExists($email) {
        $query = "SELECT user_id FROM {$this->table} WHERE email = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('s', $email);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    private function usernameExists($username) {
        $query = "SELECT user_id FROM {$this->table} WHERE username = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('s', $username);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }
}
?>
