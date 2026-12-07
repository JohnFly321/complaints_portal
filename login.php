<?php
require_once 'config/constants.php';
require_once 'config/Database.php';
require_once 'classes/Auth.php';

$db = new Database();
$conn = $db->getConnection();
$auth = new Auth($conn);

$error = "";
$email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

    if ($auth->login($email, $password)) {
        if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'staff') {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: student/dashboard.php");
        }
        exit;
    }

    $error = "The email or password you entered is incorrect.";
}

$page_title = "Sign in";
include 'includes/header.php';
?>

<main class="auth-wrapper">
    <div class="auth-layout">
        <aside class="auth-aside">
            <a class="auth-brand" href="index.php">
                <img class="auth-brand-mark" src="<?php echo BASE_URL; ?>assets/img/complaints-portal-logo.png" alt="">
                <span class="auth-brand-name">Complaints &amp; Feedback<span>Campus support portal</span></span>
            </a>

            <div class="auth-aside-copy">
                <p class="auth-kicker">STUDENT &amp; STAFF SUPPORT</p>
                <h1>A clear record for every campus concern.</h1>
                <p class="auth-aside-lead">Raise an issue, follow its progress and keep every response connected to the request.</p>
                <ol class="auth-steps">
                    <li><span>01</span><div><strong>Submit the details</strong><small>Choose a category and describe what happened.</small></div></li>
                    <li><span>02</span><div><strong>Follow the updates</strong><small>Check status changes and replies in one place.</small></div></li>
                    <li><span>03</span><div><strong>Close the loop</strong><small>Keep a record through resolution.</small></div></li>
                </ol>
            </div>

            <p class="auth-aside-footer mb-0">One account for your requests and their follow-up.</p>
        </aside>

        <section class="auth-content" aria-labelledby="auth-heading">
            <div class="auth-form-heading">
                <p class="auth-kicker">ACCOUNT ACCESS</p>
                <h2 id="auth-heading">Welcome back</h2>
                <p>Sign in with your institution email to continue.</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger auth-alert" role="alert"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="mb-3">
                    <label class="form-label" for="email">Institution email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="you@institution.edu" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" autocomplete="username" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="password">Password</label>
                    <div class="password-field">
                        <input type="password" id="password" name="password" class="form-control" autocomplete="current-password" required>
                        <button type="button" class="password-toggle" data-password-toggle aria-controls="password" aria-label="Show password">
                            <i class="bi bi-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary auth-submit">Sign in</button>
            </form>

            <p class="auth-form-footer">New to the portal? <a href="register.php">Create an account</a></p>
            <a class="auth-back-link" href="index.php"><i class="bi bi-arrow-left" aria-hidden="true"></i> Back to home</a>
        </section>
    </div>
</main>

<script src="<?php echo BASE_URL; ?>assets/js/auth.js" defer></script>
<?php include 'includes/footer.php'; ?>
