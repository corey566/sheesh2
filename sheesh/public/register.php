<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/User.php';

if (isLoggedIn()) {
    redirect('/index.php');
}

$page_title = 'Register - SkillPro Institute';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Security token validation failed';
    } else {
        $username = sanitizeInput($_POST['username'] ?? '');
        $email = sanitizeInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if (empty($username) || empty($email) || empty($password)) {
            $error = 'All fields are required';
        } else if (!validateUsername($username)) {
            $error = 'Username must be 3-50 characters and contain only letters, numbers, dashes, and underscores';
        } else if (!validateEmail($email)) {
            $error = 'Invalid email address';
        } else if ($password !== $confirm_password) {
            $error = 'Passwords do not match';
        } else {
            $password_validation = validatePassword($password);
            if (!$password_validation['valid']) {
                $error = $password_validation['message'];
            } else {
                $db = new Database();
                $conn = $db->getConnection();

                if (!$conn) {
                    $error = 'Database connection error';
                } else {
                    $user = new User($conn);
                    $result = $user->register($username, $email, $password);

                    if ($result['success']) {
                        $success = 'Registration successful! You can now <a href="/login.php">login</a> with your credentials.';
                    } else {
                        $error = $result['message'];
                    }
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
                    <h2 class="text-center mb-4">Create Account</h2>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo htmlspecialchars($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo $success; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" id="registerForm" novalidate>
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                            <small class="form-text text-muted">3-50 characters, letters, numbers, dashes, underscores only</small>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                            <div id="passwordStrength" class="mt-2">
                                <small class="text-muted">Password must contain:</small>
                                <div class="small">
                                    <span id="minLength"><i class="fas fa-times text-danger"></i> At least 8 characters</span><br>
                                    <span id="uppercase"><i class="fas fa-times text-danger"></i> One uppercase letter</span><br>
                                    <span id="lowercase"><i class="fas fa-times text-danger"></i> One lowercase letter</span><br>
                                    <span id="number"><i class="fas fa-times text-danger"></i> One number</span>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-3">Register</button>

                        <hr>

                        <p class="text-center mb-0">
                            Already have an account? <a href="/login.php">Login here</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const passwordInput = document.getElementById('password');
const confirmInput = document.getElementById('confirm_password');

function checkPassword() {
    const password = passwordInput.value;
    document.getElementById('minLength').innerHTML = password.length >= 8 ?
        '<i class="fas fa-check text-success"></i> At least 8 characters' :
        '<i class="fas fa-times text-danger"></i> At least 8 characters';
    document.getElementById('uppercase').innerHTML = /[A-Z]/.test(password) ?
        '<i class="fas fa-check text-success"></i> One uppercase letter' :
        '<i class="fas fa-times text-danger"></i> One uppercase letter';
    document.getElementById('lowercase').innerHTML = /[a-z]/.test(password) ?
        '<i class="fas fa-check text-success"></i> One lowercase letter' :
        '<i class="fas fa-times text-danger"></i> One lowercase letter';
    document.getElementById('number').innerHTML = /[0-9]/.test(password) ?
        '<i class="fas fa-check text-success"></i> One number' :
        '<i class="fas fa-times text-danger"></i> One number';
}

passwordInput.addEventListener('keyup', checkPassword);
checkPassword();
</script>

<?php include __DIR__ . '/../views/footer.php'; ?>
