<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/Inquiry.php';

requireLogin();

if ($_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

$page_title = 'Admin Overview';
$db = new Database();
$conn = $db->getConnection();

$stats = [
    'courses' => 0,
    'students' => 0,
    'instructors' => 0,
    'inquiries' => 0
];

if ($conn) {
    $stats['courses'] = $conn->query("SELECT COUNT(*) FROM courses")->fetch_row()[0] ?? 0;
    $stats['students'] = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetch_row()[0] ?? 0;
    $stats['instructors'] = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'instructor'")->fetch_row()[0] ?? 0;
    $stats['inquiries'] = $conn->query("SELECT COUNT(*) FROM inquiries WHERE status = 'new'")->fetch_row()[0] ?? 0;
}

include __DIR__ . '/../views/dashboard-header.php';
?>

<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="bento-card">
            <small class="text-muted d-block mb-1">Total Courses</small>
            <h2 class="fw-bold mb-0"><?php echo $stats['courses']; ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bento-card">
            <small class="text-muted d-block mb-1">Students</small>
            <h2 class="fw-bold mb-0"><?php echo $stats['students']; ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bento-card">
            <small class="text-muted d-block mb-1">Instructors</small>
            <h2 class="fw-bold mb-0"><?php echo $stats['instructors']; ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bento-card">
            <small class="text-muted d-block mb-1">New Inquiries</small>
            <h2 class="fw-bold mb-0 text-danger"><?php echo $stats['inquiries']; ?></h2>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="bento-card h-100">
            <h5 class="fw-bold mb-4">Quick Actions</h5>
            <div class="row g-3">
                <div class="col-md-4">
                    <a href="admin-courses.php?action=add" class="btn btn-dark w-100 py-3">
                        <i class="fas fa-plus mb-2 d-block"></i> Add Course
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="admin-users.php?action=add" class="btn btn-outline-dark w-100 py-3">
                        <i class="fas fa-user-plus mb-2 d-block"></i> Add User
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="admin-reports.php" class="btn btn-outline-dark w-100 py-3">
                        <i class="fas fa-file-alt mb-2 d-block"></i> Reports
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="bento-card h-100">
            <h5 class="fw-bold mb-4">System Status</h5>
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="small">Database</span>
                <span class="badge <?php echo $conn ? 'bg-success' : 'bg-danger'; ?>">Connected</span>
            </div>
            <div class="d-flex align-items-center justify-content-between">
                <span class="small">Storage</span>
                <span class="small fw-bold">78% Full</span>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
