<?php
require_once 'config/constants.php';
require_once 'config/Database.php';
require_once 'classes/Auth.php';

$db = new Database();
$conn = $db->getConnection();
$auth = new Auth($conn);

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_POST['password'] === $_POST['confirm_password']) {
        if ($auth->register($_POST)) {
            $success = "Registration successful! You can now login.";
        } else {
            $error = "Registration failed. Email or Matric No might already exist.";
        }
    } else {
        $error = "Passwords do not match.";
    }
}

$page_title = "Register";
include 'includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card" style="max-width: 550px;">
        <div class="auth-header">
            <i class="bi bi-person-plus-fill fs-1 mb-2 d-block"></i>
            <h3>Create Account</h3>
            <small>Join the institutional feedback portal</small>
        </div>
        <div class="auth-body">
            <?php if ($error): ?>
                <div class="alert alert-danger border-0 bg-danger-subtle text-danger py-2 small"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success border-0 bg-success-subtle text-success py-2 small"><?php echo $success; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Matric/Staff No</label>
                        <input type="text" name="matric_no" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="student">Student</option>
                            <option value="staff">Staff</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Department</label>
                        <input type="text" name="department" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary w-100">Create Account</button>
                    </div>
                </div>
            </form>
            <div class="text-center mt-4">
                <small class="text-muted">Already have an account? <a href="login.php" class="text-primary fw-semibold text-decoration-none">Login here</a></small>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>