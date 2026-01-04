<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';

requireLogin();
if ($_SESSION['role'] !== 'student') { header('Location: index.php'); exit; }

$db = new Database();
$conn = $db->getConnection();
$page_title = 'Learning Dashboard';

include __DIR__ . '/../views/dashboard-header.php';

// Stats calculation
$enrolledCount = $conn->query("SELECT COUNT(*) FROM enrollments WHERE user_id = {$_SESSION['user_id']}")->fetch_row()[0];
$completedCount = $conn->query("SELECT COUNT(*) FROM enrollments WHERE user_id = {$_SESSION['user_id']} AND progress = 100")->fetch_row()[0];
?>

<div class="row g-4 mb-5">
    <div class="col-md-8">
        <div class="bento-card bg-dark text-white p-5 d-flex align-items-center">
            <div>
                <h1 class="display-5 fw-bold mb-3">Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
                <p class="lead opacity-75 mb-4">You have <?php echo $enrolledCount; ?> active courses. Continue your learning journey today.</p>
                <div class="d-flex gap-3">
                    <a href="#enrolled-courses" class="btn btn-light px-4 py-2 fw-bold">Resume Learning</a>
                    <a href="courses.php" class="btn btn-outline-light px-4 py-2 fw-bold">Browse Catalog</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="row g-4">
            <div class="col-12">
                <div class="bento-card">
                    <h6 class="text-muted small text-uppercase fw-bold mb-1">Courses Enrolled</h6>
                    <h2 class="fw-bold mb-0"><?php echo $enrolledCount; ?></h2>
                </div>
            </div>
            <div class="col-12">
                <div class="bento-card">
                    <h6 class="text-muted small text-uppercase fw-bold mb-1">Completed</h6>
                    <h2 class="fw-bold mb-0"><?php echo $completedCount; ?></h2>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4" id="enrolled-courses">
    <div class="col-md-7">
        <h4 class="fw-bold mb-4">Continue Learning</h4>
        <?php 
        $res = $conn->query("SELECT c.*, e.progress, e.status as e_status FROM enrollments e JOIN courses c ON e.course_id = c.course_id WHERE e.user_id = {$_SESSION['user_id']} LIMIT 3");
        if ($res->num_rows === 0): ?>
            <div class="bento-card text-center py-5">
                <i class="fas fa-graduation-cap fa-3x text-muted mb-3 opacity-25"></i>
                <p class="text-muted mb-4">You haven't enrolled in any courses yet.</p>
                <a href="courses.php" class="btn btn-dark px-4">Find your first course</a>
            </div>
        <?php else: while($c = $res->fetch_assoc()): ?>
            <div class="bento-card mb-4 hover-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><?php echo htmlspecialchars($c['title']); ?></h5>
                    <span class="badge <?php echo $c['e_status'] == 'active' ? 'bg-success text-white' : 'bg-warning'; ?>"><?php echo $c['e_status']; ?></span>
                </div>
                <div class="progress mb-3" style="height: 8px; background: #eee; border-radius: 100px;">
                    <div class="progress-bar bg-dark" style="width: <?php echo $c['progress']; ?>%; border-radius: 100px;"></div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="small text-muted fw-bold"><?php echo $c['progress']; ?>% Complete</span>
                    <a href="student-course-view.php?course_id=<?php echo $c['course_id']; ?>" class="btn btn-sm btn-dark px-4">Continue</a>
                </div>
            </div>
        <?php endwhile; endif; ?>
        <a href="student-progress.php" class="text-dark small fw-bold">View all my courses <i class="fas fa-arrow-right ms-1"></i></a>
    </div>
    <div class="col-md-5">
        <h4 class="fw-bold mb-4">Course Deadlines</h4>
        <div class="bento-card">
            <div class="list-group list-group-flush">
                <div class="list-group-item px-0 py-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="fw-bold small">Final UI Project</div>
                            <div class="text-muted small">Modern Web Design</div>
                        </div>
                        <span class="badge bg-light text-muted">Jan 18</span>
                    </div>
                </div>
                <div class="list-group-item px-0 py-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="fw-bold small">Case Study Submission</div>
                            <div class="text-muted small">UX Research Methods</div>
                        </div>
                        <span class="badge bg-light text-muted">Jan 22</span>
                    </div>
                </div>
                <div class="list-group-item px-0 py-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="fw-bold small">Mid-term Assessment</div>
                            <div class="text-muted small">Typography & Layout</div>
                        </div>
                        <span class="badge bg-light text-muted">Jan 25</span>
                    </div>
                </div>
            </div>
            <p class="text-muted small mt-3 mb-0 text-center">Stay on track with your goals!</p>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
