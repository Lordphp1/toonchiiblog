<?php
require_once __DIR__ . '/../config/auth.php';
requireLogin();

$db = getDB();
$error = '';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: categories.php');
    exit;
}

$id = (int)$_GET['id'];

// Get category
$stmt = $db->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$id]);
$category = $stmt->fetch();

if (!$category) {
    header('Location: categories.php');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    
    if (empty($name)) {
        $error = 'Category name is required';
    } else {
        // Generate slug if name changed
        $slug = $category['slug'];
        if ($name !== $category['name']) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
            $originalSlug = $slug;
            $counter = 1;
            
            while ($db->query("SELECT id FROM categories WHERE slug = '$slug' AND id != $id")->fetch()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }
        }
        
        $stmt = $db->prepare("UPDATE categories SET name = ?, slug = ?, description = ? WHERE id = ?");
        if ($stmt->execute([$name, $slug, $description, $id])) {
            header('Location: categories.php?updated=1');
            exit;
        } else {
            $error = 'Failed to update category';
        }
    }
    
    // Reload category data
    $stmt = $db->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    $category = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category - Toonchii Blog Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-container">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="page-header">
                <h1>Edit Category</h1>
                <a href="categories.php" class="btn btn-secondary">Back to Categories</a>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="POST" class="category-form">
                <div class="form-group">
                    <label for="name">Category Name *</label>
                    <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($category['name']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <input type="text" id="description" name="description" value="<?php echo htmlspecialchars($category['description'] ?? ''); ?>">
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Category</button>
                    <a href="categories.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </main>
    </div>
    
    <script src="../assets/js/admin.js"></script>
</body>
</html>

