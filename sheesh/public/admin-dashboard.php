<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';

requireLogin();
if ($_SESSION['role'] !== 'admin') { header('Location: index.php'); exit; }

$page_title = 'Admin Overview';
$db = new Database();
$conn = $db->getConnection();

// Stats
$userCount = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$courseCount = $conn->query("SELECT COUNT(*) FROM courses")->fetch_row()[0];
$enrollmentCount = $conn->query("SELECT COUNT(*) FROM enrollments")->fetch_row()[0];
$pendingEnrollments = $conn->query("SELECT COUNT(*) FROM enrollments WHERE status = 'pending'")->fetch_row()[0];

include __DIR__ . '/../views/dashboard-header.php';
?>

<div class="bento-grid">
    <div class="bento-card dark large">
        <div>
            <h1 class="display-4 fw-bold mb-3">System Control</h1>
            <p class="lead opacity-75">Platform oversight and management console. Monitor growth and manage core assets.</p>
        </div>
        <div class="d-flex gap-3">
            <a href="admin-courses.php" class="btn btn-light px-4 py-3 fw-bold">Manage Courses</a>
            <a href="admin-users.php" class="btn btn-outline-light px-4 py-3 fw-bold">User Directory</a>
        </div>
    </div>
    
    <div class="bento-card">
        <h6 class="text-muted small text-uppercase fw-bold mb-1">Total Users</h6>
        <h2 class="fw-bold mb-0"><?php echo $userCount; ?></h2>
        <div class="mt-auto small text-success"><i class="fas fa-arrow-up"></i> Active now</div>
    </div>

    <div class="bento-card">
        <h6 class="text-muted small text-uppercase fw-bold mb-1">Active Courses</h6>
        <h2 class="fw-bold mb-0"><?php echo $courseCount; ?></h2>
        <div class="mt-auto small text-muted">Core assets</div>
    </div>

    <div class="bento-card wide">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <h5 class="fw-bold mb-0">Pending Approvals</h5>
            <span class="badge bg-danger"><?php echo $pendingEnrollments; ?> New</span>
        </div>
        <p class="text-muted small">New student enrollments awaiting verification.</p>
        <a href="admin-enrollments.php" class="btn btn-sm btn-dark mt-auto w-100">Review Now</a>
    </div>

    <div class="bento-card tall">
        <h5 class="fw-bold mb-4">Quick Actions</h5>
        <div class="list-group list-group-flush">
            <a href="admin-courses.php?action=add" class="list-group-item px-0 py-3 bg-transparent d-flex align-items-center gap-3">
                <i class="fas fa-plus-circle text-muted"></i> Create Course
            </a>
            <a href="admin-users.php?action=add" class="list-group-item px-0 py-3 bg-transparent d-flex align-items-center gap-3">
                <i class="fas fa-user-plus text-muted"></i> Add User
            </a>
            <a href="admin-settings.php" class="list-group-item px-0 py-3 bg-transparent d-flex align-items-center gap-3">
                <i class="fas fa-cog text-muted"></i> Settings
            </a>
            <a href="admin-reports.php" class="list-group-item px-0 py-3 bg-transparent d-flex align-items-center gap-3">
                <i class="fas fa-chart-bar text-muted"></i> Full Reports
            </a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
