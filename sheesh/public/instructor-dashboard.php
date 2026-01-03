<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';

requireLogin();

if ($_SESSION['role'] !== 'instructor') {
    redirect('/index.php');
}

$page_title = 'Instructor Dashboard - SkillPro Institute';

$db = new Database();
$conn = $db->getConnection();

$instructor_query = "SELECT i.*, u.username, u.email FROM instructors i
                    JOIN users u ON i.user_id = u.user_id
                    WHERE u.user_id = ?";
$stmt = $conn->prepare($instructor_query);
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$instructor = $stmt->get_result()->fetch_assoc();

$courses_query = "SELECT c.*, cat.name as category_name,
                        COUNT(DISTINCT e.enrollment_id) as total_students
                 FROM courses c
                 LEFT JOIN categories cat ON c.category_id = cat.category_id
                 LEFT JOIN enrollments e ON c.course_id = e.course_id
                 WHERE c.instructor_id = ?
                 GROUP BY c.course_id
                 ORDER BY c.created_at DESC";
$courses_stmt = $conn->prepare($courses_query);
$courses_stmt->bind_param('i', $instructor['instructor_id']);
$courses_stmt->execute();
$courses = $courses_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/../views/header.php';
?>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-lg-8">
            <h2>Instructor Dashboard</h2>
            <p class="text-muted">Manage your courses and students</p>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="card-title">Total Courses</h5>
                    <h2 class="text-primary"><?php echo count($courses); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="card-title">Total Students</h5>
                    <h2 class="text-success">
                        <?php echo array_sum(array_column($courses, 'total_students')); ?>
                    </h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="card-title">Published Courses</h5>
                    <h2 class="text-info">
                        <?php echo count(array_filter($courses, fn($c) => $c['status'] === 'published')); ?>
                    </h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="card-title">Hourly Rate</h5>
                    <h2 class="text-warning"><?php echo formatPrice($instructor['hourly_rate'] ?? 0); ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Your Courses</h5>
        </div>
        <div class="card-body p-0">
            <?php if (empty($courses)): ?>
                <div class="alert alert-info m-3">
                    You haven't created any courses yet.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Course Title</th>
                                <th>Category</th>
                                <th>Students</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($courses as $course): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($course['title']); ?></td>
                                    <td>
                                        <span class="badge bg-light text-dark">
                                            <?php echo htmlspecialchars($course['category_name']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $course['total_students']; ?></td>
                                    <td>
                                        <?php if ($course['status'] === 'published'): ?>
                                            <span class="badge bg-success">Published</span>
                                        <?php elseif ($course['status'] === 'draft'): ?>
                                            <span class="badge bg-warning">Draft</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Archived</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo formatDate($course['created_at']); ?></td>
                                    <td>
                                        <a href="/course-detail.php?id=<?php echo $course['course_id']; ?>" class="btn btn-sm btn-outline-primary">
                                            View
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

    <div class="card shadow-sm mt-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Instructor Information</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['email']); ?></p>
                    <p><strong>Credentials:</strong> <?php echo htmlspecialchars($instructor['credentials'] ?? 'Not provided'); ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Expertise:</strong> <?php echo htmlspecialchars($instructor['expertise'] ?? 'Not provided'); ?></p>
                    <p><strong>Hourly Rate:</strong> <?php echo formatPrice($instructor['hourly_rate'] ?? 0); ?></p>
                    <p><strong>Verified:</strong> <?php echo $instructor['verified'] ? 'Yes' : 'No'; ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
