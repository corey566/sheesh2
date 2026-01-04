<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/User.php';

if (function_exists('isLoggedIn') && isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$page_title = 'Login - SKILLPRO';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Security token validation failed';
    } else {
        $email = sanitizeInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $error = 'Email and password are required';
        } else {
            $db = new Database();
            $conn = $db->getConnection();
            if (!$conn) {
                $error = 'Database connection error';
            } else {
                $user = new User($conn);
                $result = $user->login($email, $password);
                if ($result['success']) {
                    $_SESSION['user_id'] = $result['user_id'];
                    $_SESSION['username'] = $result['username'];
                    $_SESSION['role'] = $result['role'];
                    
                    // Route to correct dashboard
                    $target = $result['role'] . '-dashboard.php';
                    header("Location: $target");
                    exit;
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
                <h2 class="fw-bold mb-4">Login</h2>
                <?php if ($error): ?>
                    <div class="alert alert-danger small"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 mb-4">Sign In</button>
                    <p class="text-center small text-muted">Don't have an account? <a href="register.php" class="text-dark fw-bold">Register</a></p>
                </form>
            </div>
            <div class="mt-4 p-4 bg-light rounded-3 small">
                <p class="mb-1"><strong>Admin:</strong> admin@skillpro.com / admin123</p>
                <p class="mb-0"><strong>Instructor:</strong> john@skillpro.com / instructor123</p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
