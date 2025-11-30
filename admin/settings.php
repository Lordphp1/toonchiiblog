<?php
require_once __DIR__ . '/../config/auth.php';
requireLogin();

$db = getDB();
$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
    $site_name = trim($_POST['site_name'] ?? '');
    $site_logo = trim($_POST['site_logo'] ?? '');
    $adsense_code = trim($_POST['adsense_code'] ?? '');
    
    if (empty($site_name)) {
        $error = 'Site name is required';
    } else {
        setSetting('site_name', $site_name);
        setSetting('site_logo', $site_logo);
        setSetting('adsense_code', $adsense_code);
        $success = 'Settings updated successfully!';
    }
}

// Get current settings
$site_name = getSetting('site_name', 'Toonchii Blog');
$site_logo = getSetting('site_logo', '');
$adsense_code = getSetting('adsense_code', '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Toonchii Blog Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>Settings</h1>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <form method="POST" class="settings-form">
                <div class="content-section">
                    <h2>General Settings</h2>
                    
                    <div class="form-group">
                        <label for="site_name">Site Name *</label>
                        <input type="text" id="site_name" name="site_name" required value="<?php echo htmlspecialchars($site_name); ?>">
                        <small>The name of your blog</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="site_logo">Site Logo URL</label>
                        <input type="url" id="site_logo" name="site_logo" value="<?php echo htmlspecialchars($site_logo); ?>" placeholder="https://example.com/logo.png">
                        <small>URL to your site logo image</small>
                        <?php if ($site_logo): ?>
                            <div class="logo-preview">
                                <img src="<?php echo htmlspecialchars($site_logo); ?>" alt="Logo Preview" style="max-width: 200px; margin-top: 10px;">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="content-section">
                    <h2>AdSense Settings</h2>
                    
                    <div class="form-group">
                        <label for="adsense_code">AdSense Code</label>
                        <textarea id="adsense_code" name="adsense_code" rows="10" placeholder="Paste your AdSense code here..."><?php echo htmlspecialchars($adsense_code); ?></textarea>
                        <small>Paste your complete AdSense code (script tags included)</small>
                    </div>
                </div>
                
                <div class="content-section">
                    <h2>Banner Advertisements</h2>
                    <p style="color: var(--text-light); margin-bottom: 1rem;">Manage your banner advertisements from the dedicated <a href="banners.php" style="color: var(--primary-color); text-decoration: none; font-weight: 600;">Banners page</a>.</p>
                    <a href="banners.php" class="btn btn-primary">Manage Banners</a>
                </div>
                
                <div class="form-actions">
                    <input type="hidden" name="save_settings" value="1">
                    <button type="submit" class="btn btn-primary">Save Settings</button>
                </div>
            </form>
        </main>
    </div>
    
    <script src="../assets/js/admin.js"></script>
</body>
</html>

