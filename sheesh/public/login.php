<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/User.php';

if (isLoggedIn()) {
    redirect('/index.php');
}

$page_title = 'Login - SkillPro Institute';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Security token validation failed';
    } else {
        $email = sanitizeInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $error = 'Email and password are required';
        } else if (!validateEmail($email)) {
            $error = 'Invalid email address';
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
                    $_SESSION['email'] = $result['email'];
                    $_SESSION['role'] = $result['role'];

                    if ($result['role'] === 'admin') {
                        redirect('/admin-dashboard.php');
                    } elseif ($result['role'] === 'instructor') {
                        redirect('/instructor-dashboard.php');
                    } else {
                        redirect('/student-dashboard.php');
                    }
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
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4">Login</h2>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" novalidate>
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                            <small class="form-text text-muted">We'll never share your email.</small>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-3">Login</button>

                        <hr>

                        <p class="text-center mb-0">
                            Don't have an account? <a href="/register.php">Register here</a>
                        </p>
                        <p class="text-center mt-2">
                            <a href="/forgot-password.php" class="text-decoration-none">Forgot password?</a>
                        </p>
                    </form>
                </div>
            </div>

            <div class="mt-4 p-4 bg-light rounded">
                <h6>Demo Credentials</h6>
                <p class="mb-1"><strong>Admin:</strong> admin@skillpro.com / admin123</p>
                <p><strong>Instructor:</strong> john@skillpro.com / instructor123</p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/footer.php'; ?>
