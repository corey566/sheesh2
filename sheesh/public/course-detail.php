<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/Course.php';
require_once __DIR__ . '/../classes/Enrollment.php';

$course_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($course_id === 0) {
    header('Location: courses.php');
    exit;
}

$db = new Database();
$conn = $db->getConnection();
$course_obj = new Course($conn);
$enrollment_obj = new Enrollment($conn);

$course = $course_obj->getCourseById($course_id);

if (!$course) {
    header('Location: courses.php');
    exit;
}

$page_title = htmlspecialchars($course['title']) . ' - SKILLPRO';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && function_exists('isLoggedIn') && isLoggedIn()) {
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
    <div class="row g-5">
        <div class="col-lg-8">
            <div class="mb-4">
                <span class="badge mb-3"><?php echo htmlspecialchars($course['category_name']); ?></span>
                <h1 class="display-5 fw-bold mb-4"><?php echo htmlspecialchars($course['title']); ?></h1>
                <p class="lead text-muted"><?php echo nl2br(htmlspecialchars($course['description'])); ?></p>
            </div>

            <div class="row g-4 mt-4">
                <div class="col-md-4">
                    <div class="p-4 bg-light rounded-3 h-100">
                        <small class="text-muted d-block mb-1">Duration</small>
                        <span class="fw-bold"><?php echo getDurationLabel($course['duration_hours']); ?></span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 bg-light rounded-3 h-100">
                        <small class="text-muted d-block mb-1">Location</small>
                        <span class="fw-bold"><?php echo ucfirst(str_replace('-', ' ', $course['location_type'])); ?></span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 bg-light rounded-3 h-100">
                        <small class="text-muted d-block mb-1">Capacity</small>
                        <span class="fw-bold"><?php echo $course['capacity']; ?> Students</span>
                    </div>
                </div>
            </div>

            <?php if (!empty($course['prerequisites'])): ?>
                <div class="mt-5">
                    <h4 class="fw-bold mb-3">Prerequisites</h4>
                    <p class="text-muted"><?php echo nl2br(htmlspecialchars($course['prerequisites'])); ?></p>
                </div>
            <?php endif; ?>

            <?php if (!empty($course['instructor_name'])): ?>
                <div class="mt-5 pt-5 border-top">
                    <h4 class="fw-bold mb-4">Your Instructor</h4>
                    <div class="d-flex align-items-center gap-4">
                        <div style="width: 80px; height: 80px; background: #f0f0f0; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user text-muted fa-2x"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($course['instructor_name']); ?></h5>
                            <p class="text-muted small mb-0"><?php echo htmlspecialchars($course['expertise'] ?? 'Expert Instructor'); ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-lg-4">
            <div class="card sticky-top shadow-sm" style="top: 100px;">
                <h3 class="fw-bold mb-4"><?php echo formatPrice($course['fee']); ?></h3>
                
                <?php if (isset($success)): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <?php if (function_exists('isLoggedIn') && isLoggedIn()): ?>
                    <?php if ($_SESSION['role'] === 'student'): ?>
                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            <button type="submit" class="btn btn-dark btn-lg w-100">Enroll Now</button>
                        </form>
                    <?php else: ?>
                        <div class="alert alert-info small mb-0">Only students can enroll.</div>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="login.php" class="btn btn-dark btn-lg w-100 mb-3">Login to Enroll</a>
                    <p class="text-center small text-muted mb-0">New here? <a href="register.php" class="text-dark fw-bold">Create account</a></p>
                <?php endif; ?>

                <hr class="my-4">
                <ul class="list-unstyled small mb-0">
                    <li class="mb-2"><i class="fas fa-check me-2"></i> Lifetime access</li>
                    <li class="mb-2"><i class="fas fa-check me-2"></i> Certificate of completion</li>
                    <li><i class="fas fa-check me-2"></i> 24/7 Support</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
