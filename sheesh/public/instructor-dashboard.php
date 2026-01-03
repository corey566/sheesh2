<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';

requireLogin();

if ($_SESSION['role'] !== 'instructor') {
    header('Location: index.php');
    exit;
}

$page_title = 'Instructor Portal';
$db = new Database();
$conn = $db->getConnection();

$courses = [];
if ($conn) {
    // Basic query for display
    $q = $conn->prepare("SELECT c.*, cat.name as category_name FROM courses c LEFT JOIN categories cat ON c.category_id = cat.category_id WHERE c.instructor_id = (SELECT instructor_id FROM instructors WHERE user_id = ?)");
    if ($q) {
        $q->bind_param('i', $_SESSION['user_id']);
        $q->execute();
        $courses = $q->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}

include __DIR__ . '/../views/dashboard-header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-5">
    <div>
        <h2 class="fw-bold">My Courses</h2>
        <p class="text-muted small">Manage your active and drafted courses.</p>
    </div>
    <a href="admin-courses.php?action=add" class="btn btn-dark">Create New Course</a>
</div>

<div class="row g-4">
    <?php if (empty($courses)): ?>
        <div class="col-12">
            <div class="bento-card text-center py-5">
                <p class="text-muted">You haven't created any courses yet.</p>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($courses as $c): ?>
            <div class="col-md-6">
                <div class="bento-card">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-light text-dark"><?php echo htmlspecialchars($c['category_name']); ?></span>
                        <span class="small fw-bold <?php echo $c['status'] == 'published' ? 'text-success' : 'text-warning'; ?>">
                            <?php echo ucfirst($c['status']); ?>
                        </span>
                    </div>
                    <h4 class="fw-bold mb-2"><?php echo htmlspecialchars($c['title']); ?></h4>
                    <p class="text-muted small mb-4"><?php echo substr(htmlspecialchars($c['description']), 0, 80); ?>...</p>
                    <div class="d-flex gap-2">
                        <a href="course-detail.php?id=<?php echo $c['course_id']; ?>" class="btn btn-sm btn-outline-dark">View</a>
                        <a href="admin-courses.php?action=edit&id=<?php echo $c['course_id']; ?>" class="btn btn-sm btn-dark">Edit</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
