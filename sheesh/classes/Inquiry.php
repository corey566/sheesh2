<?php
class Inquiry {
    private $conn;
    private $table = 'inquiries';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function submitInquiry($name, $email, $phone, $inquiry_type, $message) {
        try {
            $name = htmlspecialchars(trim($name));
            $email = htmlspecialchars(trim($email));
            $phone = htmlspecialchars(trim($phone));
            $message = htmlspecialchars(trim($message));

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return ['success' => false, 'message' => 'Invalid email address'];
            }

            if (empty($name) || empty($message)) {
                return ['success' => false, 'message' => 'Name and message are required'];
            }

            $query = "INSERT INTO {$this->table}
                     (name, email, phone, inquiry_type, message, status)
                     VALUES (?, ?, ?, ?, ?, 'new')";

            $stmt = $this->conn->prepare($query);
            $stmt->bind_param('sssss', $name, $email, $phone, $inquiry_type, $message);

            if ($stmt->execute()) {
                $this->sendAutoReply($email, $name);
                return ['success' => true, 'message' => 'Inquiry submitted successfully'];
            }

            return ['success' => false, 'message' => 'Failed to submit inquiry'];
        } catch (Exception $e) {
            error_log('Inquiry Submission Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'An error occurred'];
        }
    }

    public function getAllInquiries($status = null) {
        try {
            $query = "SELECT * FROM {$this->table}";

            if (!empty($status)) {
                $query .= " WHERE status = ?";
            }

            $query .= " ORDER BY created_at DESC";

            $stmt = $this->conn->prepare($query);

            if (!empty($status)) {
                $stmt->bind_param('s', $status);
            }

            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        } catch (Exception $e) {
            error_log('Get Inquiries Error: ' . $e->getMessage());
            return [];
        }
    }

    public function getInquiryById($inquiry_id) {
        try {
            $query = "SELECT * FROM {$this->table} WHERE inquiry_id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param('i', $inquiry_id);
            $stmt->execute();

            return $stmt->get_result()->fetch_assoc();
        } catch (Exception $e) {
            error_log('Get Inquiry Error: ' . $e->getMessage());
            return null;
        }
    }

    public function respondToInquiry($inquiry_id, $response) {
        try {
            $response = htmlspecialchars(trim($response));

            $query = "UPDATE {$this->table}
                     SET admin_response = ?, status = 'resolved', responded_at = NOW()
                     WHERE inquiry_id = ?";

            $stmt = $this->conn->prepare($query);
            $stmt->bind_param('si', $response, $inquiry_id);

            return $stmt->execute() ?
                ['success' => true] :
                ['success' => false];
        } catch (Exception $e) {
            error_log('Respond to Inquiry Error: ' . $e->getMessage());
            return ['success' => false];
        }
    }

    public function updateInquiryStatus($inquiry_id, $status) {
        try {
            $query = "UPDATE {$this->table} SET status = ? WHERE inquiry_id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param('si', $status, $inquiry_id);

            return $stmt->execute();
        } catch (Exception $e) {
            error_log('Update Inquiry Status Error: ' . $e->getMessage());
            return false;
        }
    }

    private function sendAutoReply($email, $name) {
        $to = $email;
        $subject = "We Received Your Inquiry - SkillPro Institute";
        $message = "Dear " . htmlspecialchars($name) . ",\n\n";
        $message .= "Thank you for contacting SkillPro Institute. We have received your inquiry and will respond within 24 hours.\n\n";
        $message .= "Best regards,\n";
        $message .= "SkillPro Institute Support Team\n";

        $headers = "From: support@skillpro.com\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        mail($to, $subject, $message, $headers);
    }
}
?>
