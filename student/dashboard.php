<?php
require_once '../config/constants.php';
require_once '../config/Database.php';
require_once '../classes/Auth.php';
require_once '../classes/Ticket.php';

$db = new Database();
$conn = $db->getConnection();
$auth = new Auth($conn);
$auth->checkRole(['student']);

$ticket = new Ticket($conn);
$stats = $ticket->getStats($_SESSION['user_id'], 'student');
$tickets = $ticket->getTicketsByUser($_SESSION['user_id']);
$categories = $ticket->getCategories();
$logs_by_ticket = [];
foreach ($ticket->getTicketLogsByUser($_SESSION['user_id']) as $log) {
    $log['message'] = html_entity_decode(strip_tags($log['message']), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $logs_by_ticket[$log['ticket_id']][] = $log;
}

$page_title = "Student Dashboard";
include '../includes/header.php';
?>

<div class="container-fluid dashboard-shell">
    <div class="row">
        <?php include '../includes/sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-3 px-md-4 py-4 dashboard-page">
            <header class="dashboard-heading">
                <div>
                    <p class="eyebrow mb-2">STUDENT PORTAL</p>
                    <h1 class="h2 fw-bold mb-1">Your complaints</h1>
                    <p class="text-secondary mb-0">Welcome back, <?php echo htmlspecialchars($_SESSION['full_name']); ?>. Here’s the latest on your requests.</p>
                </div>
                <a href="new_ticket.php" class="btn btn-primary dashboard-primary-action">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                    <span>New complaint</span>
                </a>
            </header>

            <section class="row g-3 dashboard-stats" aria-label="Complaint overview">
                <?php
                $cards = [
                    ['All complaints', $stats['total'], 'bi-inbox', 'all', 'Every request you have submitted'],
                    ['Pending', $stats['pending'], 'bi-hourglass-split', 'pending', 'Waiting for an initial review'],
                    ['In progress', $stats['progress'], 'bi-arrow-repeat', 'progress', 'Under review or being handled'],
                    ['Resolved', $stats['resolved'], 'bi-check2-circle', 'resolved', 'Completed requests']
                ];
                foreach ($cards as $card):
                ?>
                    <div class="col-6 col-xl-3">
                        <button type="button" class="stat-filter-card" data-status-filter="<?php echo $card[3]; ?>" aria-pressed="false">
                            <span class="stat-card-top">
                                <span class="stat-label"><?php echo htmlspecialchars($card[0]); ?></span>
                                <i class="bi <?php echo $card[2]; ?>" aria-hidden="true"></i>
                            </span>
                            <span class="stat-count" data-stat-count="<?php echo $card[3]; ?>"><?php echo (int) $card[1]; ?></span>
                            <span class="stat-context"><?php echo htmlspecialchars($card[4]); ?></span>
                        </button>
                    </div>
                <?php endforeach; ?>
            </section>

            <section class="complaints-panel" aria-labelledby="complaints-heading">
                <div class="complaints-panel-heading">
                    <div>
                        <p class="eyebrow mb-1">YOUR ACTIVITY</p>
                        <h2 id="complaints-heading" class="h5 fw-bold mb-0">Recent complaints</h2>
                    </div>
                    <button type="button" data-demo-toggle class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-eye me-1" aria-hidden="true"></i>
                        <span>View sample tickets</span>
                    </button>
                </div>

                <div class="filter-toolbar">
                    <label class="filter-search">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <span class="visually-hidden">Search complaints</span>
                        <input type="search" id="complaint-search" class="form-control" placeholder="Search ID, subject or category">
                    </label>
                    <label class="filter-select">
                        <span class="visually-hidden">Filter by category</span>
                        <select id="category-filter" class="form-select">
                            <option value="">All categories</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label class="filter-select">
                        <span class="visually-hidden">Filter by status</span>
                        <select id="status-filter" class="form-select">
                            <option value="">All statuses</option>
                            <option value="Pending">Pending</option>
                            <option value="Under Review">Under Review</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Resolved">Resolved</option>
                            <option value="Closed">Closed</option>
                        </select>
                    </label>
                </div>

                <div id="empty-guide" class="empty-guide"<?php echo empty($tickets) ? '' : ' hidden'; ?>>
                    <span class="empty-guide-icon"><i class="bi bi-inbox" aria-hidden="true"></i></span>
                    <h3 class="h5 fw-bold">Your requests will show up here</h3>
                    <p class="text-secondary">Lodge a complaint with its category and details. We’ll assign a ticket ID so you can follow status updates and replies here.</p>
                    <a href="new_ticket.php" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Lodge your first complaint
                    </a>
                    <div class="mt-2">
                        <button type="button" data-demo-toggle class="btn btn-outline-primary btn-sm">Explore sample tickets</button>
                    </div>
                    <p class="empty-guide-note mb-0">Just exploring? View realistic sample tickets and their activity timelines.</p>
                </div>

                <div class="table-responsive complaint-table-wrap"<?php echo empty($tickets) ? ' hidden' : ''; ?>>
                    <table class="table complaint-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Ticket</th>
                                <th scope="col">Category</th>
                                <th scope="col">Subject</th>
                                <th scope="col">Priority</th>
                                <th scope="col">Submitted</th>
                                <th scope="col">Status</th>
                                <th scope="col">Latest update</th>
                                <th scope="col" aria-label="Details"></th>
                            </tr>
                        </thead>
                        <tbody id="complaint-rows">
                            <?php foreach ($tickets as $t):
                                $status = $t['status'];
                                if (in_array($status, ['Under Review', 'In Progress'], true)) {
                                    $status_icon = 'bi-arrow-repeat';
                                    $status_tone = 'progress';
                                } elseif ($status === 'Resolved') {
                                    $status_icon = 'bi-check2-circle';
                                    $status_tone = 'resolved';
                                } elseif ($status === 'Pending') {
                                    $status_icon = 'bi-hourglass-split';
                                    $status_tone = 'pending';
                                } else {
                                    $status_icon = 'bi-check2';
                                    $status_tone = 'closed';
                                }
                                $ticket_timeline = $logs_by_ticket[$t['id']] ?? [];
                                $latest_log = $ticket_timeline ? $ticket_timeline[count($ticket_timeline) - 1] : null;
                                $timeline_json = json_encode($ticket_timeline, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE);
                                if ($latest_log && $latest_log['action_type'] === 'reply') {
                                    $latest_update_label = $latest_log['role'] === 'admin' ? 'Admin response' : ($latest_log['role'] === 'staff' ? 'Staff response' : 'Your response');
                                } elseif ($latest_log && $latest_log['action_type'] === 'status_change') {
                                    $latest_update_label = 'Status update';
                                } elseif ($latest_log && $latest_log['action_type'] === 'routed') {
                                    $latest_update_label = 'Routed for review';
                                } elseif ($latest_log) {
                                    $latest_update_label = 'Complaint submitted';
                                }
                            ?>
                                <tr class="complaint-row"
                                    data-ticket="<?php echo htmlspecialchars($t['ticket_no'], ENT_QUOTES, 'UTF-8'); ?>"
                                    data-category="<?php echo htmlspecialchars($t['category_name'], ENT_QUOTES, 'UTF-8'); ?>"
                                    data-subject="<?php echo htmlspecialchars($t['subject'], ENT_QUOTES, 'UTF-8'); ?>"
                                    data-description="<?php echo htmlspecialchars($t['description'], ENT_QUOTES, 'UTF-8'); ?>"
                                    data-priority="<?php echo htmlspecialchars($t['priority'], ENT_QUOTES, 'UTF-8'); ?>"
                                    data-status="<?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>"
                                    data-date="<?php echo htmlspecialchars($t['created_at'], ENT_QUOTES, 'UTF-8'); ?>"
                                    data-updated="<?php echo htmlspecialchars($t['updated_at'], ENT_QUOTES, 'UTF-8'); ?>"
                                    data-evidence-url="<?php echo !empty($t['evidence_file']) ? htmlspecialchars(BASE_URL . 'evidence.php?ticket_no=' . rawurlencode($t['ticket_no']), ENT_QUOTES, 'UTF-8') : ''; ?>"
                                    data-timeline="<?php echo htmlspecialchars($timeline_json, ENT_QUOTES, 'UTF-8'); ?>">
                                    <td><span class="ticket-id"><?php echo htmlspecialchars($t['ticket_no']); ?></span></td>
                                    <td><?php echo htmlspecialchars($t['category_name']); ?></td>
                                    <td class="complaint-subject"><?php echo htmlspecialchars($t['subject']); ?></td>
                                    <td><span class="priority-label priority-<?php echo strtolower(htmlspecialchars($t['priority'])); ?>"><?php echo htmlspecialchars($t['priority']); ?></span></td>
                                    <td class="text-secondary"><?php echo date('M j, Y', strtotime($t['created_at'])); ?></td>
                                    <td><span class="status-badge status-<?php echo $status_tone; ?>"><i class="bi <?php echo $status_icon; ?>" aria-hidden="true"></i><?php echo htmlspecialchars($status); ?></span></td>
                                    <td class="latest-update">
                                        <?php if ($latest_log): ?>
                                            <span class="latest-update-label"><?php echo htmlspecialchars($latest_update_label); ?></span>
                                            <span class="latest-update-text"><?php echo htmlspecialchars($latest_log['message']); ?></span>
                                        <?php else: ?>
                                            <span class="text-secondary">No updates yet</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><button type="button" class="btn btn-link btn-sm ticket-detail-trigger">View timeline</button></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <p id="no-results" class="no-results mb-0" hidden>No complaints match those filters. Try changing your search or filters.</p>
                <p class="demo-disclaimer mb-0" id="demo-disclaimer" hidden>Sample tickets are for demonstration only. They are not saved to your account.</p>
            </section>
        </main>
    </div>
</div>

<dialog id="ticket-detail-dialog" class="ticket-detail-dialog" aria-labelledby="ticket-detail-title">
    <div class="ticket-detail-header">
        <div>
            <p class="eyebrow mb-1" id="ticket-detail-number"></p>
            <h2 class="h5 fw-bold mb-0" id="ticket-detail-title"></h2>
        </div>
        <button type="button" class="btn-close" id="close-ticket-detail" aria-label="Close details"></button>
    </div>
    <div class="ticket-detail-content">
        <div class="ticket-detail-meta" id="ticket-detail-meta"></div>
        <p id="ticket-detail-evidence" class="ticket-detail-evidence" hidden></p>
        <p id="ticket-detail-description" class="ticket-detail-description"></p>
        <h3 class="h6 fw-bold">Activity timeline</h3>
        <ol id="ticket-detail-timeline" class="ticket-timeline"></ol>
    </div>
</dialog>

<script src="<?php echo BASE_URL; ?>assets/js/student-dashboard.js" defer></script>
<?php include '../includes/footer.php'; ?>
