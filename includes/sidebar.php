<?php
$current_page = basename($_SERVER['PHP_SELF']);
$role = $_SESSION['role'] ?? 'student';
?>
<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-white sidebar collapse border-end" style="height: calc(100vh - 56px); position: sticky; top: 56px; overflow-y: auto;">
    <div class="position-sticky pt-3">
        <div class="sidebar-profile">
            <p class="sidebar-section-label mb-2">
                <?php echo $role == 'student' ? 'Student Panel' : 'Admin Panel'; ?>
            </p>
            <p class="sidebar-profile-name mb-1"><?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
            <p class="sidebar-profile-context mb-3">
                <?php echo htmlspecialchars(ucfirst($role)); ?>
                <?php if (!empty($_SESSION['department'])): ?>
                    <span aria-hidden="true">·</span> <?php echo htmlspecialchars($_SESSION['department']); ?>
                <?php endif; ?>
            </p>
            <p class="sidebar-id-label mb-1"><?php echo $role == 'student' ? 'Student / Matric ID' : 'Account ID'; ?></p>
            <p class="sidebar-id-value mb-0"><?php echo htmlspecialchars($_SESSION['matric_no'] ?? ''); ?></p>
        </div>
        <ul class="nav flex-column px-2">
            <?php if ($role == 'student'): ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>student/dashboard.php">
                        <i class="bi bi-grid-1x2" aria-hidden="true"></i><span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'new_ticket.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>student/new_ticket.php">
                        <i class="bi bi-plus-circle" aria-hidden="true"></i><span>New complaint</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'track.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>student/track.php">
                        <i class="bi bi-search" aria-hidden="true"></i><span>Ticket lookup</span>
                    </a>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/dashboard.php">
                        <i class="bi bi-grid-1x2" aria-hidden="true"></i><span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'tickets.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/tickets.php">
                        <i class="bi bi-ticket-detailed" aria-hidden="true"></i><span>All Tickets</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'reports.php' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>admin/reports.php">
                        <i class="bi bi-bar-chart" aria-hidden="true"></i><span>Reports</span>
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</nav>