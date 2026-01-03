<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';

requireLogin();
if ($_SESSION['role'] !== 'admin') { header('Location: index.php'); exit; }

$db = new Database();
$conn = $db->getConnection();
$page_title = 'Course Management';

$action = $_GET['action'] ?? 'list';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'add') {
    $stmt = $conn->prepare("INSERT INTO courses (title, description, fee, category_id, status) VALUES (?, ?, ?, ?, 'published')");
    $stmt->bind_param('ssdi', $_POST['title'], $_POST['description'], $_POST['fee'], $_POST['category_id']);
    if ($stmt->execute()) { $message = 'Course added successfully!'; $action = 'list'; }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM courses WHERE course_id = $id");
    header('Location: admin-courses.php');
    exit;
}

include __DIR__ . '/../views/dashboard-header.php';
?>

<?php if ($action === 'list'): ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Courses</h2>
        <a href="?action=add" class="btn btn-dark">Add New Course</a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success mb-4"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="bento-card p-0">
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Title</th>
                        <th>Category</th>
                        <th>Fee</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $res = $conn->query("SELECT c.*, cat.name as category_name FROM courses c LEFT JOIN categories cat ON c.category_id = cat.category_id ORDER BY c.created_at DESC");
                    while($row = $res->fetch_assoc()): ?>
                    <tr>
                        <td class="ps-4 fw-bold"><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><span class="badge bg-light text-dark px-3 py-2"><?php echo htmlspecialchars($row['category_name'] ?? 'N/A'); ?></span></td>
                        <td><?php echo formatPrice($row['fee']); ?></td>
                        <td><span class="badge bg-success px-3 py-2"><?php echo ucfirst($row['status']); ?></span></td>
                        <td class="text-end pe-4">
                            <a href="?delete=<?php echo $row['course_id']; ?>" class="text-danger" onclick="return confirm('Delete course?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php elseif ($action === 'add'): ?>
    <div class="col-md-8 col-lg-6">
        <div class="bento-card">
            <h4 class="fw-bold mb-4">Create Course</h4>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Course Title</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. Advanced UI Design" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="5" placeholder="Course outline..."></textarea>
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
                            while($c = $cats->fetch_assoc()): ?>
                                <option value="<?php echo $c['category_id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-dark px-4">Publish Course</button>
                    <a href="admin-courses.php" class="btn btn-outline-dark px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../views/footer.php'; ?>
