<?php
require_once '../config/constants.php';
require_once '../config/Database.php';
require_once '../classes/Auth.php';
require_once '../classes/Ticket.php';

$db = new Database(); $conn = $db->getConnection();
$auth = new Auth($conn); $auth->checkRole(['student']);

$ticket = new Ticket($conn);
$ticket_data = null;
$logs = [];
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['ticket_no'])) {
    $ticket_no = htmlspecialchars(strip_tags($_POST['ticket_no']));
    $ticket_data = $ticket->getTicketByNo($ticket_no);
    
    if ($ticket_data) {
        // Ensure students can only track their own tickets (unless it's a public track feature, but we'll restrict to their own for security)
        if ($ticket_data['user_id'] != $_SESSION['user_id']) {
            $error = "You do not have permission to view this ticket.";
            $ticket_data = null;
        } else {
            $logs = $ticket->getTicketLogs($ticket_data['id']);
        }
    } else {
        $error = "No ticket found with that ID.";
    }
}

$page_title = "Track Ticket";
include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="pt-3 pb-2 mb-3 border-bottom"><h1 class="h2">Track Your Complaint</h1></div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <form method="POST" class="row g-3 align-items-end">
                        <div class="col-md-8">
                            <label class="form-label">Enter Ticket ID</label>
                            <input type="text" name="ticket_no" class="form-control" placeholder="e.g., TCK-2026-8F3A" value="<?php echo isset($_POST['ticket_no']) ? htmlspecialchars($_POST['ticket_no']) : ''; ?>" required>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Track Ticket</button>
                        </div>
                    </form>
                </div>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-warning"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if ($ticket_data): ?>
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><?php echo htmlspecialchars($ticket_data['subject']); ?></h5>
                                <span class="badge bg-<?php echo $ticket_data['status'] == 'Pending' ? 'warning' : ($ticket_data['status'] == 'Resolved' ? 'success' : 'info'); ?>">
                                    <?php echo $ticket_data['status']; ?>
                                </span>
                            </div>
                            <div class="card-body">
                                <p class="text-muted"><?php echo nl2br(htmlspecialchars($ticket_data['description'])); ?></p>
                                <hr>
                                <small class="text-muted">Submitted on: <?php echo date('F d, Y h:i A', strtotime($ticket_data['created_at'])); ?></small>
                                <?php if (!empty($ticket_data['evidence_file'])): ?>
                                    <div class="mt-3">
                                        <a href="<?php echo BASE_URL; ?>evidence.php?ticket_no=<?php echo rawurlencode($ticket_data['ticket_no']); ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-paperclip" aria-hidden="true"></i> View attached evidence
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white"><h5 class="mb-0">Activity Timeline</h5></div>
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
                                            <small class="text-muted"><?php echo date('M d, h:i A', strtotime($log['created_at'])); ?></small>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>
</div>
<?php include '../includes/footer.php'; ?>