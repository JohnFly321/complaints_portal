<?php
$current_page = basename($_SERVER['PHP_SELF']);
$role = $_SESSION['role'] ?? 'student';
?>
<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-white sidebar collapse border-end" style="height: calc(100vh - 56px); position: sticky; top: 56px; overflow-y: auto;">
    <div class="position-sticky pt-3">
        <div class="px-3 mb-3">
            <h6 class="text-muted text-uppercase small mb-1">
                <?php echo $role == 'student' ? 'Student Panel' : 'Admin Panel'; ?>
            </h6>
            <p class="mb-0 fw-bold"><?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
            <small class="text-muted"><?php echo htmlspecialchars($_SESSION['matric_no']); ?></small>
        </div>
        <ul class="nav flex-column px-2">
            <?php if ($role == 'student'): ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>student/dashboard.php">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'new_ticket.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>student/new_ticket.php">
                        <i class="bi bi-plus-circle me-2"></i> New Complaint
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'track.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>student/track.php">
                        <i class="bi bi-search me-2"></i> Track Ticket
                    </a>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/dashboard.php">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'tickets.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/tickets.php">
                        <i class="bi bi-ticket-detailed me-2"></i> All Tickets
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'reports.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/reports.php">
                        <i class="bi bi-bar-chart me-2"></i> Reports
                    </a>
                </li>
            <?php endif; ?>
            
            <li class="nav-item mt-3 border-top pt-2 px-2">
                <a class="nav-link text-danger" href="<?php echo BASE_URL; ?>logout.php">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </a>
            </li>
        </ul>
    </div>
</nav>