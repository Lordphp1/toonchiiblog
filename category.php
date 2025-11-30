<?php
require_once __DIR__ . '/config/database.php';

$db = getDB();
$site_name = getSetting('site_name', 'Toonchii Blog');
$site_logo = getSetting('site_logo', '');
$adsense_code = getSetting('adsense_code', '');

if (!isset($_GET['slug'])) {
    header('Location: index.php');
    exit;
}

$slug = $_GET['slug'];

// Get category
$stmt = $db->prepare("SELECT * FROM categories WHERE slug = ?");
$stmt->execute([$slug]);
$category = $stmt->fetch();

if (!$category) {
    header('Location: index.php');
    exit;
}

// Get posts in this category
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 12;
$offset = ($page - 1) * $perPage;

$stmt = $db->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug FROM posts p LEFT JOIN categories c ON p.category_id = c.id WHERE p.category_id = ? AND p.status = 'published' ORDER BY p.created_at DESC LIMIT ? OFFSET ?");
$stmt->execute([$category['id'], $perPage, $offset]);
$posts = $stmt->fetchAll();

$totalPosts = $db->prepare("SELECT COUNT(*) as count FROM posts WHERE category_id = ? AND status = 'published'");
$totalPosts->execute([$category['id']]);
$totalPosts = $totalPosts->fetch()['count'];
$totalPages = ceil($totalPosts / $perPage);

// Get categories
$categories = $db->query("SELECT c.*, (SELECT COUNT(*) FROM posts WHERE category_id = c.id AND status = 'published') as post_count FROM categories c HAVING post_count > 0 ORDER BY c.name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($category['name']); ?> - <?php echo htmlspecialchars($site_name); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <?php if ($adsense_code): ?>
        <?php echo $adsense_code; ?>
    <?php endif; ?>
</head>
<body>
    <header class="site-header">
        <div class="container">
            <div class="header-content">
                <?php if ($site_logo): ?>
                    <a href="index.php" class="logo">
                        <img src="<?php echo htmlspecialchars($site_logo); ?>" alt="<?php echo htmlspecialchars($site_name); ?>">
                    </a>
                <?php else: ?>
                    <a href="index.php" class="logo-text"><?php echo htmlspecialchars($site_name); ?></a>
                <?php endif; ?>
                <nav class="main-nav">
                    <a href="index.php">Home</a>
                    <?php foreach ($categories as $cat): ?>
                        <a href="category.php?slug=<?php echo htmlspecialchars($cat['slug']); ?>" <?php echo $cat['slug'] === $slug ? 'class="active"' : ''; ?>><?php echo htmlspecialchars($cat['name']); ?></a>
                    <?php endforeach; ?>
                </nav>
                <button class="mobile-menu-toggle" aria-label="Toggle menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            <div class="category-header">
                <h1><?php echo htmlspecialchars($category['name']); ?></h1>
                <?php if ($category['description']): ?>
                    <p class="category-description"><?php echo htmlspecialchars($category['description']); ?></p>
                <?php endif; ?>
            </div>

            <?php if (empty($posts)): ?>
                <div class="no-posts">
                    <p>No posts in this category yet.</p>
                </div>
            <?php else: ?>
                <section class="posts-grid">
                    <div class="posts-container">
                        <?php foreach ($posts as $post): ?>
                            <article class="post-card">
                                <?php if ($post['featured_image']): ?>
                                    <div class="post-image">
                                        <a href="post.php?slug=<?php echo htmlspecialchars($post['slug']); ?>">
                                            <img src="<?php echo htmlspecialchars($post['featured_image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
                                        </a>
                                    </div>
                                <?php endif; ?>
                                <div class="post-content">
                                    <span class="post-category"><?php echo htmlspecialchars($category['name']); ?></span>
                                    <h3><a href="post.php?slug=<?php echo htmlspecialchars($post['slug']); ?>"><?php echo htmlspecialchars($post['title']); ?></a></h3>
                                    <?php if ($post['excerpt']): ?>
                                        <p class="post-excerpt"><?php echo htmlspecialchars($post['excerpt']); ?></p>
                                    <?php endif; ?>
                                    <div class="post-meta">
                                        <span><?php echo date('M j, Y', strtotime($post['created_at'])); ?></span>
                                        <span>•</span>
                                        <span><?php echo number_format($post['views']); ?> views</span>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>

                <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="?slug=<?php echo htmlspecialchars($slug); ?>&page=<?php echo $page - 1; ?>" class="btn btn-secondary">Previous</a>
                        <?php endif; ?>
                        <span>Page <?php echo $page; ?> of <?php echo $totalPages; ?></span>
                        <?php if ($page < $totalPages): ?>
                            <a href="?slug=<?php echo htmlspecialchars($slug); ?>&page=<?php echo $page + 1; ?>" class="btn btn-secondary">Next</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($site_name); ?>. All rights reserved.</p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>

