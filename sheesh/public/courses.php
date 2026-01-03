<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/Course.php';

$page_title = 'Courses - SkillPro Institute';
$db = new Database();
$conn = $db->getConnection();
$course = new Course($conn);

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, $page);

$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : null;
$price_min = isset($_GET['price_min']) ? (float)$_GET['price_min'] : 0;
$price_max = isset($_GET['price_max']) ? (float)$_GET['price_max'] : 5000;
$duration = isset($_GET['duration']) ? sanitizeInput($_GET['duration']) : null;
$location_type = isset($_GET['location']) ? sanitizeInput($_GET['location']) : null;

$courses = $course->searchAndFilter($search, $category_id, $price_min, $price_max, $duration, $location_type);
$categories = $course->getCategories();
$per_page = 12;
$total = count($courses);
$pages = ceil($total / $per_page);
$courses = array_slice($courses, ($page - 1) * $per_page, $per_page);

include __DIR__ . '/../views/header.php';
?>

<div class="container py-5">
    <div class="row">
        <div class="col-md-3">
            <div class="card shadow-sm sticky-top" style="top: 80px;">
                <div class="card-body">
                    <h5 class="card-title">Filters</h5>
                    <form method="GET" id="filterForm">
                        <div class="mb-3">
                            <label class="form-label">Search</label>
                            <input type="text" name="search" class="form-control" value="<?php echo htmlspecialchars($search); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select name="category" class="form-select">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['category_id']; ?>" <?php echo $category_id === $cat['category_id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Price Range</label>
                            <div class="input-group input-group-sm mb-2">
                                <span class="input-group-text">$</span>
                                <input type="number" name="price_min" class="form-control" placeholder="Min" value="<?php echo $price_min; ?>">
                            </div>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">$</span>
                                <input type="number" name="price_max" class="form-control" placeholder="Max" value="<?php echo $price_max; ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Duration</label>
                            <select name="duration" class="form-select">
                                <option value="">All Durations</option>
                                <option value="1-4-weeks" <?php echo $duration === '1-4-weeks' ? 'selected' : ''; ?>>1-4 weeks</option>
                                <option value="1-3-months" <?php echo $duration === '1-3-months' ? 'selected' : ''; ?>>1-3 months</option>
                                <option value="3plus-months" <?php echo $duration === '3plus-months' ? 'selected' : ''; ?>>3+ months</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Location Type</label>
                            <select name="location" class="form-select">
                                <option value="">All Types</option>
                                <option value="online" <?php echo $location_type === 'online' ? 'selected' : ''; ?>>Online</option>
                                <option value="on-site" <?php echo $location_type === 'on-site' ? 'selected' : ''; ?>>On-site</option>
                                <option value="hybrid" <?php echo $location_type === 'hybrid' ? 'selected' : ''; ?>>Hybrid</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-2">Apply Filters</button>
                        <a href="/courses.php" class="btn btn-secondary w-100 btn-sm">Reset</a>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <h2 class="mb-4">Courses</h2>

            <?php if (empty($courses)): ?>
                <div class="alert alert-info">
                    No courses found matching your criteria. <a href="/courses.php">Clear filters</a>
                </div>
            <?php else: ?>
                <div class="row g-4 mb-4">
                    <?php foreach ($courses as $course_item): ?>
                        <div class="col-md-6">
                            <div class="card h-100 shadow-sm hover-card">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($course_item['title']); ?></h5>
                                    <p class="card-text text-muted"><?php echo htmlspecialchars(substr($course_item['description'], 0, 80)) . '...'; ?></p>

                                    <div class="mb-3">
                                        <span class="badge bg-primary"><?php echo htmlspecialchars($course_item['category_name']); ?></span>
                                    </div>

                                    <div class="small text-muted mb-3">
                                        <div><i class="fas fa-clock"></i> <?php echo getDurationLabel($course_item['duration_hours']); ?></div>
                                        <div><i class="fas fa-map-marker-alt"></i> <?php echo ucfirst(str_replace('-', ' ', $course_item['location_type'])); ?></div>
                                        <div><i class="fas fa-users"></i> <?php echo $course_item['capacity']; ?> students</div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5 class="text-success mb-0"><?php echo formatPrice($course_item['fee']); ?></h5>
                                        <a href="/course-detail.php?id=<?php echo $course_item['course_id']; ?>" class="btn btn-primary btn-sm">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if ($pages > 1): ?>
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center">
                            <?php if ($page > 1): ?>
                                <li class="page-item"><a class="page-link" href="?page=1<?php echo $search ? '&search=' . urlencode($search) : ''; ?>">First</a></li>
                                <li class="page-item"><a class="page-link" href="?page=<?php echo $page - 1; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>">Previous</a></li>
                            <?php endif; ?>

                            <?php for ($i = max(1, $page - 2); $i <= min($pages, $page + 2); $i++): ?>
                                <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>

                            <?php if ($page < $pages): ?>
                                <li class="page-item"><a class="page-link" href="?page=<?php echo $page + 1; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>">Next</a></li>
                                <li class="page-item"><a class="page-link" href="?page=<?php echo $pages; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>">Last</a></li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
