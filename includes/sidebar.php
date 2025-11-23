<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div class="sidebar-header">
        <h1>BCHIS</h1>
        <p>Health Center Portal</p>
    </div>
    
    <ul class="sidebar-nav">
        <li>
            <a href="dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                <i>📊</i> Dashboard
            </a>
        </li>
        <li>
            <a href="children.php" class="<?php echo $current_page == 'children.php' ? 'active' : ''; ?>">
                <i>👶</i> Children Records
            </a>
        </li>
        <li>
            <a href="immunization_schedule.php" class="<?php echo $current_page == 'immunization_schedule.php' ? 'active' : ''; ?>">
                <i>💉</i> Immunization Schedule
            </a>
        </li>
        <li>
            <a href="growth_monitoring.php" class="<?php echo $current_page == 'growth_monitoring.php' ? 'active' : ''; ?>">
                <i>📈</i> Growth Monitoring
            </a>
        </li>
        <li>
            <a href="consultations.php" class="<?php echo $current_page == 'consultations.php' ? 'active' : ''; ?>">
                <i>🏥</i> Consultations
            </a>
        </li>
        <li>
            <a href="reports.php" class="<?php echo $current_page == 'reports.php' ? 'active' : ''; ?>">
                <i>📄</i> Reports
            </a>
        </li>
        <?php if ($_SESSION['role'] == 'admin'): ?>
        <li>
            <a href="users.php" class="<?php echo $current_page == 'users.php' ? 'active' : ''; ?>">
                <i>👥</i> User Management
            </a>
        </li>
        <?php endif; ?>
        <li>
            <a href="logout.php" class="<?php echo $current_page == 'logout.php' ? 'active' : ''; ?>">
                <i>❌</i> Log Out
            </a>
        </li>
    </ul>
</aside>
