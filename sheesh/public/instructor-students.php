<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';

requireLogin();
if ($_SESSION['role'] !== 'instructor') { header('Location: index.php'); exit; }

$page_title = 'Student Management';
$db = new Database();
$conn = $db->getConnection();

include __DIR__ . '/../views/dashboard-header.php';
?>

<div class="mb-5">
    <h2 class="fw-bold">My Students</h2>
    <p class="text-muted small">Track the performance and engagement of your enrolled students.</p>
</div>

<div class="bento-card p-0">
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Student</th>
                    <th>Course</th>
                    <th>Enrolled</th>
                    <th>Progress</th>
                    <th class="text-end pe-4">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $q = $conn->prepare("
                    SELECT u.username, u.email, c.title as course_title, e.enrollment_date, e.progress, e.status
                    FROM enrollments e
                    JOIN users u ON e.user_id = u.user_id
                    JOIN courses c ON e.course_id = c.course_id
                    WHERE c.instructor_id = (SELECT instructor_id FROM instructors WHERE user_id = ?)
                    ORDER BY e.enrollment_date DESC
                ");
                $q->bind_param('i', $_SESSION['user_id']);
                $q->execute();
                $students = $q->get_result()->fetch_all(MYSQLI_ASSOC);

                if (empty($students)): ?>
                    <tr><td colspan="5" class="text-center py-5 text-muted">No students enrolled in your courses yet.</td></tr>
                <?php else: foreach ($students as $s): ?>
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold"><?php echo htmlspecialchars($s['username']); ?></div>
                            <div class="small text-muted"><?php echo htmlspecialchars($s['email']); ?></div>
                        </td>
                        <td><?php echo htmlspecialchars($s['course_title']); ?></td>
                        <td class="small text-muted"><?php echo date('M d, Y', strtotime($s['enrollment_date'])); ?></td>
                        <td>
                            <div class="progress" style="height: 6px; width: 100px; background: #eee;">
                                <div class="progress-bar bg-dark" style="width: <?php echo $s['progress']; ?>%"></div>
                            </div>
                            <span class="small text-muted"><?php echo $s['progress']; ?>%</span>
                        </td>
                        <td class="text-end pe-4">
                            <span class="badge <?php echo $s['status'] == 'active' ? 'bg-success' : 'bg-warning text-dark'; ?> px-3 py-2">
                                <?php echo ucfirst($s['status']); ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
