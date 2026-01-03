<?php
class Course {
    private $conn;
    private $table = 'courses';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAllPublished($page = 1, $limit = 12) {
        try {
            $offset = ($page - 1) * $limit;
            $query = "SELECT c.*, cat.name as category_name, u.username as instructor_name
                     FROM {$this->table} c
                     LEFT JOIN categories cat ON c.category_id = cat.category_id
                     LEFT JOIN users u ON c.instructor_id = (
                         SELECT user_id FROM instructors WHERE instructor_id = c.instructor_id
                     )
                     WHERE c.status = 'published'
                     ORDER BY c.created_at DESC
                     LIMIT ? OFFSET ?";

            $stmt = $this->conn->prepare($query);
            $stmt->bind_param('ii', $limit, $offset);
            $stmt->execute();

            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        } catch (Exception $e) {
            error_log('Get Courses Error: ' . $e->getMessage());
            return [];
        }
    }

    public function getTotalCount() {
        try {
            $query = "SELECT COUNT(*) as total FROM {$this->table} WHERE status = 'published'";
            $result = $this->conn->query($query);
            $row = $result->fetch_assoc();
            return $row['total'];
        } catch (Exception $e) {
            error_log('Count Courses Error: ' . $e->getMessage());
            return 0;
        }
    }

    public function searchAndFilter($search = '', $category_id = null, $price_min = 0,
                                   $price_max = 5000, $duration = null, $location_type = null) {
        try {
            $query = "SELECT c.*, cat.name as category_name
                     FROM {$this->table} c
                     LEFT JOIN categories cat ON c.category_id = cat.category_id
                     WHERE c.status = 'published'";

            if (!empty($search)) {
                $search = '%' . $search . '%';
                $query .= " AND (MATCH(c.title, c.description) AGAINST(? IN BOOLEAN MODE)
                           OR c.title LIKE ?)";
            }

            if (!empty($category_id)) {
                $query .= " AND c.category_id = ?";
            }

            $query .= " AND c.fee BETWEEN ? AND ?";

            if (!empty($duration)) {
                if ($duration == '1-4-weeks') {
                    $query .= " AND c.duration_hours BETWEEN 20 AND 80";
                } elseif ($duration == '1-3-months') {
                    $query .= " AND c.duration_hours BETWEEN 81 AND 240";
                } elseif ($duration == '3plus-months') {
                    $query .= " AND c.duration_hours > 240";
                }
            }

            if (!empty($location_type)) {
                $query .= " AND c.location_type = ?";
            }

            $query .= " ORDER BY c.created_at DESC LIMIT 100";

            $stmt = $this->conn->prepare($query);

            $params = [];
            $types = '';

            if (!empty($search)) {
                $search_param = '%' . ltrim($search, '%');
                $params[] = &$search_param;
                $params[] = &$search;
                $types .= 'ss';
            }

            if (!empty($category_id)) {
                $params[] = &$category_id;
                $types .= 'i';
            }

            $params[] = &$price_min;
            $params[] = &$price_max;
            $types .= 'dd';

            if (!empty($location_type)) {
                $params[] = &$location_type;
                $types .= 's';
            }

            if (!empty($params)) {
                $stmt->bind_param($types, ...$params);
            }

            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        } catch (Exception $e) {
            error_log('Search/Filter Error: ' . $e->getMessage());
            return [];
        }
    }

    public function getCourseById($course_id) {
        try {
            $query = "SELECT c.*, cat.name as category_name,
                             u.username as instructor_name, i.bio, i.credentials, i.expertise
                     FROM {$this->table} c
                     LEFT JOIN categories cat ON c.category_id = cat.category_id
                     LEFT JOIN instructors i ON c.instructor_id = i.instructor_id
                     LEFT JOIN users u ON i.user_id = u.user_id
                     WHERE c.course_id = ? AND c.status = 'published'";

            $stmt = $this->conn->prepare($query);
            $stmt->bind_param('i', $course_id);
            $stmt->execute();

            return $stmt->get_result()->fetch_assoc();
        } catch (Exception $e) {
            error_log('Get Course Error: ' . $e->getMessage());
            return null;
        }
    }

    public function getCategories() {
        try {
            $query = "SELECT * FROM categories ORDER BY name ASC";
            $result = $this->conn->query($query);
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (Exception $e) {
            error_log('Get Categories Error: ' . $e->getMessage());
            return [];
        }
    }

    public function createCourse($data) {
        try {
            $query = "INSERT INTO {$this->table}
                     (title, description, category_id, instructor_id, duration_hours,
                      prerequisites, fee, location_type, location, capacity, image_url, status)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $this->conn->prepare($query);
            $stmt->bind_param(
                'ssiiiissiis',
                $data['title'],
                $data['description'],
                $data['category_id'],
                $data['instructor_id'],
                $data['duration_hours'],
                $data['prerequisites'],
                $data['fee'],
                $data['location_type'],
                $data['location'],
                $data['capacity'],
                $data['image_url'],
                $data['status']
            );

            if ($stmt->execute()) {
                return ['success' => true, 'course_id' => $this->conn->insert_id];
            }

            return ['success' => false, 'message' => 'Failed to create course'];
        } catch (Exception $e) {
            error_log('Create Course Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'An error occurred'];
        }
    }

    public function updateCourse($course_id, $data) {
        try {
            $query = "UPDATE {$this->table} SET
                     title = ?, description = ?, category_id = ?, duration_hours = ?,
                     prerequisites = ?, fee = ?, location_type = ?, location = ?,
                     capacity = ?, image_url = ?, status = ?
                     WHERE course_id = ?";

            $stmt = $this->conn->prepare($query);
            $stmt->bind_param(
                'ssiiissiisii',
                $data['title'],
                $data['description'],
                $data['category_id'],
                $data['duration_hours'],
                $data['prerequisites'],
                $data['fee'],
                $data['location_type'],
                $data['location'],
                $data['capacity'],
                $data['image_url'],
                $data['status'],
                $course_id
            );

            return $stmt->execute() ?
                ['success' => true] :
                ['success' => false, 'message' => 'Update failed'];
        } catch (Exception $e) {
            error_log('Update Course Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'An error occurred'];
        }
    }
}
?>
