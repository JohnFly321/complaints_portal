<?php
require_once '../config/constants.php';
require_once '../config/Database.php';
require_once '../classes/Auth.php';
require_once '../classes/Ticket.php';

$db = new Database(); $conn = $db->getConnection();
$auth = new Auth($conn); $auth->checkRole(['student']);

$ticket = new Ticket($conn);
$categories = $ticket->getCategories();
$success = $error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $evidence = $_FILES['evidence'] ?? ['name' => '', 'error' => UPLOAD_ERR_NO_FILE];
    $result = $ticket->createTicket($_POST, $evidence);
    if ($result === false) {
        $error = "We couldn't create your complaint. Please try again.";
    } elseif (is_string($result) && preg_match('/^TCK-\d{4}-[A-Z0-9]+$/', $result)) {
        $success = "Complaint lodged successfully. Your ticket ID is: " . $result;
    } elseif (is_string($result)) {
        $error = $result;
    }
}

$page_title = "New Complaint";
include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="pt-3 pb-2 mb-3 border-bottom"><h1 class="h2">Lodge a New Complaint</h1></div>

            <?php if ($success): ?><div class="alert alert-success" role="status"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Category <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Priority <span class="text-danger">*</span></label>
                                <select name="priority" class="form-select" required>
                                    <option value="Low">Low</option>
                                    <option value="Medium" selected>Medium</option>
                                    <option value="High">High</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Subject <span class="text-danger">*</span></label>
                                <input type="text" name="subject" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Description <span class="text-danger">*</span></label>
                                <textarea name="description" class="form-control" rows="5" required></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Evidence (Optional)</label>
                                <input type="file" name="evidence" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                                <small class="text-muted">Max 5MB. Formats: JPG, PNG, PDF.</small>
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_anonymous" value="1" id="anonCheck">
                                    <label class="form-check-label" for="anonCheck">Submit anonymously</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <hr>
                                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-send"></i> Submit</button>
                                <a href="dashboard.php" class="btn btn-outline-secondary ms-2">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>
<?php include '../includes/footer.php'; ?>