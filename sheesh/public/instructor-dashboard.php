<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';

requireLogin();
if ($_SESSION['role'] !== 'instructor') { header('Location: index.php'); exit; }

$page_title = 'Instructor Portal';
$db = new Database();
$conn = $db->getConnection();

$courseCount = $conn->query("SELECT COUNT(*) FROM courses WHERE instructor_id = (SELECT instructor_id FROM instructors WHERE user_id = {$_SESSION['user_id']})")->fetch_row()[0];
$studentCount = $conn->query("SELECT COUNT(*) FROM enrollments WHERE course_id IN (SELECT course_id FROM courses WHERE instructor_id = (SELECT instructor_id FROM instructors WHERE user_id = {$_SESSION['user_id']}))")->fetch_row()[0];

include __DIR__ . '/../views/dashboard-header.php';
?>

<div class="bento-grid">
    <div class="bento-card dark wide">
        <div>
            <h1 class="display-5 fw-bold mb-3">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
            <p class="opacity-75">You are currently managing <?php echo $courseCount; ?> courses and tracking <?php echo $studentCount; ?> students.</p>
        </div>
        <div class="d-flex gap-3">
            <a href="instructor-courses.php?action=add" class="btn btn-light px-4">New Course</a>
        </div>
    </div>

    <div class="bento-card">
        <h6 class="text-muted small text-uppercase fw-bold mb-1">My Courses</h6>
        <h2 class="fw-bold mb-0"><?php echo $courseCount; ?></h2>
    </div>

    <div class="bento-card">
        <h6 class="text-muted small text-uppercase fw-bold mb-1">Enrolled Students</h6>
        <h2 class="fw-bold mb-0"><?php echo $studentCount; ?></h2>
    </div>

    <div class="bento-card large">
        <h5 class="fw-bold mb-4">Course Overview</h5>
        <div class="table-responsive">
            <table class="table table-sm small">
                <thead>
                    <tr class="text-muted">
                        <th>Title</th>
                        <th>Status</th>
                        <th class="text-end">Students</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $res = $conn->query("SELECT c.title, c.status, (SELECT COUNT(*) FROM enrollments WHERE course_id = c.course_id) as s_count FROM courses c WHERE c.instructor_id = (SELECT instructor_id FROM instructors WHERE user_id = {$_SESSION['user_id']}) LIMIT 5");
                    while($row = $res->fetch_assoc()): ?>
                    <tr>
                        <td class="fw-bold"><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><span class="badge <?php echo $row['status'] == 'published' ? 'bg-success text-white' : 'bg-warning'; ?> py-1 px-2"><?php echo $row['status']; ?></span></td>
                        <td class="text-end"><?php echo $row['s_count']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <a href="instructor-courses.php" class="btn btn-dark w-100 mt-auto">Manage Curriculum</a>
    </div>

    <div class="bento-card tall">
        <h5 class="fw-bold mb-4">Recent Activity</h5>
        <div class="list-group list-group-flush">
            <div class="list-group-item px-0 py-3 bg-transparent border-0 small">
                <div class="fw-bold">Course Updated</div>
                <div class="text-muted">UI Design Fundamentals</div>
            </div>
            <div class="list-group-item px-0 py-3 bg-transparent border-0 small">
                <div class="fw-bold">New Student</div>
                <div class="text-muted">Jane Cooper joined</div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
