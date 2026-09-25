<?php
require_once '../config/constants.php';
require_once '../config/Database.php';
require_once '../classes/Auth.php';
require_once '../classes/Ticket.php';

$db = new Database(); $conn = $db->getConnection();
$auth = new Auth($conn); $auth->checkRole(['admin', 'staff']);

$ticket = new Ticket($conn);
$catData = $ticket->getTicketsByCategory();
$statusData = $ticket->getTicketsByStatus();

// Prepare data for Chart.js
$catLabels = json_encode(array_column($catData, 'name'));
$catCounts = json_encode(array_column($catData, 'total'));

$statusLabels = json_encode(array_column($statusData, 'status'));
$statusCounts = json_encode(array_column($statusData, 'total'));

$page_title = "Reports & Analytics";
include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Reports & Analytics</h1>
            </div>

            <div class="row g-4">
                <!-- Category Chart -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white"><h5 class="mb-0">Complaints by Category</h5></div>
                        <div class="card-body d-flex justify-content-center align-items-center">
                            <canvas id="categoryChart" style="max-height: 300px;"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Status Chart -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white"><h5 class="mb-0">Complaints by Status</h5></div>
                        <div class="card-body d-flex justify-content-center align-items-center">
                            <canvas id="statusChart" style="max-height: 300px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    // Category Doughnut Chart
    const ctxCat = document.getElementById('categoryChart').getContext('2d');
    new Chart(ctxCat, {
        type: 'doughnut',
        data: {
            labels: <?php echo $catLabels; ?>,
            datasets: [{
                label: 'Tickets',
                data: <?php echo $catCounts; ?>,
                backgroundColor: ['#0d6efd', '#ffc107', '#198754', '#dc3545', '#6c757d', '#0dcaf0'],
                borderWidth: 1
            }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });

    // Status Bar Chart
    const ctxStat = document.getElementById('statusChart').getContext('2d');
    new Chart(ctxStat, {
        type: 'bar',
        data: {
            labels: <?php echo $statusLabels; ?>,
            datasets: [{
                label: 'Number of Tickets',
                data: <?php echo $statusCounts; ?>,
                backgroundColor: '#0d6efd',
                borderRadius: 5
            }]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
    });
</script>

<?php include '../includes/footer.php'; ?>