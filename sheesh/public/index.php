<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/Course.php';

$page_title = 'SKILLPRO - Learn from Experts';
$db = new Database();
$course = new Course($db->getConnection());
$featured_courses = array_slice($course->getAllPublished(1, 6), 0, 6);

include __DIR__ . '/../views/header.php';
?>

<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1>Access to high-Quality,<br>Professional courses<br>and mentorship.</h1>
                <p>Advance your career with courses designed by industry leaders. Get certified and join a community of 500+ successful graduates.</p>
                <div class="d-flex gap-3">
                    <a href="courses.php" class="btn btn-dark btn-lg">Explore Courses</a>
                    <a href="register.php" class="btn btn-outline-dark btn-lg">Join for Free</a>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <h2 class="section-title">Featured Programs</h2>
                <p class="text-muted">Hand-picked courses for your professional growth.</p>
            </div>
            <a href="courses.php" class="text-dark fw-bold text-decoration-none">See All <i class="fas fa-arrow-right ms-2"></i></a>
        </div>
        
        <div class="course-grid">
            <?php foreach ($featured_courses as $course_item): ?>
                <div class="card h-100">
                    <div class="mb-3">
                        <span class="badge"><?php echo htmlspecialchars($course_item['category_name']); ?></span>
                    </div>
                    <h3 class="h4 mb-3"><?php echo htmlspecialchars($course_item['title']); ?></h3>
                    <p class="text-muted small mb-4"><?php echo htmlspecialchars(substr($course_item['description'], 0, 120)) . '...'; ?></p>
                    
                    <div class="mt-auto pt-4 border-top d-flex justify-content-between align-items-center">
                        <span class="fw-bold"><?php echo formatPrice($course_item['fee']); ?></span>
                        <a href="course-detail.php?id=<?php echo $course_item['course_id']; ?>" class="btn btn-sm btn-dark">View Detail</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="bg-light py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-md-6">
                <h2 class="section-title mb-4">Why choose SKILLPRO</h2>
                <p class="text-muted mb-5">We pride ourselves on offering programs that meet the highest standards of quality, flexibility, and career relevance.</p>
                
                <div class="accordion accordion-flush" id="whyChooseUs">
                    <div class="accordion-item bg-transparent">
                        <h2 class="accordion-header">
                            <button class="accordion-button bg-transparent fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                Expert Mentorship
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show">
                            <div class="accordion-body text-muted">Learn directly from professionals currently working in the field.</div>
                        </div>
                    </div>
                    <div class="accordion-item bg-transparent">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-transparent fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                Flexible Schedule
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse">
                            <div class="accordion-body text-muted">Balance your learning with your personal and professional life.</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-5 bg-white rounded-3 shadow-sm text-center">
                    <h3 class="h2 mb-4">Start your journey today</h3>
                    <p class="text-muted mb-4">Join 50,000+ students already learning on SkillPro.</p>
                    <a href="register.php" class="btn btn-dark btn-lg w-100">Create Account</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../views/footer.php'; ?>
