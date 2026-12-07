<?php
require_once 'config/constants.php';
require_once 'config/Database.php';
require_once 'classes/Auth.php';

$db = new Database();
$conn = $db->getConnection();
$auth = new Auth($conn);

$error = "";
$success = "";
$form_values = [];
foreach (['matric_no', 'full_name', 'email', 'department', 'role'] as $field) {
    $form_values[$field] = isset($_POST[$field]) && is_string($_POST[$field]) ? trim(strip_tags($_POST[$field])) : '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
    $confirm_password = isset($_POST['confirm_password']) && is_string($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    if ($form_values['matric_no'] === '' || $form_values['full_name'] === '' || $form_values['email'] === '' || $form_values['department'] === '') {
        $error = "Complete all required fields to create your account.";
    } elseif (!filter_var($form_values['email'], FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email address.";
    } elseif (!in_array($form_values['role'], ['student', 'staff'], true)) {
        $error = "Choose a valid account type.";
    } elseif (strlen($password) < 8) {
        $error = "Choose a password with at least 8 characters.";
    } elseif ($password !== $confirm_password) {
        $error = "The passwords do not match.";
    } elseif ($auth->register(array_merge($form_values, ['password' => $password]))) {
        $success = "Your account has been created. You can now sign in.";
        $form_values = array_fill_keys(array_keys($form_values), '');
    } else {
        $error = "That email or student/staff ID is already registered.";
    }
}

$page_title = "Create account";
include 'includes/header.php';
?>

<main class="auth-wrapper">
    <div class="auth-layout auth-layout-register">
        <aside class="auth-aside">
            <a class="auth-brand" href="index.php">
                <img class="auth-brand-mark" src="<?php echo BASE_URL; ?>assets/img/complaints-portal-logo.png" alt="">
                <span class="auth-brand-name">Complaints &amp; Feedback<span>Campus support portal</span></span>
            </a>

            <div class="auth-aside-copy">
                <p class="auth-kicker">A BETTER WAY TO FOLLOW UP</p>
                <h1>Start with the issue. Stay informed.</h1>
                <p class="auth-aside-lead">Create an account to submit a complaint and keep its status, messages and next steps together.</p>
                <ol class="auth-steps">
                    <li><span>01</span><div><strong>Set up your profile</strong><small>Use your institution details so your team can follow up.</small></div></li>
                    <li><span>02</span><div><strong>Tell us what happened</strong><small>Add a category, description and optional evidence.</small></div></li>
                    <li><span>03</span><div><strong>Track the response</strong><small>Return to your dashboard for updates.</small></div></li>
                </ol>
            </div>

            <p class="auth-aside-footer mb-0">Built for students, staff and the teams resolving issues.</p>
        </aside>

        <section class="auth-content" aria-labelledby="auth-heading">
            <div class="auth-form-heading">
                <p class="auth-kicker">GET STARTED</p>
                <h2 id="auth-heading">Create your account</h2>
                <p>Use your institutional details to get started.</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger auth-alert" role="alert"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success auth-alert" role="status"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form method="POST" action="register.php">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="form-label" for="matric_no">Student / staff ID</label>
                        <input type="text" id="matric_no" name="matric_no" class="form-control" value="<?php echo htmlspecialchars($form_values['matric_no'], ENT_QUOTES, 'UTF-8'); ?>" autocomplete="off" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="role">Account type</label>
                        <select id="role" name="role" class="form-select" required>
                            <option value="student" <?php echo $form_values['role'] === '' || $form_values['role'] === 'student' ? 'selected' : ''; ?>>Student</option>
                            <option value="staff" <?php echo $form_values['role'] === 'staff' ? 'selected' : ''; ?>>Staff</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="full_name">Full name</label>
                        <input type="text" id="full_name" name="full_name" class="form-control" value="<?php echo htmlspecialchars($form_values['full_name'], ENT_QUOTES, 'UTF-8'); ?>" autocomplete="name" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="email">Institution email</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="you@institution.edu" value="<?php echo htmlspecialchars($form_values['email'], ENT_QUOTES, 'UTF-8'); ?>" autocomplete="email" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="department">Department</label>
                        <input type="text" id="department" name="department" class="form-control" value="<?php echo htmlspecialchars($form_values['department'], ENT_QUOTES, 'UTF-8'); ?>" autocomplete="organization" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="password">Password</label>
                        <div class="password-field">
                            <input type="password" id="password" name="password" class="form-control" autocomplete="new-password" minlength="8" required>
                            <button type="button" class="password-toggle" data-password-toggle aria-controls="password" aria-label="Show password">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="confirm_password">Confirm password</label>
                        <div class="password-field">
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control" autocomplete="new-password" minlength="8" required>
                            <button type="button" class="password-toggle" data-password-toggle aria-controls="confirm_password" aria-label="Show password">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-12">
                        <p class="auth-hint mb-0">Use at least 8 characters. Your password is stored as a secure hash.</p>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary auth-submit">Create account</button>
                    </div>
                </div>
            </form>

            <p class="auth-form-footer">Already have an account? <a href="login.php">Sign in</a></p>
            <a class="auth-back-link" href="index.php"><i class="bi bi-arrow-left" aria-hidden="true"></i> Back to home</a>
        </section>
    </div>
</main>

<script src="<?php echo BASE_URL; ?>assets/js/auth.js" defer></script>
<?php include 'includes/footer.php'; ?>
