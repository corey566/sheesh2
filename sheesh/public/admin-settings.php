<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';

requireLogin();
if ($_SESSION['role'] !== 'admin') { header('Location: index.php'); exit; }

$db = new Database();
$conn = $db->getConnection();
$page_title = 'Platform Settings';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_category'])) {
        $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->bind_param('s', $_POST['cat_name']);
        if ($stmt->execute()) $message = "Category added!";
    }
}

if (isset($_GET['delete_cat'])) {
    $id = (int)$_GET['delete_cat'];
    $conn->query("DELETE FROM categories WHERE category_id = $id");
    header('Location: admin-settings.php');
    exit;
}

include __DIR__ . '/../views/dashboard-header.php';
?>

<div class="row g-4">
    <div class="col-md-6">
        <div class="bento-card">
            <h4 class="fw-bold mb-4">Course Categories</h4>
            <?php if ($message): ?>
                <div class="alert alert-success py-2 small"><?php echo $message; ?></div>
            <?php endif; ?>
            <form method="POST" class="mb-4">
                <div class="input-group">
                    <input type="text" name="cat_name" class="form-control" placeholder="New category name" required>
                    <button type="submit" name="add_category" class="btn btn-dark">Add</button>
                </div>
            </form>
            <div class="list-group list-group-flush">
                <?php 
                $res = $conn->query("SELECT * FROM categories ORDER BY name");
                while($row = $res->fetch_assoc()): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span><?php echo htmlspecialchars($row['name']); ?></span>
                        <a href="?delete_cat=<?php echo $row['category_id']; ?>" class="text-danger small" onclick="return confirm('Delete category?')"><i class="fas fa-trash"></i></a>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="bento-card">
            <h4 class="fw-bold mb-4">System Configuration</h4>
            <div class="mb-3">
                <label class="form-label small fw-bold">Platform Name</label>
                <input type="text" class="form-control" value="SkillPro Institute" readonly>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">Admin Email</label>
                <input type="email" class="form-control" value="admin@skillpro.com" readonly>
            </div>
            <p class="text-muted small mt-4">Platform settings are currently locked to system defaults.</p>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
