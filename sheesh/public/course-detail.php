<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/Course.php';
require_once __DIR__ . '/../classes/Enrollment.php';

$course_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($course_id === 0) {
    redirect('/courses.php');
}

$db = new Database();
$conn = $db->getConnection();
$course_obj = new Course($conn);
$enrollment_obj = new Enrollment($conn);

$course = $course_obj->getCourseById($course_id);

if (!$course) {
    redirect('/courses.php');
}

$page_title = htmlspecialchars($course['title']) . ' - SkillPro Institute';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn()) {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Security token validation failed';
    } else if ($_SESSION['role'] !== 'student') {
        $error = 'Only students can enroll in courses';
    } else {
        $result = $enrollment_obj->enrollStudent($_SESSION['user_id'], $course_id);
        if ($result['success']) {
            $success = 'Enrolled successfully! You can now access the course.';
        } else {
            $error = $result['message'];
        }
    }
}

include __DIR__ . '/../views/header.php';
?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <h1 class="mb-4"><?php echo htmlspecialchars($course['title']); ?></h1>

            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p><strong>Category:</strong> <?php echo htmlspecialchars($course['category_name']); ?></p>
                            <p><strong>Duration:</strong> <?php echo getDurationLabel($course['duration_hours']); ?></p>
                            <p><strong>Location Type:</strong> <?php echo ucfirst(str_replace('-', ' ', $course['location_type'])); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Capacity:</strong> <?php echo $course['capacity']; ?> students</p>
                            <p><strong>Fee:</strong> <span class="text-success h5"><?php echo formatPrice($course['fee']); ?></span></p>
                            <p><strong>Status:</strong> <span class="badge bg-success">Published</span></p>
                        </div>
                    </div>

                    <hr>

                    <h5 class="mt-4">Course Description</h5>
                    <p><?php echo nl2br(htmlspecialchars($course['description'])); ?></p>

                    <?php if (!empty($course['prerequisites'])): ?>
                        <h5 class="mt-4">Prerequisites</h5>
                        <p><?php echo nl2br(htmlspecialchars($course['prerequisites'])); ?></p>
                    <?php endif; ?>

                    <?php if (!empty($course['location'])): ?>
                        <h5 class="mt-4">Location</h5>
                        <p><?php echo htmlspecialchars($course['location']); ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (!empty($course['instructor_name'])): ?>
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Instructor</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 text-center">
                                <div class="avatar bg-light rounded-circle p-4 d-inline-block">
                                    <i class="fas fa-user fa-3x text-primary"></i>
                                </div>
                            </div>
                            <div class="col-md-9">
                                <h5><?php echo htmlspecialchars($course['instructor_name']); ?></h5>
                                <?php if (!empty($course['credentials'])): ?>
                                    <p><strong>Credentials:</strong> <?php echo htmlspecialchars($course['credentials']); ?></p>
                                <?php endif; ?>
                                <?php if (!empty($course['expertise'])): ?>
                                    <p><strong>Expertise:</strong> <?php echo htmlspecialchars($course['expertise']); ?></p>
                                <?php endif; ?>
                                <?php if (!empty($course['bio'])): ?>
                                    <p><?php echo htmlspecialchars($course['bio']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm sticky-top" style="top: 100px;">
                <div class="card-body">
                    <h3 class="text-success mb-4"><?php echo formatPrice($course['fee']); ?></h3>

                    <?php if (isset($success)): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($success); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (isLoggedIn() && $_SESSION['role'] === 'student'): ?>
                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            <button type="submit" class="btn btn-primary btn-lg w-100">Enroll Now</button>
                        </form>
                    <?php elseif (isLoggedIn()): ?>
                        <div class="alert alert-info">
                            Only students can enroll in courses.
                        </div>
                    <?php else: ?>
                        <a href="/login.php" class="btn btn-primary btn-lg w-100 mb-2">Login to Enroll</a>
                        <p class="text-center text-muted">
                            Don't have an account? <a href="/register.php">Register here</a>
                        </p>
                    <?php endif; ?>

                    <hr class="my-4">

                    <h6>What You'll Learn</h6>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success"></i> Expert instruction</li>
                        <li><i class="fas fa-check text-success"></i> Hands-on projects</li>
                        <li><i class="fas fa-check text-success"></i> Certificate of completion</li>
                        <li><i class="fas fa-check text-success"></i> Career support</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
