<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';

requireLogin();
if ($_SESSION['role'] !== 'instructor') { header('Location: index.php'); exit; }

$page_title = 'Course Management';
$db = new Database();
$conn = $db->getConnection();

$action = $_GET['action'] ?? 'list';
$instructor_id = 0;

if ($conn) {
    $stmt = $conn->prepare("SELECT instructor_id FROM instructors WHERE user_id = ?");
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    $instructor_id = $res['instructor_id'] ?? 0;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'add') {
    $stmt = $conn->prepare("INSERT INTO courses (title, description, fee, category_id, instructor_id, status) VALUES (?, ?, ?, ?, ?, 'draft')");
    $stmt->bind_param('ssdis', $_POST['title'], $_POST['description'], $_POST['fee'], $_POST['category_id'], $instructor_id);
    if ($stmt->execute()) { header('Location: instructor-courses.php'); exit; }
}

include __DIR__ . '/../views/dashboard-header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-5">
    <div>
        <h2 class="fw-bold">My Courses</h2>
        <p class="text-muted small">Manage and create your educational content.</p>
    </div>
    <a href="?action=add" class="btn btn-dark px-4">Create New Course</a>
</div>

<?php if ($action === 'list'): ?>
<div class="row g-4">
    <?php 
    $q = $conn->prepare("SELECT c.*, cat.name as category_name FROM courses c LEFT JOIN categories cat ON c.category_id = cat.category_id WHERE c.instructor_id = ?");
    $q->bind_param('i', $instructor_id);
    $q->execute();
    $courses = $q->get_result()->fetch_all(MYSQLI_ASSOC);
    
    if (empty($courses)): ?>
        <div class="col-12">
            <div class="bento-card text-center py-5">
                <i class="fas fa-book-open fa-3x text-muted mb-3 opacity-25"></i>
                <p class="text-muted">You haven't created any courses yet.</p>
                <a href="?action=add" class="btn btn-dark mt-3">Create First Course</a>
            </div>
        </div>
    <?php else: foreach ($courses as $c): ?>
        <div class="col-md-6">
            <div class="bento-card h-100 hover-card">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <span class="badge bg-light text-dark"><?php echo htmlspecialchars($c['category_name'] ?? 'Uncategorized'); ?></span>
                    <span class="badge <?php echo $c['status'] == 'published' ? 'bg-success text-white' : 'bg-warning text-dark'; ?>">
                        <?php echo ucfirst($c['status']); ?>
                    </span>
                </div>
                <div>
                    <h4 class="fw-bold mb-3"><?php echo htmlspecialchars($c['title']); ?></h4>
                    <p class="text-muted small mb-4 opacity-75"><?php echo substr(htmlspecialchars($c['description']), 0, 120); ?>...</p>
                </div>
                <div class="d-flex gap-2 pt-3 border-top mt-auto">
                    <a href="instructor-content.php?course_id=<?php echo $c['course_id']; ?>" class="btn btn-sm btn-dark flex-grow-1">Manage Content</a>
                    <a href="course-detail.php?id=<?php echo $c['course_id']; ?>" class="btn btn-sm btn-outline-dark px-3"><i class="fas fa-eye"></i></a>
                </div>
            </div>
        </div>
    <?php endforeach; endif; ?>
</div>
<?php elseif ($action === 'add'): ?>
    <div class="col-md-8 col-lg-6">
        <div class="bento-card">
            <h4 class="fw-bold mb-4">Course Details</h4>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Title</label>
                    <input type="text" name="title" class="form-control" required placeholder="Course title">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="5" required placeholder="Describe what students will learn..."></textarea>
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Fee ($)</label>
                        <input type="number" name="fee" class="form-control" placeholder="0.00" step="0.01" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Category</label>
                        <select name="category_id" class="form-select">
                            <?php 
                            $cats = $conn->query("SELECT * FROM categories ORDER BY name");
                            while($cat = $cats->fetch_assoc()): ?>
                                <option value="<?php echo $cat['category_id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-dark px-4">Create Draft</button>
                    <a href="instructor-courses.php" class="btn btn-outline-dark px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../views/footer.php'; ?>
