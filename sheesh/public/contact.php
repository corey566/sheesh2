<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/Inquiry.php';

$page_title = 'Contact Us - SkillPro Institute';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Security token validation failed';
    } else {
        $name = sanitizeInput($_POST['name'] ?? '');
        $email = sanitizeInput($_POST['email'] ?? '');
        $phone = sanitizeInput($_POST['phone'] ?? '');
        $inquiry_type = sanitizeInput($_POST['inquiry_type'] ?? '');
        $message = sanitizeInput($_POST['message'] ?? '');

        if (empty($name) || empty($email) || empty($inquiry_type) || empty($message)) {
            $error = 'Please fill in all required fields';
        } else if (!validateEmail($email)) {
            $error = 'Invalid email address';
        } else {
            $db = new Database();
            $conn = $db->getConnection();

            if (!$conn) {
                $error = 'Database connection error';
            } else {
                $inquiry = new Inquiry($conn);
                $result = $inquiry->submitInquiry($name, $email, $phone, $inquiry_type, $message);

                if ($result['success']) {
                    $success = 'Your inquiry has been submitted successfully. We will respond within 24 hours.';
                } else {
                    $error = $result['message'];
                }
            }
        }
    }
}

include __DIR__ . '/../views/header.php';
?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-6">
            <h2 class="mb-4">Contact Us</h2>
            <p class="lead">Have a question? We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($success); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST" novalidate>
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                <div class="mb-3">
                    <label for="name" class="form-label">Name *</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address *</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="tel" class="form-control" id="phone" name="phone">
                </div>

                <div class="mb-3">
                    <label for="inquiry_type" class="form-label">Inquiry Type *</label>
                    <select class="form-select" id="inquiry_type" name="inquiry_type" required>
                        <option value="">Select an option</option>
                        <option value="course_information">Course Information</option>
                        <option value="certification">Certification</option>
                        <option value="technical_support">Technical Support</option>
                        <option value="job_placement">Job Placement</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Message *</label>
                    <textarea class="form-control" id="message" name="message" rows="6" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-lg">Send Message</button>
            </form>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title">Contact Information</h5>
                    <p>
                        <i class="fas fa-envelope text-primary"></i> <strong>Email:</strong><br>
                        support@skillpro.com
                    </p>
                    <p>
                        <i class="fas fa-phone text-primary"></i> <strong>Phone:</strong><br>
                        +1 (555) 123-4567
                    </p>
                    <p>
                        <i class="fas fa-map-marker-alt text-primary"></i> <strong>Address:</strong><br>
                        123 Education Street<br>
                        Tech City, TC 12345<br>
                        United States
                    </p>
                    <p>
                        <i class="fas fa-clock text-primary"></i> <strong>Business Hours:</strong><br>
                        Monday - Friday: 9:00 AM - 6:00 PM<br>
                        Saturday: 10:00 AM - 4:00 PM<br>
                        Sunday: Closed
                    </p>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">FAQ</h5>
                    <p><strong>How long do courses take to complete?</strong></p>
                    <p class="text-muted">Course duration varies from 1-4 weeks to 3+ months depending on the course.</p>

                    <hr>

                    <p><strong>Do you offer refunds?</strong></p>
                    <p class="text-muted">Yes, we offer full refunds within 7 days of enrollment.</p>

                    <hr>

                    <p><strong>Are certificates internationally recognized?</strong></p>
                    <p class="text-muted">Yes, our certifications are recognized by leading companies worldwide.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
