<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/Inquiry.php';

$page_title = 'Contact - SKILLPRO';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Security token validation failed';
    } else {
        $name = sanitizeInput($_POST['name'] ?? '');
        $email = sanitizeInput($_POST['email'] ?? '');
        $message = sanitizeInput($_POST['message'] ?? '');

        if (empty($name) || empty($email) || empty($message)) {
            $error = 'Please fill in all fields';
        } else {
            $db = new Database();
            $conn = $db->getConnection();
            if ($conn) {
                $inquiry = new Inquiry($conn);
                $result = $inquiry->submitInquiry($name, $email, '', 'general', $message);
                if ($result['success']) {
                    $success = 'Message sent! We will get back to you soon.';
                } else {
                    $error = $result['message'];
                }
            } else {
                $error = 'Database connection error';
            }
        }
    }
}

include __DIR__ . '/../views/header.php';
?>

<div class="container py-5">
    <div class="row g-5 py-5">
        <div class="col-lg-5">
            <h1 class="display-5 fw-bold mb-4">Get in touch.</h1>
            <p class="text-muted mb-5">Have a question about our courses or need career advice? Our team is here to help you find the right path.</p>
            
            <div class="mb-4">
                <h6 class="fw-bold mb-1">Email us</h6>
                <p class="text-muted">support@skillpro.com</p>
            </div>
            <div class="mb-4">
                <h6 class="fw-bold mb-1">Visit us</h6>
                <p class="text-muted">123 Education St, Tech City, TC 12345</p>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card p-5">
                <?php if ($error): ?>
                    <div class="alert alert-danger small"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success small"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Message</label>
                            <textarea name="message" class="form-control" rows="5" required></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-dark mt-4">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
