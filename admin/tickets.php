<?php
require_once '../config/constants.php';
require_once '../config/Database.php';
require_once '../classes/Auth.php';
require_once '../classes/Ticket.php';

$db = new Database(); $conn = $db->getConnection();
$auth = new Auth($conn); $auth->checkRole(['admin', 'staff']);

$ticket = new Ticket($conn);
$filter = $_GET['status'] ?? null;
$all_tickets = $ticket->getAllTickets($filter);

$page_title = "Manage Tickets";
include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">All Complaints</h1>
            </div>

            <!-- Filter Form -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body py-3">
                    <form method="GET" class="row g-2 align-items-center">
                        <div class="col-auto">
                            <label class="col-form-label fw-bold">Filter by Status:</label>
                        </div>
                        <div class="col-auto">
                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">All Statuses</option>
                                <option value="Pending" <?php echo $filter == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="Under Review" <?php echo $filter == 'Under Review' ? 'selected' : ''; ?>>Under Review</option>
                                <option value="In Progress" <?php echo $filter == 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
                                <option value="Resolved" <?php echo $filter == 'Resolved' ? 'selected' : ''; ?>>Resolved</option>
                                <option value="Closed" <?php echo $filter == 'Closed' ? 'selected' : ''; ?>>Closed</option>
                            </select>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr><th>Ticket ID</th><th>Student</th><th>Category</th><th>Priority</th><th>Subject</th><th>Date</th><th>Status</th><th>Action</th></tr>
                            </thead>
                            <tbody>
                                <?php if (empty($all_tickets)): ?>
                                    <tr><td colspan="8" class="text-center py-4 text-muted">No tickets match your filter.</td></tr>
                                <?php else: foreach ($all_tickets as $t): 
                                    $status_class = 'secondary';
                                    if ($t['status'] == 'Pending') $status_class = 'warning';
                                    elseif (in_array($t['status'], ['Under Review', 'In Progress'])) $status_class = 'info';
                                    elseif ($t['status'] == 'Resolved') $status_class = 'success';
                                    
                                    $priority_class = 'secondary';
                                    if ($t['priority'] == 'High') $priority_class = 'danger';
                                    elseif ($t['priority'] == 'Medium') $priority_class = 'warning text-dark';
                                ?>
                                    <tr>
                                        <td><code><?php echo $t['ticket_no']; ?></code></td>
                                        <td><?php echo $t['is_anonymous'] ? '<em>Anonymous</em>' : htmlspecialchars($t['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($t['category_name']); ?></td>
                                        <td><span class="badge bg-<?php echo $priority_class; ?>"><?php echo $t['priority']; ?></span></td>
                                        <td><?php echo htmlspecialchars($t['subject']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($t['created_at'])); ?></td>
                                        <td><span class="badge bg-<?php echo $status_class; ?>"><?php echo $t['status']; ?></span></td>
                                        <td><a href="view_ticket.php?ticket_no=<?php echo $t['ticket_no']; ?>" class="btn btn-sm btn-outline-primary">Manage</a></td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
<?php include '../includes/footer.php'; ?>