<?php
class Enrollment {
    private $conn;
    private $table = 'enrollments';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function enrollStudent($student_id, $course_id, $schedule_id = null) {
        try {
            $query = "SELECT COUNT(*) as exists FROM {$this->table}
                     WHERE student_id = ? AND course_id = ? AND status = 'active'";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param('ii', $student_id, $course_id);
            $stmt->execute();
            $result = $stmt->get_result()->fetch_assoc();

            if ($result['exists'] > 0) {
                return ['success' => false, 'message' => 'Already enrolled in this course'];
            }

            $insert_query = "INSERT INTO {$this->table}
                           (student_id, course_id, schedule_id, payment_status, status)
                           VALUES (?, ?, ?, 'pending', 'active')";

            $insert_stmt = $this->conn->prepare($insert_query);
            $insert_stmt->bind_param('iii', $student_id, $course_id, $schedule_id);

            if ($insert_stmt->execute()) {
                return ['success' => true, 'enrollment_id' => $this->conn->insert_id];
            }

            return ['success' => false, 'message' => 'Enrollment failed'];
        } catch (Exception $e) {
            error_log('Enrollment Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'An error occurred'];
        }
    }

    public function getStudentEnrollments($student_id) {
        try {
            $query = "SELECT e.*, c.title, c.fee, cat.name as category_name,
                             s.start_date, s.end_date
                     FROM {$this->table} e
                     JOIN courses c ON e.course_id = c.course_id
                     LEFT JOIN categories cat ON c.category_id = cat.category_id
                     LEFT JOIN schedules s ON e.schedule_id = s.schedule_id
                     WHERE e.student_id = ? AND e.status IN ('active', 'completed')
                     ORDER BY e.enrollment_date DESC";

            $stmt = $this->conn->prepare($query);
            $stmt->bind_param('i', $student_id);
            $stmt->execute();

            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        } catch (Exception $e) {
            error_log('Get Enrollments Error: ' . $e->getMessage());
            return [];
        }
    }

    public function updateProgress($enrollment_id, $progress) {
        try {
            $query = "UPDATE {$this->table} SET progress = ? WHERE enrollment_id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param('ii', $progress, $enrollment_id);

            return $stmt->execute() ?
                ['success' => true] :
                ['success' => false];
        } catch (Exception $e) {
            error_log('Update Progress Error: ' . $e->getMessage());
            return ['success' => false];
        }
    }

    public function markPaymentComplete($enrollment_id, $amount) {
        try {
            $query = "UPDATE {$this->table}
                     SET payment_status = 'completed', amount_paid = ?
                     WHERE enrollment_id = ?";

            $stmt = $this->conn->prepare($query);
            $stmt->bind_param('di', $amount, $enrollment_id);

            return $stmt->execute() ?
                ['success' => true] :
                ['success' => false];
        } catch (Exception $e) {
            error_log('Payment Update Error: ' . $e->getMessage());
            return ['success' => false];
        }
    }

    public function completeEnrollment($enrollment_id) {
        try {
            $query = "UPDATE {$this->table}
                     SET status = 'completed', completion_date = NOW(), progress = 100
                     WHERE enrollment_id = ?";

            $stmt = $this->conn->prepare($query);
            $stmt->bind_param('i', $enrollment_id);

            return $stmt->execute();
        } catch (Exception $e) {
            error_log('Complete Enrollment Error: ' . $e->getMessage());
            return false;
        }
    }

    public function getEnrollmentById($enrollment_id) {
        try {
            $query = "SELECT e.*, c.title, c.fee
                     FROM {$this->table} e
                     JOIN courses c ON e.course_id = c.course_id
                     WHERE e.enrollment_id = ?";

            $stmt = $this->conn->prepare($query);
            $stmt->bind_param('i', $enrollment_id);
            $stmt->execute();

            return $stmt->get_result()->fetch_assoc();
        } catch (Exception $e) {
            error_log('Get Enrollment Error: ' . $e->getMessage());
            return null;
        }
    }
}
?>
