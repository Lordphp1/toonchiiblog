<?php
require_once __DIR__ . '/../config/auth.php';
requireLogin();

$db = getDB();
$error = '';
$success = '';

// Handle file upload
if (isset($_POST['upload_banners']) && isset($_FILES['banner_files']) && !empty($_FILES['banner_files']['name'][0])) {
    $uploadDir = __DIR__ . '/../uploads/banners/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $uploadedFiles = [];
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    foreach ($_FILES['banner_files']['name'] as $key => $name) {
        if ($_FILES['banner_files']['error'][$key] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES['banner_files']['tmp_name'][$key];
            $fileSize = $_FILES['banner_files']['size'][$key];
            $fileType = $_FILES['banner_files']['type'][$key];
            
            if (!in_array($fileType, $allowedTypes)) {
                $error = 'Invalid file type. Only JPEG, PNG, GIF, and WebP images are allowed.';
                continue;
            }
            
            if ($fileSize > $maxSize) {
                $error = 'File size too large. Maximum size is 5MB.';
                continue;
            }
            
            $extension = pathinfo($name, PATHINFO_EXTENSION);
            $newFileName = 'banner_' . time() . '_' . uniqid() . '.' . $extension;
            $destination = $uploadDir . $newFileName;
            
            if (move_uploaded_file($tmpName, $destination)) {
                $uploadedFiles[] = 'uploads/banners/' . $newFileName;
            }
        }
    }
    
    if (!empty($uploadedFiles)) {
        // Get existing banners
        $existingBanners = getSetting('banner_ads', '');
        $bannerArray = !empty($existingBanners) ? json_decode($existingBanners, true) : [];
        if (!is_array($bannerArray)) {
            $bannerArray = [];
        }
        
        // Add new files
        $bannerArray = array_merge($bannerArray, $uploadedFiles);
        setSetting('banner_ads', json_encode($bannerArray));
        $success = count($uploadedFiles) . ' banner(s) uploaded successfully!';
    }
}

// Handle delete banner
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $fileToDelete = $_GET['delete'];
    $filePath = __DIR__ . '/../' . $fileToDelete;
    
    if (file_exists($filePath) && strpos($fileToDelete, 'uploads/banners/') === 0) {
        unlink($filePath);
        
        // Remove from settings
        $existingBanners = getSetting('banner_ads', '');
        $bannerArray = !empty($existingBanners) ? json_decode($existingBanners, true) : [];
        if (is_array($bannerArray)) {
            $bannerArray = array_filter($bannerArray, function($banner) use ($fileToDelete) {
                return $banner !== $fileToDelete;
            });
            setSetting('banner_ads', json_encode(array_values($bannerArray)));
        }
        $success = 'Banner deleted successfully!';
        header('Location: banners.php?deleted=1');
        exit;
    } else {
        $error = 'Banner not found or invalid path.';
    }
}

// Get current banners
$banner_ads_json = getSetting('banner_ads', '');
$banner_ads = !empty($banner_ads_json) ? json_decode($banner_ads_json, true) : [];
if (!is_array($banner_ads)) {
    $banner_ads = [];
}

// Filter out non-existent files
$banner_ads = array_filter($banner_ads, function($banner) {
    return !empty($banner) && file_exists(__DIR__ . '/../' . $banner);
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banner Management - Toonchii Blog Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>Banner Management</h1>
                <a href="settings.php" class="btn btn-secondary">Back to Settings</a>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <?php if (isset($_GET['deleted'])): ?>
                <div class="alert alert-success">Banner deleted successfully!</div>
            <?php endif; ?>
            
            <div class="content-section">
                <h2>Upload New Banners</h2>
                <form method="POST" enctype="multipart/form-data" class="banner-upload-form">
                    <div class="form-group">
                        <label for="banner_files">Select Banner Images</label>
                        <input type="file" id="banner_files" name="banner_files[]" multiple accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" required>
                        <small>Select multiple images (JPEG, PNG, GIF, WebP). Maximum file size: 5MB per image. Each image will be a slide in the banner slider.</small>
                    </div>
                    <div class="form-actions">
                        <button type="submit" name="upload_banners" class="btn btn-primary">Upload Banners</button>
                    </div>
                </form>
            </div>
            
            <div class="content-section">
                <h2>All Banners (<?php echo count($banner_ads); ?>)</h2>
                
                <?php if (empty($banner_ads)): ?>
                    <p style="color: var(--text-light); padding: 2rem; text-align: center;">No banners uploaded yet. Upload images above to create your banner slider.</p>
                <?php else: ?>
                    <div class="banner-grid">
                        <?php foreach ($banner_ads as $index => $banner): ?>
                            <?php if (!empty($banner) && file_exists(__DIR__ . '/../' . $banner)): ?>
                                <div class="banner-item">
                                    <div class="banner-image-wrapper">
                                        <img src="<?php echo htmlspecialchars(SITE_URL . '/' . $banner); ?>" alt="Banner <?php echo $index + 1; ?>">
                                    </div>
                                    <div class="banner-info">
                                        <span class="banner-number">Slide <?php echo $index + 1; ?></span>
                                        <span class="banner-filename"><?php echo htmlspecialchars(basename($banner)); ?></span>
                                    </div>
                                    <div class="banner-actions">
                                        <a href="?delete=<?php echo urlencode($banner); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this banner?')">Delete</a>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
    
    <script src="../assets/js/admin.js"></script>
</body>
</html>

