<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';

requireLogin();
if ($_SESSION['role'] !== 'admin') { header('Location: index.php'); exit; }

$page_title = 'System Reports';
$db = new Database();
$conn = $db->getConnection();

// Fetch Real Stats
$userCount = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$courseCount = $conn->query("SELECT COUNT(*) FROM courses")->fetch_row()[0];
$enrollmentCount = $conn->query("SELECT COUNT(*) FROM enrollments")->fetch_row()[0];
$totalRevenue = $conn->query("SELECT SUM(c.fee) FROM enrollments e JOIN courses c ON e.course_id = c.course_id WHERE e.status = 'active'")->fetch_row()[0] ?? 0;

include __DIR__ . '/../views/dashboard-header.php';
?>

<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="bento-card text-center">
            <h6 class="text-muted small text-uppercase mb-2">Total Users</h6>
            <h2 class="fw-bold mb-0"><?php echo $userCount; ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bento-card text-center">
            <h6 class="text-muted small text-uppercase mb-2">Active Courses</h6>
            <h2 class="fw-bold mb-0"><?php echo $courseCount; ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bento-card text-center">
            <h6 class="text-muted small text-uppercase mb-2">Enrollments</h6>
            <h2 class="fw-bold mb-0"><?php echo $enrollmentCount; ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bento-card text-center">
            <h6 class="text-muted small text-uppercase mb-2">Total Revenue</h6>
            <h2 class="fw-bold mb-0"><?php echo formatPrice($totalRevenue); ?></h2>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="bento-card">
            <h5 class="fw-bold mb-4">Recent Enrollments</h5>
            <div class="table-responsive">
                <table class="table table-sm small align-middle">
                    <thead>
                        <tr class="text-muted">
                            <th>Student</th>
                            <th>Course</th>
                            <th>Date</th>
                            <th class="text-end">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $res = $conn->query("SELECT u.username, c.title, e.enrollment_date, e.status FROM enrollments e JOIN users u ON e.user_id = u.user_id JOIN courses c ON e.course_id = c.course_id ORDER BY e.enrollment_date DESC LIMIT 5");
                        while($row = $res->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['username']); ?></td>
                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                            <td><?php echo date('M d', strtotime($row['enrollment_date'])); ?></td>
                            <td class="text-end"><span class="badge py-1 px-2 <?php echo $row['status'] == 'active' ? 'bg-success text-white' : 'bg-warning'; ?>"><?php echo $row['status']; ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="bento-card">
            <h5 class="fw-bold mb-4">Top Categories</h5>
            <?php 
            $res = $conn->query("SELECT cat.name, COUNT(c.course_id) as c_count FROM categories cat LEFT JOIN courses c ON cat.category_id = c.category_id GROUP BY cat.category_id ORDER BY c_count DESC LIMIT 5");
            while($row = $res->fetch_assoc()): ?>
            <div class="d-flex justify-content-between mb-3">
                <span class="small"><?php echo htmlspecialchars($row['name']); ?></span>
                <span class="fw-bold small"><?php echo $row['c_count']; ?> Courses</span>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
