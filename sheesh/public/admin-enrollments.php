<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';

requireLogin();
if ($_SESSION['role'] !== 'admin') { header('Location: index.php'); exit; }

$db = new Database();
$conn = $db->getConnection();
$page_title = 'Enrollment Management';

if (isset($_GET['approve']) && $conn) {
    $eid = (int)$_GET['approve'];
    $conn->query("UPDATE enrollments SET status = 'active' WHERE enrollment_id = $eid");
    header('Location: admin-enrollments.php');
    exit;
}

if (isset($_GET['delete']) && $conn) {
    $eid = (int)$_GET['delete'];
    $conn->query("DELETE FROM enrollments WHERE enrollment_id = $eid");
    header('Location: admin-enrollments.php');
    exit;
}

include __DIR__ . '/../views/dashboard-header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Enrollments</h2>
</div>

<div class="bento-card p-0">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">ID</th>
                    <th>Student</th>
                    <th>Course</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $res = $conn->query("SELECT e.*, u.username, c.title FROM enrollments e JOIN users u ON e.user_id = u.user_id JOIN courses c ON e.course_id = c.course_id ORDER BY e.enrollment_date DESC");
                if ($res):
                    while($row = $res->fetch_assoc()): ?>
                    <tr>
                        <td class="ps-4">#<?php echo $row['enrollment_id']; ?></td>
                        <td class="fw-bold"><?php echo htmlspecialchars($row['username']); ?></td>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td class="small text-muted"><?php echo date('M d, Y', strtotime($row['enrollment_date'])); ?></td>
                        <td>
                            <span class="badge <?php echo $row['status'] == 'active' ? 'bg-success' : 'bg-warning text-dark'; ?> px-3 py-2">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <?php if ($row['status'] == 'pending'): ?>
                                <a href="?approve=<?php echo $row['enrollment_id']; ?>" class="btn btn-sm btn-dark me-2">Approve</a>
                            <?php endif; ?>
                            <a href="?delete=<?php echo $row['enrollment_id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; 
                else:
                    echo "<tr><td colspan='6' class='text-center py-4'>Error loading enrollments: " . $conn->error . "</td></tr>";
                endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
