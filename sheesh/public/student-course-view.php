<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';

requireLogin();
if ($_SESSION['role'] !== 'student') { header('Location: index.php'); exit; }

$db = new Database();
$conn = $db->getConnection();
$course_id = (int)($_GET['course_id'] ?? 0);

// Verify enrollment
$stmt = $conn->prepare("SELECT c.*, e.progress FROM enrollments e JOIN courses c ON e.course_id = c.course_id WHERE e.course_id = ? AND e.user_id = ?");
$stmt->bind_param('ii', $course_id, $_SESSION['user_id']);
$stmt->execute();
$course = $stmt->get_result()->fetch_assoc();

if (!$course) { header('Location: student-dashboard.php'); exit; }

$page_title = $course['title'];

include __DIR__ . '/../views/dashboard-header.php';
?>

<style>
    .learning-sidebar {
        height: calc(100vh - 120px);
        overflow-y: auto;
        border-right: 1px solid #eee;
        padding-right: 2rem;
    }
    .lesson-item {
        padding: 1.2rem;
        border-radius: 16px;
        margin-bottom: 0.8rem;
        cursor: pointer;
        transition: all 0.2s;
        border: 1px solid transparent;
        display: flex;
        align-items: center;
        gap: 1rem;
        text-decoration: none;
        color: inherit;
    }
    .lesson-item:hover {
        background: #f8f8f8;
    }
    .lesson-item.active {
        background: #000;
        color: #fff;
    }
    .lesson-item i { opacity: 0.5; }
    .lesson-item.active i { opacity: 1; }
    .content-area {
        padding-left: 3rem;
    }
    .video-placeholder {
        width: 100%;
        aspect-ratio: 16/9;
        background: #000;
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 2rem;
    }
</style>

<div class="row g-0">
    <!-- Lesson List Sidebar -->
    <div class="col-md-4 col-lg-3 learning-sidebar">
        <h5 class="fw-bold mb-4">Course Content</h5>
        <div class="list-group list-group-flush">
            <?php 
            $res = $conn->query("SELECT * FROM lessons WHERE course_id = $course_id ORDER BY order_num ASC");
            $first_lesson = null;
            $current_lesson_id = (int)($_GET['lesson_id'] ?? 0);
            
            while($l = $res->fetch_assoc()): 
                if (!$first_lesson) $first_lesson = $l;
                $is_active = ($current_lesson_id == $l['lesson_id'] || (!$current_lesson_id && $l === $first_lesson));
                if ($is_active) $active_lesson = $l;
            ?>
                <a href="?course_id=<?php echo $course_id; ?>&lesson_id=<?php echo $l['lesson_id']; ?>" 
                   class="lesson-item <?php echo $is_active ? 'active' : ''; ?>">
                    <i class="fas <?php echo $is_active ? 'fa-play-circle' : 'fa-lock-open'; ?>"></i>
                    <div>
                        <div class="small fw-bold">Lesson <?php echo $l['order_num']; ?></div>
                        <div class="small opacity-75"><?php echo htmlspecialchars($l['title']); ?></div>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="col-md-8 col-lg-9 content-area">
        <?php if (isset($active_lesson)): ?>
            <div class="video-placeholder">
                <i class="fas fa-play fa-3x text-white opacity-50"></i>
            </div>
            <h2 class="fw-bold mb-3"><?php echo htmlspecialchars($active_lesson['title']); ?></h2>
            <div class="bento-card mb-5">
                <p class="lead text-muted"><?php echo nl2br(htmlspecialchars($active_lesson['content'])); ?></p>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-5">
                <button class="btn btn-outline-dark px-4"><i class="fas fa-chevron-left me-2"></i> Previous</button>
                <button class="btn btn-dark px-5">Mark as Complete <i class="fas fa-check ms-2"></i></button>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-book-open fa-4x text-muted mb-4 opacity-25"></i>
                <h3 class="fw-bold">Welcome to the Course</h3>
                <p class="text-muted">Select a lesson from the sidebar to start learning.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
