<?php
require_once __DIR__ . '/config/database.php';

$db = getDB();
$site_name = getSetting('site_name', 'Toonchii Blog');
$site_logo = getSetting('site_logo', '');
$adsense_code = getSetting('adsense_code', '');
$banner_ads_json = getSetting('banner_ads', '');

// Parse banner ads (JSON array of file paths)
$banner_slides = [];
if (!empty($banner_ads_json)) {
    $banner_array = json_decode($banner_ads_json, true);
    if (is_array($banner_array)) {
        $banner_slides = array_filter($banner_array, function($banner) {
            return !empty($banner) && file_exists(__DIR__ . '/' . $banner);
        });
    }
}

// Get all published posts for newspaper layout
$allPosts = $db->query("SELECT p.*, c.name as category_name, c.slug as category_slug FROM posts p LEFT JOIN categories c ON p.category_id = c.id WHERE p.status = 'published' ORDER BY p.created_at DESC")->fetchAll();

// Get categories
$categories = $db->query("SELECT c.*, (SELECT COUNT(*) FROM posts WHERE category_id = c.id AND status = 'published') as post_count FROM categories c HAVING post_count > 0 ORDER BY c.name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($site_name); ?></title>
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
            <?php if (!empty($banner_slides)): ?>
                <section class="banner-slider-section">
                    <div class="banner-slider">
                        <div class="slider-container">
                            <?php foreach ($banner_slides as $index => $banner): ?>
                                <div class="slider-slide <?php echo $index === 0 ? 'active' : ''; ?>">
                                    <div class="slide-content">
                                        <img src="<?php echo htmlspecialchars(SITE_URL . '/' . $banner); ?>" alt="Banner <?php echo $index + 1; ?>" style="max-width: 100%; height: auto; border-radius: 8px;">
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?php if (count($banner_slides) > 1): ?>
                            <button class="slider-btn slider-prev" aria-label="Previous slide">‹</button>
                            <button class="slider-btn slider-next" aria-label="Next slide">›</button>
                            <div class="slider-dots">
                                <?php foreach ($banner_slides as $index => $slide): ?>
                                    <button class="slider-dot <?php echo $index === 0 ? 'active' : ''; ?>" data-slide="<?php echo $index; ?>" aria-label="Go to slide <?php echo $index + 1; ?>"></button>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>
            <?php endif; ?>

            <?php if (empty($allPosts)): ?>
                <div class="no-posts">
                    <h1>Welcome to <?php echo htmlspecialchars($site_name); ?>!</h1>
                    <p>No posts yet. Check back soon!</p>
                </div>
            <?php else: ?>
                <section class="newspaper-layout">
                    <?php 
                    // First post - large featured
                    if (!empty($allPosts[0])): 
                        $featuredPost = $allPosts[0];
                    ?>
                        <article class="newspaper-post newspaper-featured">
                            <?php if ($featuredPost['featured_image']): ?>
                                <div class="post-image">
                                    <a href="post.php?slug=<?php echo htmlspecialchars($featuredPost['slug']); ?>">
                                        <img src="<?php echo htmlspecialchars($featuredPost['featured_image']); ?>" alt="<?php echo htmlspecialchars($featuredPost['title']); ?>">
                                    </a>
                                </div>
                            <?php endif; ?>
                            <div class="post-content">
                                <?php if ($featuredPost['category_name']): ?>
                                    <span class="post-category"><?php echo htmlspecialchars($featuredPost['category_name']); ?></span>
                                <?php endif; ?>
                                <h2><a href="post.php?slug=<?php echo htmlspecialchars($featuredPost['slug']); ?>"><?php echo htmlspecialchars($featuredPost['title']); ?></a></h2>
                                <?php if ($featuredPost['excerpt']): ?>
                                    <p class="post-excerpt"><?php echo htmlspecialchars($featuredPost['excerpt']); ?></p>
                                <?php endif; ?>
                                <div class="post-meta">
                                    <span><?php echo date('F j, Y', strtotime($featuredPost['created_at'])); ?></span>
                                    <span>•</span>
                                    <span><?php echo number_format($featuredPost['views']); ?> views</span>
                                </div>
                            </div>
                        </article>
                    <?php endif; ?>

                    <div class="newspaper-grid">
                        <?php foreach (array_slice($allPosts, 1) as $post): ?>
                            <article class="newspaper-post">
                                <?php if ($post['featured_image']): ?>
                                    <div class="post-image">
                                        <a href="post.php?slug=<?php echo htmlspecialchars($post['slug']); ?>">
                                            <img src="<?php echo htmlspecialchars($post['featured_image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
                                        </a>
                                    </div>
                                <?php endif; ?>
                                <div class="post-content">
                                    <?php if ($post['category_name']): ?>
                                        <span class="post-category"><?php echo htmlspecialchars($post['category_name']); ?></span>
                                    <?php endif; ?>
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

