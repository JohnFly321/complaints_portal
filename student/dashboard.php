<?php
require_once '../config/constants.php';
require_once '../config/Database.php';
require_once '../classes/Auth.php';
require_once '../classes/Ticket.php';

$db = new Database(); $conn = $db->getConnection();
$auth = new Auth($conn); $auth->checkRole(['student']);

$ticket = new Ticket($conn);
$stats = $ticket->getStats($_SESSION['user_id'], 'student');
$tickets = $ticket->getTicketsByUser($_SESSION['user_id']);

$page_title = "Student Dashboard";
include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between align-items-center pt-3 pb-4 mb-2">
                <div>
                    <h1 class="h3 fw-bold mb-1">Dashboard</h1>
                    <p class="text-muted mb-0 small">Welcome back, <?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
                </div>
                <a href="new_ticket.php" class="btn btn-primary btn-sm d-flex align-items-center gap-2">
                    <i class="bi bi-plus-lg"></i> New Complaint
                </a>
            </div>

            <div class="row g-4 mb-4">
                <?php
                $cards = [
                    ['Total Tickets', $stats['total'], 'bi-ticket-detailed-fill', '#4f46e5', 'bg-primary-subtle', 'text-primary'],
                    ['Pending', $stats['pending'], 'bi-hourglass-split', '#f59e0b', 'bg-warning-subtle', 'text-warning'],
                    ['In Progress', $stats['progress'], 'bi-gear-wide-connected', '#0ea5e9', 'bg-info-subtle', 'text-info'],
                    ['Resolved', $stats['resolved'], 'bi-check-circle-fill', '#10b981', 'bg-success-subtle', 'text-success']
                ];
                foreach ($cards as $card): ?>
                <div class="col-sm-6 col-xl-3">
                    <div class="card stat-card h-100">
                        <div class="card-body d-flex align-items-center p-4">
                            <div class="stat-icon-wrapper <?php echo $card[4]; ?> <?php echo $card[5]; ?> me-3">
                                <i class="bi <?php echo $card[2]; ?>"></i>
                            </div>
                            <div>
                                <h6 class="text-muted mb-1 small text-uppercase fw-semibold"><?php echo $card[0]; ?></h6>
                                <h2 class="mb-0 fw-bold" style="color: <?php echo $card[3]; ?>"><?php echo $card[1]; ?></h2>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="card custom-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Recent Complaints</h5>
                    <a href="track.php" class="btn btn-sm btn-outline-primary">Track Ticket</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead>
                                <tr><th>Ticket ID</th><th>Category</th><th>Subject</th><th>Date</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                                <?php if (empty($tickets)): ?>
                                    <tr><td colspan="5" class="text-center py-5 text-muted">No complaints found. <a href="new_ticket.php" class="text-primary">Lodge one now.</a></td></tr>
                                <?php else: foreach ($tickets as $t): 
                                    $status_class = 'secondary';
                                    if ($t['status'] == 'Pending') $status_class = 'warning';
                                    elseif (in_array($t['status'], ['Under Review', 'In Progress'])) $status_class = 'info';
                                    elseif ($t['status'] == 'Resolved') $status_class = 'success';
                                ?>
                                    <tr>
                                        <td><code class="bg-light px-2 py-1 rounded text-primary"><?php echo $t['ticket_no']; ?></code></td>
                                        <td><?php echo htmlspecialchars($t['category_name']); ?></td>
                                        <td class="fw-medium"><?php echo htmlspecialchars($t['subject']); ?></td>
                                        <td class="text-muted small"><?php echo date('M d, Y', strtotime($t['created_at'])); ?></td>
                                        <td><span class="badge bg-<?php echo $status_class; ?> bg-opacity-10 text-<?php echo $status_class; ?>"><?php echo $t['status']; ?></span></td>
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