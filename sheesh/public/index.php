<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/Course.php';

$page_title = 'SKILLPRO - Advanced Learning';
$db = new Database();
$course = new Course($db->getConnection());
$featured_courses = array_slice($course->getAllPublished(1, 4), 0, 4);

include __DIR__ . '/../views/header.php';
?>

<style>
    .bento-hero {
        display: grid;
        grid-template-columns: repeat(12, 1fr);
        grid-template-rows: repeat(2, 300px);
        gap: 1.5rem;
        margin-bottom: 5rem;
    }
    .hero-main {
        grid-column: span 8;
        grid-row: span 2;
        background: #000;
        color: #fff;
        border-radius: 32px;
        padding: 4rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }
    .hero-side-top {
        grid-column: span 4;
        background: #f0f0f0;
        border-radius: 32px;
        padding: 2rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .hero-side-bottom {
        grid-column: span 4;
        background: #fafafa;
        border: 1px solid #eee;
        border-radius: 32px;
        padding: 2rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .hero-main h1 {
        font-size: 5rem;
        font-weight: 800;
        letter-spacing: -3px;
        line-height: 0.9;
        margin-bottom: 2rem;
    }
    @media (max-width: 992px) {
        .bento-hero { grid-template-rows: auto; }
        .hero-main, .hero-side-top, .hero-side-bottom { grid-column: span 12; }
        .hero-main h1 { font-size: 3rem; }
    }
</style>

<div class="container py-5">
    <div class="bento-hero">
        <div class="hero-main">
            <span class="badge bg-white text-dark mb-4">New Era of Learning</span>
            <h1>Modern Skills for the<br>Future.</h1>
            <p class="lead mb-5 opacity-75">Join 50k+ students mastering design, development, and leadership.</p>
            <div class="d-flex gap-3">
                <a href="courses.php" class="btn btn-light btn-lg px-5">Explore</a>
                <a href="register.php" class="btn btn-outline-light btn-lg px-5">Join</a>
            </div>
        </div>
        <div class="hero-side-top">
            <h3 class="fw-bold mb-2">500+</h3>
            <p class="text-muted mb-0">Expert-led courses ready for you.</p>
        </div>
        <div class="hero-side-bottom">
            <h3 class="fw-bold mb-2">24/7</h3>
            <p class="text-muted mb-0">Mentorship and career support.</p>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-end mb-5">
        <h2 class="section-title mb-0">Popular Programs</h2>
        <a href="courses.php" class="text-dark fw-bold text-decoration-none">View All <i class="fas fa-arrow-right ms-2"></i></a>
    </div>

    <div class="row g-4 mb-5">
        <?php foreach ($featured_courses as $c): ?>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 p-4 border-0 bg-light rounded-4 hover-card">
                    <span class="badge bg-white text-dark mb-3 align-self-start"><?php echo htmlspecialchars($c['category_name']); ?></span>
                    <h4 class="fw-bold mb-3"><?php echo htmlspecialchars($c['title']); ?></h4>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <span class="fw-bold"><?php echo formatPrice($c['fee']); ?></span>
                        <a href="course-detail.php?id=<?php echo $c['course_id']; ?>" class="btn btn-dark btn-sm">Join</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<section class="bg-dark text-white py-5 mt-5">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="display-4 fw-bold mb-4">Elevate your team's skills.</h2>
                <p class="lead opacity-75 mb-5">Custom learning paths for organizations and high-growth startups.</p>
                <a href="contact.php" class="btn btn-light btn-lg px-5">Get SkillPro for Business</a>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../views/footer.php'; ?>
