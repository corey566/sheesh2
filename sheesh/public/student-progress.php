<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/Enrollment.php';

requireLogin();
if ($_SESSION['role'] !== 'student') { header('Location: index.php'); exit; }

$page_title = 'My Progress';
$db = new Database();
$conn = $db->getConnection();
$enrollment = new Enrollment($conn);
$enrollments = $enrollment->getStudentEnrollments($_SESSION['user_id']);

include __DIR__ . '/../views/dashboard-header.php';
?>

<div class="mb-5">
    <h2 class="fw-bold">Learning Journey</h2>
    <p class="text-muted small">Overview of your academic achievements and current status.</p>
</div>

<div class="row g-4">
    <?php if (empty($enrollments)): ?>
        <div class="col-12 text-center py-5">
            <p class="text-muted">You are not enrolled in any courses yet.</p>
            <a href="courses.php" class="btn btn-dark">Start Learning</a>
        </div>
    <?php else: foreach ($enrollments as $e): ?>
        <div class="col-md-6">
            <div class="bento-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0"><?php echo htmlspecialchars($e['title']); ?></h4>
                    <span class="badge bg-light text-dark px-3 py-2"><?php echo ucfirst($e['status']); ?></span>
                </div>
                <div class="mb-4">
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">Completion</span>
                        <span class="fw-bold"><?php echo $e['progress']; ?>%</span>
                    </div>
                    <div class="progress" style="height: 10px; background: #f0f0f0; border-radius: 100px;">
                        <div class="progress-bar bg-dark" style="width: <?php echo $e['progress']; ?>%; border-radius: 100px;"></div>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="small text-muted">Joined <?php echo date('M Y', strtotime($e['enrollment_date'])); ?></span>
                    <a href="course-detail.php?id=<?php echo $e['course_id']; ?>" class="btn btn-sm btn-dark px-4">Study</a>
                </div>
            </div>
        </div>
    <?php endforeach; endif; ?>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
