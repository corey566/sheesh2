<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/User.php';

if (function_exists('isLoggedIn') && isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$page_title = 'Register - SKILLPRO';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Security token validation failed';
    } else {
        $username = sanitizeInput($_POST['username'] ?? '');
        $email = sanitizeInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (empty($username) || empty($email) || empty($password)) {
            $error = 'All fields are required';
        } else if ($password !== $confirm) {
            $error = 'Passwords do not match';
        } else {
            $db = new Database();
            $conn = $db->getConnection();
            if (!$conn) {
                $error = 'Database connection error';
            } else {
                $user = new User($conn);
                $result = $user->register($username, $email, $password);
                if ($result['success']) {
                    $success = 'Account created! You can now <a href="login.php">login</a>.';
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
    <div class="row justify-content-center py-5">
        <div class="col-md-5">
            <div class="card p-5">
                <h2 class="fw-bold mb-4">Create Account</h2>
                <?php if ($error): ?>
                    <div class="alert alert-danger small"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success small"><?php echo $success; ?></div>
                <?php endif; ?>
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 mb-4">Sign Up</button>
                    <p class="text-center small text-muted">Already have an account? <a href="login.php" class="text-dark fw-bold">Login</a></p>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
