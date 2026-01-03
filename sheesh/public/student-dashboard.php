<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/Enrollment.php';

requireLogin();

if ($_SESSION['role'] !== 'student') {
    header('Location: index.php');
    exit;
}

$page_title = 'Learning Center';
$db = new Database();
$conn = $db->getConnection();
$enrollment = new Enrollment($conn);
$enrollments = $enrollment->getStudentEnrollments($_SESSION['user_id']);

include __DIR__ . '/../views/dashboard-header.php';
?>

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="bento-card">
            <small class="text-muted d-block mb-1">Active Courses</small>
            <h2 class="fw-bold mb-0"><?php echo count(array_filter($enrollments, fn($e) => $e['status'] === 'active')); ?></h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="bento-card">
            <small class="text-muted d-block mb-1">Completed</small>
            <h2 class="fw-bold mb-0"><?php echo count(array_filter($enrollments, fn($e) => $e['status'] === 'completed')); ?></h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="bento-card">
            <small class="text-muted d-block mb-1">Average Progress</small>
            <h2 class="fw-bold mb-0"><?php 
                $count = count($enrollments);
                echo $count > 0 ? round(array_sum(array_column($enrollments, 'progress')) / $count) : 0; 
            ?>%</h2>
        </div>
    </div>
</div>

<h3 class="fw-bold mb-4">Continue Learning</h3>
<div class="row g-4">
    <?php if (empty($enrollments)): ?>
        <div class="col-12">
            <div class="bento-card text-center py-5">
                <p class="text-muted">You are not enrolled in any courses yet.</p>
                <a href="courses.php" class="btn btn-dark">Browse Courses</a>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($enrollments as $e): ?>
            <div class="col-md-6">
                <div class="bento-card">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-light text-dark"><?php echo htmlspecialchars($e['category_name']); ?></span>
                        <span class="small text-muted"><?php echo $e['progress']; ?>% Done</span>
                    </div>
                    <h4 class="fw-bold mb-3"><?php echo htmlspecialchars($e['title']); ?></h4>
                    <div class="progress mb-4" style="height: 6px; background: #eee;">
                        <div class="progress-bar bg-dark" style="width: <?php echo $e['progress']; ?>%"></div>
                    </div>
                    <a href="course-detail.php?id=<?php echo $e['course_id']; ?>" class="btn btn-dark w-100">Continue</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
