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

// Get post
$stmt = $db->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug FROM posts p LEFT JOIN categories c ON p.category_id = c.id WHERE p.slug = ? AND p.status = 'published'");
$stmt->execute([$slug]);
$post = $stmt->fetch();

if (!$post) {
    header('Location: index.php');
    exit;
}

// Increment views
$db->prepare("UPDATE posts SET views = views + 1 WHERE id = ?")->execute([$post['id']]);
$post['views']++;

// Get related posts
$relatedPosts = $db->prepare("SELECT p.*, c.name as category_name FROM posts p LEFT JOIN categories c ON p.category_id = c.id WHERE p.status = 'published' AND p.id != ? AND (p.category_id = ? OR p.category_id IS NULL) ORDER BY p.created_at DESC LIMIT 3");
$relatedPosts->execute([$post['id'], $post['category_id']]);
$relatedPosts = $relatedPosts->fetchAll();

// Get categories
$categories = $db->query("SELECT c.*, (SELECT COUNT(*) FROM posts WHERE category_id = c.id AND status = 'published') as post_count FROM categories c HAVING post_count > 0 ORDER BY c.name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['title']); ?> - <?php echo htmlspecialchars($site_name); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($post['excerpt'] ?? substr(strip_tags($post['content']), 0, 160)); ?>">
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
                        <a href="category.php?slug=<?php echo htmlspecialchars($cat['slug']); ?>"><?php echo htmlspecialchars($cat['name']); ?></a>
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
            <article class="single-post">
                <?php if ($post['featured_image']): ?>
                    <div class="post-featured-image">
                        <img src="<?php echo htmlspecialchars($post['featured_image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
                    </div>
                <?php endif; ?>
                
                <div class="post-header">
                    <?php if ($post['category_name']): ?>
                        <a href="category.php?slug=<?php echo htmlspecialchars($post['category_slug']); ?>" class="post-category"><?php echo htmlspecialchars($post['category_name']); ?></a>
                    <?php endif; ?>
                    <h1><?php echo htmlspecialchars($post['title']); ?></h1>
                    <div class="post-meta">
                        <span><?php echo date('F j, Y', strtotime($post['created_at'])); ?></span>
                        <span>•</span>
                        <span><?php echo number_format($post['views']); ?> views</span>
                    </div>
                </div>
                
                <div class="post-content">
                    <?php echo $post['content']; ?>
                </div>
            </article>

            <?php if (!empty($relatedPosts)): ?>
                <section class="related-posts">
                    <h2>Related Posts</h2>
                    <div class="posts-container">
                        <?php foreach ($relatedPosts as $relatedPost): ?>
                            <article class="post-card">
                                <?php if ($relatedPost['featured_image']): ?>
                                    <div class="post-image">
                                        <a href="post.php?slug=<?php echo htmlspecialchars($relatedPost['slug']); ?>">
                                            <img src="<?php echo htmlspecialchars($relatedPost['featured_image']); ?>" alt="<?php echo htmlspecialchars($relatedPost['title']); ?>">
                                        </a>
                                    </div>
                                <?php endif; ?>
                                <div class="post-content">
                                    <?php if ($relatedPost['category_name']): ?>
                                        <span class="post-category"><?php echo htmlspecialchars($relatedPost['category_name']); ?></span>
                                    <?php endif; ?>
                                    <h3><a href="post.php?slug=<?php echo htmlspecialchars($relatedPost['slug']); ?>"><?php echo htmlspecialchars($relatedPost['title']); ?></a></h3>
                                    <div class="post-meta">
                                        <span><?php echo date('M j, Y', strtotime($relatedPost['created_at'])); ?></span>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>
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

