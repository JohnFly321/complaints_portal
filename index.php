<?php
require_once 'config/constants.php';
require_once 'config/Database.php';
require_once 'classes/Auth.php';

$db = new Database(); $conn = $db->getConnection();
$auth = new Auth($conn);

// If already logged in, redirect to respective dashboard
if ($auth->isLoggedIn()) {
    if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'staff') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: student/dashboard.php");
    }
    exit;
}

$page_title = "Home";
include 'includes/header.php';
?>

<div class="container">
    <div class="row align-items-center min-vh-100">
        <div class="col-lg-8 mx-auto text-center py-5">
            <div class="mb-4">
                <i class="bi bi-shield-check text-primary" style="font-size: 5rem;"></i>
            </div>
            <h1 class="display-5 fw-bold text-dark">Institutional Complaints & Feedback Portal</h1>
            <p class="lead text-muted mb-4">
                A secure, transparent, and efficient platform for students and staff to lodge, track, and resolve institutional grievances.
            </p>
            <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                <a href="login.php" class="btn btn-primary btn-lg px-4 gap-3"><i class="bi bi-box-arrow-in-right"></i> Login to Portal</a>
                <a href="register.php" class="btn btn-outline-secondary btn-lg px-4"><i class="bi bi-person-plus"></i> Register</a>
            </div>
            <div class="mt-5 pt-4 border-top">
                <p class="text-muted small mb-0">
                    &copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. Built for academic excellence.
                </p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>