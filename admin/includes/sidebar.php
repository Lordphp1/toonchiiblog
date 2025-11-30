<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="admin-sidebar">
    <nav class="sidebar-nav">
        <a href="index.php" class="nav-item <?php echo $current_page === 'index.php' ? 'active' : ''; ?>">
            <span class="nav-icon">📊</span>
            <span>Dashboard</span>
        </a>
        <a href="posts.php" class="nav-item <?php echo $current_page === 'posts.php' ? 'active' : ''; ?>">
            <span class="nav-icon">📝</span>
            <span>Posts</span>
        </a>
        <a href="post-new.php" class="nav-item <?php echo $current_page === 'post-new.php' ? 'active' : ''; ?>">
            <span class="nav-icon">➕</span>
            <span>New Post</span>
        </a>
        <a href="categories.php" class="nav-item <?php echo $current_page === 'categories.php' ? 'active' : ''; ?>">
            <span class="nav-icon">📂</span>
            <span>Categories</span>
        </a>
        <a href="banners.php" class="nav-item <?php echo $current_page === 'banners.php' ? 'active' : ''; ?>">
            <span class="nav-icon">🖼️</span>
            <span>Banners</span>
        </a>
        <a href="settings.php" class="nav-item <?php echo $current_page === 'settings.php' ? 'active' : ''; ?>">
            <span class="nav-icon">⚙️</span>
            <span>Settings</span>
        </a>
    </nav>
</aside>

