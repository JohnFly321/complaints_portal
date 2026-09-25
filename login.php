<?php
require_once 'config/constants.php';
require_once 'config/Database.php';
require_once 'classes/Auth.php';

$db = new Database();
$conn = $db->getConnection();
$auth = new Auth($conn);

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($auth->login($email, $password)) {
        if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'staff') {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: student/dashboard.php");
        }
        exit;
    } else {
        $error = "Invalid email or password.";
    }
}

$page_title = "Login";
include 'includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <i class="bi bi-shield-lock-fill fs-1 mb-2 d-block"></i>
            <h3>Welcome Back</h3>
            <small>Sign in to access your portal dashboard</small>
        </div>
        <div class="auth-body">
            <?php if ($error): ?>
                <div class="alert alert-danger border-0 bg-danger-subtle text-danger py-2 small"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="name@institution.edu" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Sign In</button>
            </form>
            <div class="text-center mt-4">
                <small class="text-muted">Don't have an account? <a href="register.php" class="text-primary fw-semibold text-decoration-none">Create one</a></small>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>