<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';

requireLogin();
if ($_SESSION['role'] !== 'instructor') { header('Location: index.php'); exit; }

$db = new Database();
$conn = $db->getConnection();
$page_title = 'Assignments & Grading';

include __DIR__ . '/../views/dashboard-header.php';
?>

<div class="mb-5">
    <h2 class="fw-bold">Assignments</h2>
    <p class="text-muted">Manage course assignments and student submissions.</p>
</div>

<div class="row g-4">
    <div class="col-md-5">
        <div class="bento-card">
            <h5 class="fw-bold mb-4">Create Assignment</h5>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Select Course</label>
                    <select name="course_id" class="form-select" required>
                        <?php 
                        $res = $conn->query("SELECT course_id, title FROM courses WHERE instructor_id = (SELECT instructor_id FROM instructors WHERE user_id = {$_SESSION['user_id']})");
                        while($c = $res->fetch_assoc()): ?>
                            <option value="<?php echo $c['course_id']; ?>"><?php echo htmlspecialchars($c['title']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Assignment Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Due Date</label>
                    <input type="date" name="due_date" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Instructions</label>
                    <textarea name="description" class="form-control" rows="4"></textarea>
                </div>
                <button type="submit" class="btn btn-dark w-100">Create Assignment</button>
            </form>
        </div>
    </div>
    <div class="col-md-7">
        <div class="bento-card">
            <h5 class="fw-bold mb-4">Recent Submissions</h5>
            <div class="table-responsive">
                <table class="table table-sm small align-middle">
                    <thead>
                        <tr class="text-muted">
                            <th>Student</th>
                            <th>Assignment</th>
                            <th>Submitted</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">No submissions to review.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
