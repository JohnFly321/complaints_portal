<?php
require_once '../config/constants.php';
require_once '../config/Database.php';
require_once '../classes/Auth.php';
require_once '../classes/Ticket.php';

$db = new Database(); $conn = $db->getConnection();
$auth = new Auth($conn); $auth->checkRole(['admin', 'staff']);

$ticket = new Ticket($conn);
$stats = $ticket->getStats($_SESSION['user_id'], 'admin');
$recent_tickets = $ticket->getAllTickets(); // Gets latest 10 or all

$page_title = "Admin Dashboard";
include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Admin Dashboard</h1>
                <a href="tickets.php" class="btn btn-primary btn-sm"><i class="bi bi-list-ul"></i> View All Tickets</a>
            </div>

            <div class="row g-3 mb-4">
                <?php
                $cards = [
                    ['Total Tickets', $stats['total'], 'bi-ticket-detailed', 'primary'],
                    ['Pending Review', $stats['pending'], 'bi-hourglass-split', 'warning'],
                    ['In Progress', $stats['progress'], 'bi-gear-wide-connected', 'info'],
                    ['Resolved', $stats['resolved'], 'bi-check-circle', 'success']
                ];
                foreach ($cards as $card): ?>
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 bg-<?php echo $card[3]; ?> bg-opacity-10 p-3 rounded">
                                    <i class="bi <?php echo $card[2]; ?> text-<?php echo $card[3]; ?> fs-4"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="text-muted mb-0"><?php echo $card[0]; ?></h6>
                                    <h3 class="mb-0 mt-1"><?php echo $card[1]; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3"><h5 class="mb-0">Recent Institutional Complaints</h5></div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr><th>Ticket ID</th><th>Student</th><th>Category</th><th>Subject</th><th>Date</th><th>Status</th><th>Action</th></tr>
                            </thead>
                            <tbody>
                                <?php if (empty($recent_tickets)): ?>
                                    <tr><td colspan="7" class="text-center py-4 text-muted">No complaints found.</td></tr>
                                <?php else: foreach (array_slice($recent_tickets, 0, 10) as $t): 
                                    $status_class = 'secondary';
                                    if ($t['status'] == 'Pending') $status_class = 'warning';
                                    elseif (in_array($t['status'], ['Under Review', 'In Progress'])) $status_class = 'info';
                                    elseif ($t['status'] == 'Resolved') $status_class = 'success';
                                ?>
                                    <tr>
                                        <td><code><?php echo $t['ticket_no']; ?></code></td>
                                        <td><?php echo $t['is_anonymous'] ? '<em>Anonymous</em>' : htmlspecialchars($t['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($t['category_name']); ?></td>
                                        <td><?php echo htmlspecialchars($t['subject']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($t['created_at'])); ?></td>
                                        <td><span class="badge bg-<?php echo $status_class; ?>"><?php echo $t['status']; ?></span></td>
                                        <td><a href="view_ticket.php?ticket_no=<?php echo $t['ticket_no']; ?>" class="btn btn-sm btn-outline-primary">View</a></td>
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