<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/Enrollment.php';

requireLogin();

if ($_SESSION['role'] !== 'student') {
    redirect('/index.php');
}

$page_title = 'Student Dashboard - SkillPro Institute';

$db = new Database();
$conn = $db->getConnection();
$enrollment = new Enrollment($conn);

$enrollments = $enrollment->getStudentEnrollments($_SESSION['user_id']);

include __DIR__ . '/../views/header.php';
?>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-lg-8">
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
            <p class="text-muted">Your student dashboard</p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="/courses.php" class="btn btn-primary">Browse More Courses</a>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="card-title">Total Enrollments</h5>
                    <h2 class="text-primary"><?php echo count($enrollments); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="card-title">Active Courses</h5>
                    <h2 class="text-success"><?php echo count(array_filter($enrollments, fn($e) => $e['status'] === 'active')); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="card-title">Completed</h5>
                    <h2 class="text-info"><?php echo count(array_filter($enrollments, fn($e) => $e['status'] === 'completed')); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="card-title">Certificates</h5>
                    <h2 class="text-warning"><?php echo count(array_filter($enrollments, fn($e) => $e['certificate_issued'])); ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Your Courses</h5>
        </div>
        <div class="card-body">
            <?php if (empty($enrollments)): ?>
                <div class="alert alert-info">
                    You haven't enrolled in any courses yet. <a href="/courses.php">Browse courses</a> to get started!
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Course</th>
                                <th>Category</th>
                                <th>Enrollment Date</th>
                                <th>Progress</th>
                                <th>Payment Status</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($enrollments as $course): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($course['title']); ?></strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark"><?php echo htmlspecialchars($course['category_name']); ?></span>
                                    </td>
                                    <td>
                                        <?php echo formatDate($course['enrollment_date']); ?>
                                    </td>
                                    <td>
                                        <div class="progress" style="min-width: 100px;">
                                            <div class="progress-bar" role="progressbar" style="width: <?php echo $course['progress']; ?>%">
                                                <?php echo $course['progress']; ?>%
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($course['payment_status'] === 'completed'): ?>
                                            <span class="badge bg-success">Paid</span>
                                        <?php elseif ($course['payment_status'] === 'pending'): ?>
                                            <span class="badge bg-warning">Pending</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger"><?php echo ucfirst($course['payment_status']); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($course['status'] === 'active'): ?>
                                            <span class="badge bg-info">Active</span>
                                        <?php elseif ($course['status'] === 'completed'): ?>
                                            <span class="badge bg-success">Completed</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary"><?php echo ucfirst($course['status']); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#courseModal<?php echo $course['enrollment_id']; ?>">
                                            View Details
                                        </a>
                                    </td>
                                </tr>

                                <div class="modal fade" id="courseModal<?php echo $course['enrollment_id']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title"><?php echo htmlspecialchars($course['title']); ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Enrollment Date:</strong> <?php echo formatDate($course['enrollment_date']); ?></p>
                                                <p><strong>Course Fee:</strong> <?php echo formatPrice($course['fee']); ?></p>
                                                <p><strong>Progress:</strong> <?php echo $course['progress']; ?>%</p>
                                                <p><strong>Payment Status:</strong> <?php echo ucfirst($course['payment_status']); ?></p>
                                                <?php if (!empty($course['completion_date'])): ?>
                                                    <p><strong>Completion Date:</strong> <?php echo formatDate($course['completion_date']); ?></p>
                                                <?php endif; ?>
                                                <?php if ($course['certificate_issued']): ?>
                                                    <p><span class="badge bg-success">Certificate Issued</span></p>
                                                <?php endif; ?>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
