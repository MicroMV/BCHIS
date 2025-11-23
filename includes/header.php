<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
$userRole = $_SESSION['role'] ?? 'User';
$userName = $_SESSION['full_name'] ?? $_SESSION['username'] ?? 'User';
?>

<header class="main-header">
    <link rel="stylesheet" href="css/style.css">
    <div class="header-left">
        <button class="mobile-menu-toggle" aria-label="Toggle menu">☰</button>
        <h2>
            <span class="full-title">Barangay Child Health Information System</span>
            <span class="short-title" style="display: none;">BCHIS</span>
        </h2>

    </div>

    <div class="header-right">
        <div class="user-info">
            <span class="user-icon">👤</span>
            <div class="user-details">
                <p class="user-name"><?php echo htmlspecialchars($userName); ?></p>
                <p class="user-role"><?php echo htmlspecialchars($userRole); ?></p>
            </div>
        </div>
    </div>
</header>