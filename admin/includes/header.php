<?php
$admin = getCurrentAdmin();
?>
<header class="admin-header">
    <div class="header-content">
        <div class="header-left">
            <h2>Toonchii Blog Admin</h2>
        </div>
        <div class="header-right">
            <span class="admin-name"><?php echo htmlspecialchars($admin['username']); ?></span>
            <a href="logout.php" class="btn btn-sm btn-secondary">Logout</a>
        </div>
    </div>
</header>

