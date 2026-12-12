<?php
require_once 'config/constants.php';
require_once 'config/Database.php';
require_once 'classes/Auth.php';

$db = new Database();
$conn = $db->getConnection();
$auth = new Auth($conn);

if ($auth->isLoggedIn()) {
    if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'staff') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: student/dashboard.php");
    }
    exit;
}

$page_title = "Home";
include 'includes/header.php';
?>

<main class="landing-page">
    <nav class="landing-nav" aria-label="Main navigation">
        <a href="index.php" class="landing-brand">
            <img class="landing-brand-mark" src="<?php echo BASE_URL; ?>assets/img/complaints-portal-logo.png" alt="">
            <span>Complaints &amp; Feedback Portal</span>
        </a>
        <div class="landing-nav-actions">
            <a href="about.php" class="btn btn-link btn-sm">About</a>
            <a href="login.php" class="btn btn-outline-secondary btn-sm">Sign in</a>
            <a href="register.php" class="btn btn-primary btn-sm">Create account</a>
        </div>
    </nav>

    <div class="landing-container">
        <section class="landing-copy">
            <p class="landing-kicker">STUDENT &amp; STAFF SUPPORT</p>
            <h1>A clear path from concern to resolution.</h1>
            <p>Submit an issue, share the details that matter and follow its status and replies—all in one place.</p>
            <div class="landing-actions">
                <a href="register.php" class="btn btn-primary">
                    Create an account <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                </a>
                <a href="login.php" class="btn btn-outline-secondary">Sign in to your account</a>
            </div>
            <p class="landing-footnote">For students, staff and the teams working through campus issues.</p>
        </section>

        <section class="landing-process" aria-labelledby="process-heading">
            <h2 id="process-heading">How it works</h2>
            <ol>
                <li>
                    <span><i class="bi bi-pencil-square" aria-hidden="true"></i></span>
                    <div><strong>Submit a complaint</strong><small>Choose a category, explain the issue and attach evidence if needed.</small></div>
                </li>
                <li>
                    <span><i class="bi bi-card-checklist" aria-hidden="true"></i></span>
                    <div><strong>Follow its progress</strong><small>Use your ticket ID to find the current status and activity.</small></div>
                </li>
                <li>
                    <span><i class="bi bi-chat-left-text" aria-hidden="true"></i></span>
                    <div><strong>See responses</strong><small>Keep staff replies and next steps with the original request.</small></div>
                </li>
            </ol>
        </section>
    </div>

    <footer class="landing-footer">
        &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars(SITE_NAME); ?>
    </footer>
</main>

<?php include 'includes/footer.php'; ?>
