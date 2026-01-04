<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';

requireLogin();
if ($_SESSION['role'] !== 'instructor') { header('Location: index.php'); exit; }

$db = new Database();
$conn = $db->getConnection();
$course_id = (int)($_GET['course_id'] ?? 0);

// Verify ownership
$stmt = $conn->prepare("SELECT title FROM courses WHERE course_id = ? AND instructor_id = (SELECT instructor_id FROM instructors WHERE user_id = ?)");
$stmt->bind_param('ii', $course_id, $_SESSION['user_id']);
$stmt->execute();
$course = $stmt->get_result()->fetch_assoc();

if (!$course) { header('Location: instructor-courses.php'); exit; }

$page_title = 'Manage Content - ' . $course['title'];
$action = $_GET['action'] ?? 'list';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'add') {
    $stmt = $conn->prepare("INSERT INTO lessons (course_id, title, content, order_num) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('issi', $course_id, $_POST['title'], $_POST['content'], $_POST['order_num']);
    $stmt->execute();
}

include __DIR__ . '/../views/dashboard-header.php';
?>

<div class="mb-5">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold"><?php echo htmlspecialchars($course['title']); ?></h2>
            <p class="text-muted">Course Curriculum & Lessons</p>
        </div>
        <a href="instructor-courses.php" class="btn btn-outline-dark">Back to Courses</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="bento-card">
            <h5 class="fw-bold mb-4">Add New Lesson</h5>
            <form method="POST" action="?course_id=<?php echo $course_id; ?>&action=add">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Lesson Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Order Number</label>
                    <input type="number" name="order_num" class="form-control" value="1" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Content</label>
                    <textarea name="content" class="form-control" rows="6" required></textarea>
                </div>
                <button type="submit" class="btn btn-dark w-100">Save Lesson</button>
            </form>
        </div>
    </div>
    <div class="col-md-8">
        <div class="bento-card">
            <h5 class="fw-bold mb-4">Curriculum Outline</h5>
            <div class="list-group list-group-flush">
                <?php 
                $res = $conn->query("SELECT * FROM lessons WHERE course_id = $course_id ORDER BY order_num ASC");
                if ($res->num_rows === 0): ?>
                    <p class="text-muted text-center py-4">No lessons added yet.</p>
                <?php else: while($l = $res->fetch_assoc()): ?>
                    <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge bg-light text-dark me-2">#<?php echo $l['order_num']; ?></span>
                            <span class="fw-bold"><?php echo htmlspecialchars($l['title']); ?></span>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-outline-dark"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                <?php endwhile; endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
