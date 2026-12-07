<?php
require_once '../config/constants.php';
require_once '../config/Database.php';
require_once '../classes/Auth.php';
require_once '../classes/Ticket.php';

$db = new Database(); $conn = $db->getConnection();
$auth = new Auth($conn); $auth->checkRole(['admin', 'staff']);

$ticket = new Ticket($conn);
$ticket_no = $_GET['ticket_no'] ?? '';
$ticket_data = $ticket->getTicketByNo($ticket_no);

if (!$ticket_data) {
    header("Location: tickets.php?error=not_found");
    exit;
}

// Handle Form Submissions (Reply & Status Update)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_status'])) {
        $ticket->updateStatus($ticket_data['id'], $_POST['status'], $_SESSION['user_id']);
    }
    if (isset($_POST['add_reply']) && !empty($_POST['reply_message'])) {
        $ticket->addReply($ticket_data['id'], $_SESSION['user_id'], $_POST['reply_message']);
    }
    // Redirect to clear POST data
    header("Location: view_ticket.php?ticket_no=" . $ticket_data['ticket_no']);
    exit;
}

$logs = $ticket->getTicketLogs($ticket_data['id']);
$page_title = "Ticket " . $ticket_no;
include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Ticket Details: <code><?php echo $ticket_no; ?></code></h1>
                <a href="tickets.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back to List</a>
            </div>

            <div class="row g-4">
                <!-- Left Column: Ticket Info & Actions -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><?php echo htmlspecialchars($ticket_data['subject']); ?></h5>
                            <span class="badge bg-<?php echo $ticket_data['status'] == 'Pending' ? 'warning' : ($ticket_data['status'] == 'Resolved' ? 'success' : 'info'); ?>">
                                <?php echo $ticket_data['status']; ?>
                            </span>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-sm-4 fw-bold">Submitted By:</div>
                                <div class="col-sm-8"><?php echo htmlspecialchars($ticket_data['full_name']); ?> (<?php echo htmlspecialchars($ticket_data['matric_no']); ?>)</div>
                                
                                <div class="col-sm-4 fw-bold">Category:</div>
                                <div class="col-sm-8"><?php echo htmlspecialchars($ticket_data['category_name']); ?></div>
                                
                                <div class="col-sm-4 fw-bold">Priority:</div>
                                <div class="col-sm-8"><?php echo $ticket_data['priority']; ?></div>
                                
                                <div class="col-sm-4 fw-bold">Date Submitted:</div>
                                <div class="col-sm-8"><?php echo date('F d, Y h:i A', strtotime($ticket_data['created_at'])); ?></div>
                            </div>
                            <hr>
                            <h6>Description:</h6>
                            <p class="text-muted"><?php echo nl2br(htmlspecialchars($ticket_data['description'])); ?></p>
                            
                            <?php if ($ticket_data['evidence_file']): ?>
                                <a href="<?php echo BASE_URL; ?>evidence.php?ticket_no=<?php echo rawurlencode($ticket_data['ticket_no']); ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-paperclip"></i> View Attached Evidence
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Reply Form -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white"><h5 class="mb-0">Post a Reply</h5></div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="mb-3">
                                    <textarea name="reply_message" class="form-control" rows="3" placeholder="Type your response to the student..." required></textarea>
                                </div>
                                <button type="submit" name="add_reply" class="btn btn-primary"><i class="bi bi-send"></i> Send Reply</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Status Update & Timeline -->
                <div class="col-lg-4">
                    <!-- Update Status -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white"><h5 class="mb-0">Update Status</h5></div>
                        <div class="card-body">
                            <form method="POST">
                                <select name="status" class="form-select mb-3">
                                    <option value="Pending" <?php echo $ticket_data['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="Under Review" <?php echo $ticket_data['status'] == 'Under Review' ? 'selected' : ''; ?>>Under Review</option>
                                    <option value="In Progress" <?php echo $ticket_data['status'] == 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
                                    <option value="Resolved" <?php echo $ticket_data['status'] == 'Resolved' ? 'selected' : ''; ?>>Resolved</option>
                                    <option value="Closed" <?php echo $ticket_data['status'] == 'Closed' ? 'selected' : ''; ?>>Closed</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-success w-100">Save Status</button>
                            </form>
                        </div>
                    </div>

                    <!-- Activity Timeline -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white"><h5 class="mb-0">Activity Log</h5></div>
                        <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                            <?php foreach ($logs as $log): ?>
                                <div class="d-flex mb-3">
                                    <div class="flex-shrink-0">
                                        <div class="bg-primary bg-opacity-10 rounded-circle p-2">
                                            <i class="bi <?php echo $log['action_type'] == 'reply' ? 'bi-chat-dots' : 'bi-arrow-repeat'; ?> text-primary"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <p class="mb-0 small"><?php echo $log['message']; ?></p>
                                        <small class="text-muted">
                                            <?php echo $log['full_name'] ?? 'System'; ?> • <?php echo date('M d, h:i A', strtotime($log['created_at'])); ?>
                                        </small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
<?php include '../includes/footer.php'; ?>