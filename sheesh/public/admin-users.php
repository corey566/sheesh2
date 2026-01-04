<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';

requireLogin();
if ($_SESSION['role'] !== 'admin') { header('Location: index.php'); exit; }

$db = new Database();
$conn = $db->getConnection();
$page_title = 'User Management';

$action = $_GET['action'] ?? 'list';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'add') {
    $hashed = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param('ssss', $_POST['username'], $_POST['email'], $hashed, $_POST['role']);
        if ($stmt->execute()) { 
            if ($_POST['role'] === 'instructor') {
                $user_id = $conn->insert_id;
                $conn->query("INSERT INTO instructors (user_id) VALUES ($user_id)");
            }
            $message = 'User added successfully!'; 
            $action = 'list'; 
        }
    } else {
        $message = "Error preparing statement: " . $conn->error;
    }
}

if (isset($_GET['delete'])) {
    $uid = (int)$_GET['delete'];
    $conn->query("DELETE FROM users WHERE user_id = $uid");
    header('Location: admin-users.php');
    exit;
}

include __DIR__ . '/../views/dashboard-header.php';
?>

<?php if ($action === 'list'): ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">User Directory</h2>
        <a href="?action=add" class="btn btn-dark">Add New User</a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success mb-4"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="bento-card p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3">User</th>
                        <th class="py-3">Role</th>
                        <th class="py-3">Joined</th>
                        <th class="text-end pe-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php 
                    $res = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
                    while($row = $res->fetch_assoc()): ?>
                    <tr class="border-bottom">
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div style="width: 32px; height: 32px; background: #eee; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-user text-muted small"></i>
                                </div>
                                <div>
                                    <div class="fw-bold"><?php echo htmlspecialchars($row['username']); ?></div>
                                    <div class="small text-muted"><?php echo htmlspecialchars($row['email']); ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3"><span class="badge bg-light text-dark px-3 py-2"><?php echo ucfirst($row['role']); ?></span></td>
                        <td class="small text-muted"><?php echo date('M Y', strtotime($row['created_at'])); ?></td>
                        <td class="text-end pe-4 py-3">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="?delete=<?php echo $row['user_id']; ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Delete this user?')"><i class="fas fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php elseif ($action === 'add'): ?>
    <div class="col-md-6">
        <div class="bento-card">
            <h4 class="fw-bold mb-4">Create Account</h4>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="johndoe" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Role</label>
                    <select name="role" class="form-select">
                        <option value="student">Student</option>
                        <option value="instructor">Instructor</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-dark px-4">Create User</button>
                    <a href="admin-users.php" class="btn btn-outline-dark px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../views/footer.php'; ?>
