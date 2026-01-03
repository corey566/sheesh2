<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/Inquiry.php';

requireLogin();

if ($_SESSION['role'] !== 'admin') {
    redirect('/index.php');
}

$page_title = 'Admin Dashboard - SkillPro Institute';

$db = new Database();
$conn = $db->getConnection();
$inquiry = new Inquiry($conn);

$all_inquiries = $inquiry->getAllInquiries();
$new_inquiries = array_filter($all_inquiries, fn($i) => $i['status'] === 'new');
$resolved_inquiries = array_filter($all_inquiries, fn($i) => $i['status'] === 'resolved');

$action = isset($_GET['action']) ? sanitizeInput($_GET['action']) : '';
$inquiry_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'respond') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Security token validation failed';
    } else {
        $response = sanitizeInput($_POST['response'] ?? '');
        if (empty($response)) {
            $error = 'Response cannot be empty';
        } else {
            $result = $inquiry->respondToInquiry($inquiry_id, $response);
            if ($result['success']) {
                redirect('/admin-dashboard.php');
            } else {
                $error = 'Failed to send response';
            }
        }
    }
}

$current_inquiry = null;
if ($action === 'respond' && $inquiry_id > 0) {
    $current_inquiry = $inquiry->getInquiryById($inquiry_id);
}

include __DIR__ . '/../views/header.php';
?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>Admin Dashboard</h2>
            <p class="text-muted">Manage courses, users, and inquiries</p>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="card-title">Total Inquiries</h5>
                    <h2 class="text-primary"><?php echo count($all_inquiries); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="card-title">New Inquiries</h5>
                    <h2 class="text-warning"><?php echo count($new_inquiries); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="card-title">Resolved</h5>
                    <h2 class="text-success"><?php echo count($resolved_inquiries); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="card-title">Resolution Rate</h5>
                    <h2 class="text-info">
                        <?php echo count($all_inquiries) > 0 ? round(count($resolved_inquiries) / count($all_inquiries) * 100) : 0; ?>%
                    </h2>
                </div>
            </div>
        </div>
    </div>

    <?php if ($action === 'respond' && $current_inquiry): ?>
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Respond to Inquiry</h5>
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($error); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="mb-4">
                    <h6 class="text-muted">From:</h6>
                    <p><strong><?php echo htmlspecialchars($current_inquiry['name']); ?></strong> (<?php echo htmlspecialchars($current_inquiry['email']); ?>)</p>

                    <h6 class="text-muted mt-3">Inquiry Type:</h6>
                    <p><?php echo ucfirst(str_replace('_', ' ', $current_inquiry['inquiry_type'])); ?></p>

                    <h6 class="text-muted mt-3">Message:</h6>
                    <p><?php echo nl2br(htmlspecialchars($current_inquiry['message'])); ?></p>
                </div>

                <hr>

                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <input type="hidden" name="inquiry_id" value="<?php echo $inquiry_id; ?>">

                    <div class="mb-3">
                        <label for="response" class="form-label">Your Response</label>
                        <textarea class="form-control" id="response" name="response" rows="6" required></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Send Response</button>
                        <a href="/admin-dashboard.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    <?php else: ?>
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Recent Inquiries</h5>
            </div>
            <div class="card-body p-0">
                <?php if (empty($all_inquiries)): ?>
                    <div class="alert alert-info m-3">
                        No inquiries yet.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Type</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($all_inquiries, 0, 10) as $inq): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($inq['name']); ?></td>
                                        <td><?php echo htmlspecialchars($inq['email']); ?></td>
                                        <td>
                                            <span class="badge bg-light text-dark">
                                                <?php echo ucfirst(str_replace('_', ' ', $inq['inquiry_type'])); ?>
                                            </span>
                                        </td>
                                        <td><?php echo formatDate($inq['created_at']); ?></td>
                                        <td>
                                            <?php if ($inq['status'] === 'new'): ?>
                                                <span class="badge bg-danger">New</span>
                                            <?php elseif ($inq['status'] === 'in_progress'): ?>
                                                <span class="badge bg-warning">In Progress</span>
                                            <?php elseif ($inq['status'] === 'resolved'): ?>
                                                <span class="badge bg-success">Resolved</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Closed</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="?action=respond&id=<?php echo $inq['inquiry_id']; ?>" class="btn btn-sm btn-outline-primary">
                                                <?php echo $inq['status'] === 'resolved' ? 'View' : 'Respond'; ?>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
