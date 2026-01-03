<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/Course.php';

$page_title = 'SKILLPRO - Explore Courses';
$db = new Database();
$course = new Course($db->getConnection());

$search = $_GET['search'] ?? '';
$category_id = $_GET['category'] ?? null;
$courses = $course->searchAndFilter($search, $category_id);
$categories = $course->getCategories();

include __DIR__ . '/../views/header.php';
?>

<div class="py-5 bg-light border-bottom">
    <div class="container py-4">
        <h1 class="section-title mb-4">All Courses</h1>
        <div class="pill-nav">
            <a href="courses.php" class="pill-item <?php echo !$category_id ? 'active' : ''; ?>">All</a>
            <?php foreach ($categories as $cat): ?>
                <a href="courses.php?category=<?php echo $cat['category_id']; ?>" 
                   class="pill-item <?php echo $category_id == $cat['category_id'] ? 'active' : ''; ?>">
                    <?php echo htmlspecialchars($cat['name']); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="course-grid">
        <?php if (empty($courses)): ?>
            <div class="text-center py-5 w-100">
                <p class="text-muted">No courses found matching your criteria.</p>
                <a href="courses.php" class="btn btn-dark">Reset Filters</a>
            </div>
        <?php else: ?>
            <?php foreach ($courses as $c): ?>
                <div class="card h-100">
                    <div class="mb-3">
                        <span class="badge"><?php echo htmlspecialchars($c['category_name']); ?></span>
                    </div>
                    <h3 class="h4 mb-3"><?php echo htmlspecialchars($c['title']); ?></h3>
                    <p class="text-muted small mb-4"><?php echo htmlspecialchars(substr($c['description'], 0, 100)) . '...'; ?></p>
                    <div class="mt-auto pt-4 border-top d-flex justify-content-between align-items-center">
                        <span class="fw-bold"><?php echo formatPrice($c['fee']); ?></span>
                        <a href="course-detail.php?id=<?php echo $c['course_id']; ?>" class="btn btn-sm btn-dark">View</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
