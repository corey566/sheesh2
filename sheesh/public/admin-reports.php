<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';

requireLogin();

if ($_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

$page_title = 'System Reports';
$db = new Database();
$conn = $db->getConnection();

include __DIR__ . '/../views/dashboard-header.php';
?>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="bento-card">
            <h5 class="fw-bold mb-4">Enrollment Trends</h5>
            <div style="height: 200px; background: #f9f9f9; border-radius: 12px; display: flex; align-items: center; justify-content: center;" class="text-muted small">
                Chart Placeholder
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="bento-card">
            <h5 class="fw-bold mb-4">Revenue Breakdown</h5>
            <div style="height: 200px; background: #f9f9f9; border-radius: 12px; display: flex; align-items: center; justify-content: center;" class="text-muted small">
                Revenue metrics will appear here.
            </div>
        </div>
    </div>
</div>

<div class="bento-card">
    <h5 class="fw-bold mb-4">Recent Activity Logs</h5>
    <div class="table-responsive">
        <table class="table table-sm small mb-0">
            <thead class="text-muted">
                <tr>
                    <th>Action</th>
                    <th>User</th>
                    <th>Timestamp</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Course created</td>
                    <td>Admin</td>
                    <td>Just now</td>
                </tr>
                <tr>
                    <td>New enrollment</td>
                    <td>Jane Doe</td>
                    <td>2 hours ago</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
