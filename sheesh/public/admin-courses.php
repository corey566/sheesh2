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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'add') {
        $stmt = $conn->prepare("INSERT INTO courses (title, description, fee, category_id, status) VALUES (?, ?, ?, ?, 'published')");
        $stmt->bind_param('ssdi', $_POST['title'], $_POST['description'], $_POST['fee'], $_POST['category_id']);
        if ($stmt->execute()) { $message = 'Course added successfully!'; $action = 'list'; }
    } elseif ($action === 'edit') {
        $stmt = $conn->prepare("UPDATE courses SET title = ?, description = ?, fee = ?, category_id = ?, status = ? WHERE course_id = ?");
        $stmt->bind_param('ssdisi', $_POST['title'], $_POST['description'], $_POST['fee'], $_POST['category_id'], $_POST['status'], $_POST['course_id']);
        if ($stmt->execute()) { $message = 'Course updated successfully!'; $action = 'list'; }
    }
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

    <div class="bento-card p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3">Title</th>
                        <th class="py-3">Category</th>
                        <th class="py-3">Fee</th>
                        <th class="py-3">Status</th>
                        <th class="text-end pe-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php 
                    $res = $conn->query("SELECT c.*, cat.name as category_name FROM courses c LEFT JOIN categories cat ON c.category_id = cat.category_id ORDER BY c.created_at DESC");
                    while($row = $res->fetch_assoc()): ?>
                    <tr class="border-bottom">
                        <td class="ps-4 py-3 fw-bold"><?php echo htmlspecialchars($row['title']); ?></td>
                        <td class="py-3"><span class="badge bg-light text-dark px-3 py-2"><?php echo htmlspecialchars($row['category_name'] ?? 'Uncategorized'); ?></span></td>
                        <td class="py-3 fw-medium"><?php echo formatPrice($row['fee']); ?></td>
                        <td class="py-3"><span class="badge <?php echo $row['status'] == 'published' ? 'bg-success text-white' : 'bg-warning text-dark'; ?> px-3 py-2"><?php echo ucfirst($row['status']); ?></span></td>
                        <td class="text-end pe-4 py-3">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="?action=edit&id=<?php echo $row['course_id']; ?>" class="btn btn-sm btn-outline-dark border-0"><i class="fas fa-edit"></i></a>
                                <a href="?delete=<?php echo $row['course_id']; ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Delete course?')"><i class="fas fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php elseif ($action === 'add' || $action === 'edit'): 
    $course = ['title' => '', 'description' => '', 'fee' => '', 'category_id' => '', 'status' => 'published', 'course_id' => ''];
    if ($action === 'edit') {
        $id = (int)$_GET['id'];
        $res = $conn->query("SELECT * FROM courses WHERE course_id = $id");
        $course = $res->fetch_assoc();
    }
?>
    <div class="col-md-8 col-lg-6">
        <div class="bento-card">
            <h4 class="fw-bold mb-4"><?php echo $action === 'edit' ? 'Edit' : 'Create'; ?> Course</h4>
            <form method="POST">
                <?php if ($action === 'edit'): ?>
                    <input type="hidden" name="course_id" value="<?php echo $course['course_id']; ?>">
                <?php endif; ?>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Course Title</label>
                    <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($course['title']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="5" required><?php echo htmlspecialchars($course['description']); ?></textarea>
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Fee ($)</label>
                        <input type="number" name="fee" class="form-control" step="0.01" value="<?php echo $course['fee']; ?>" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Category</label>
                        <select name="category_id" class="form-select">
                            <?php 
                            $cats = $conn->query("SELECT * FROM categories ORDER BY name");
                            while($c = $cats->fetch_assoc()): ?>
                                <option value="<?php echo $c['category_id']; ?>" <?php echo $c['category_id'] == $course['category_id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($c['name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <?php if ($action === 'edit'): ?>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Status</label>
                    <select name="status" class="form-select">
                        <option value="published" <?php echo $course['status'] == 'published' ? 'selected' : ''; ?>>Published</option>
                        <option value="draft" <?php echo $course['status'] == 'draft' ? 'selected' : ''; ?>>Draft</option>
                        <option value="closed" <?php echo $course['status'] == 'closed' ? 'selected' : ''; ?>>Closed</option>
                    </select>
                </div>
                <?php endif; ?>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-dark px-4"><?php echo $action === 'edit' ? 'Update' : 'Publish'; ?></button>
                    <a href="admin-courses.php" class="btn btn-outline-dark px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../views/footer.php'; ?>
