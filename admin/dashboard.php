<?php
// Initialize session to check if admin is logged in
session_start();

// Redirect to login page if session variable is not set or not true
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: index.php");
    exit;
}

// Include database connection
require_once '../db.php';

// Enable foreign keys for SQLite
if (DB_TYPE === 'sqlite') {
    $pdo->exec("PRAGMA foreign_keys = ON;");
}

$success = '';
$error = '';

// Make sure uploads directory exists in root
$uploads_dir = __DIR__ . '/../uploads';
if (!file_exists($uploads_dir)) {
    mkdir($uploads_dir, 0777, true);
}

// Handle Delete Action
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    try {
        // Fetch product image to delete from disk if it exists
        $stmt = $pdo->prepare("SELECT image_url FROM products WHERE id = ?");
        $stmt->execute([$delete_id]);
        $prod = $stmt->fetch();
        if ($prod) {
            $img_path = $prod['image_url'];
            // If the image is stored locally, delete the file
            if (strpos($img_path, 'uploads/') === 0 && file_exists(__DIR__ . '/../' . $img_path)) {
                unlink(__DIR__ . '/../' . $img_path);
            }
            
            // Delete product (cascade deletes gallery_items)
            $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
            $stmt->execute([$delete_id]);
            
            // Explicitly delete gallery items just in case CASCADE isn't supported/enabled
            $stmt = $pdo->prepare("DELETE FROM gallery_items WHERE product_id = ?");
            $stmt->execute([$delete_id]);

            $success = "Product deleted successfully!";
        }
    } catch (PDOException $e) {
        $error = "Error deleting product: " . $e->getMessage();
    }
}

// Handle Add/Edit Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add_product' || $action === 'edit_product') {
        $title = trim($_POST['title']);
        $description = trim($_POST['description']);
        $price = floatval($_POST['price']);
        $category = $_POST['category'];
        $rating = intval($_POST['rating']);
        $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
        
        $image_url = $_POST['existing_image'] ?? '';

        // Handle Image Upload
        if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['product_image']['tmp_name'];
            $file_name = $_FILES['product_image']['name'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (in_array($file_ext, $allowed_exts)) {
                $new_file_name = time() . '_' . uniqid() . '.' . $file_ext;
                $dest_path = $uploads_dir . '/' . $new_file_name;
                
                if (move_uploaded_file($file_tmp, $dest_path)) {
                    // Delete old file if updating
                    if ($action === 'edit_product' && strpos($image_url, 'uploads/') === 0 && file_exists(__DIR__ . '/../' . $image_url)) {
                        unlink(__DIR__ . '/../' . $image_url);
                    }
                    $image_url = 'uploads/' . $new_file_name;
                } else {
                    $error = "Failed to move uploaded file.";
                }
            } else {
                $error = "Invalid file type. Allowed: " . implode(', ', $allowed_exts);
            }
        }

        if (empty($error)) {
            if ($action === 'add_product') {
                if (empty($image_url)) {
                    // Set default placeholder based on category
                    $image_url = ($category === 'Frames') ? 'assets/img/product_frame.png' : 'assets/img/product_mug.png';
                }
                
                try {
                    $stmt = $pdo->prepare("INSERT INTO products (title, description, price, category, rating, image_url) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$title, $description, $price, $category, $rating, $image_url]);
                    $new_prod_id = $pdo->lastInsertId();
                    
                    // Insert into gallery_items
                    $stmt_gal = $pdo->prepare("INSERT INTO gallery_items (product_id, image_url) VALUES (?, ?)");
                    $stmt_gal->execute([$new_prod_id, $image_url]);
                    
                    $success = "Product added successfully!";
                } catch (PDOException $e) {
                    $error = "Error adding product: " . $e->getMessage();
                }
            } elseif ($action === 'edit_product' && $product_id > 0) {
                try {
                    $stmt = $pdo->prepare("UPDATE products SET title = ?, description = ?, price = ?, category = ?, rating = ?, image_url = ? WHERE id = ?");
                    $stmt->execute([$title, $description, $price, $category, $rating, $image_url, $product_id]);
                    
                    // Update main image in gallery_items as well
                    $stmt_gal = $pdo->prepare("UPDATE gallery_items SET image_url = ? WHERE product_id = ?");
                    $stmt_gal->execute([$image_url, $product_id]);
                    
                    $success = "Product updated successfully!";
                } catch (PDOException $e) {
                    $error = "Error updating product: " . $e->getMessage();
                }
            }
        }
    }
}

// Fetch single product details if in Edit Mode
$edit_prod = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_prod = $stmt->fetch();
}

// Fetch all existing products from the database, ordered by newest first
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch categories for the form select dropdown
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Ratna Graphix</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-dashboard-body">
    <header>
        <div class="logo">Ratna Graphix Admin</div>
        <div class="nav-links" style="display: flex; gap: 1.5rem; list-style: none;">
            <li><a href="../index.php" style="color: var(--primary); font-weight: 500;">Back to Store</a></li>
            <li><a href="../gallery.php" style="font-weight: 500;">Gallery</a></li>
            <li><a href="../catalogue.php" style="font-weight: 500;">Catalogue</a></li>
            <li><a href="logout.php">Logout (<?= htmlspecialchars($_SESSION['admin_username']) ?>)</a></li>
        </div>
    </header>

    <main class="section" style="padding-top: 2rem;">
        <div style="max-width: 1200px; margin: 0 auto;">
            <h1 class="section-title">Dashboard</h1>
            
            <!-- Success/Error Notifications -->
            <?php if ($success): ?>
                <div class="toast-alert success-alert" id="success-toast">
                    <i class="fas fa-check-circle"></i>
                    <span><?= htmlspecialchars($success) ?></span>
                    <button class="close-alert-btn" onclick="this.parentElement.remove()">&times;</button>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="toast-alert error-alert" id="error-toast">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                    <button class="close-alert-btn" onclick="this.parentElement.remove()">&times;</button>
                </div>
            <?php endif; ?>

            <div style="display: flex; gap: 2rem; flex-wrap: wrap;">
                <!-- Section: Add / Edit Product Form -->
                <div style="flex: 1; min-width: 320px; padding: 2rem; border-radius: 15px; background: var(--glass-bg); backdrop-filter: blur(15px); border: 1px solid var(--glass-border); box-shadow: var(--box-shadow); height: fit-content;">
                    <h3 style="margin-bottom: 1.5rem; color: var(--dark);">
                        <?= $edit_prod ? 'Edit Product (#' . $edit_prod['id'] . ')' : 'Add New Product' ?>
                    </h3>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="<?= $edit_prod ? 'edit_product' : 'add_product' ?>">
                        <?php if ($edit_prod): ?>
                            <input type="hidden" name="product_id" value="<?= $edit_prod['id'] ?>">
                            <input type="hidden" name="existing_image" value="<?= htmlspecialchars($edit_prod['image_url']) ?>">
                        <?php endif; ?>
                        
                        <!-- Title Input -->
                        <div class="input-group">
                            <label>Product Title</label>
                            <input type="text" name="title" value="<?= $edit_prod ? htmlspecialchars($edit_prod['title']) : '' ?>" required>
                        </div>
                        
                        <!-- Description Input -->
                        <div class="input-group">
                            <label>Description (Optional)</label>
                            <textarea name="description" rows="3"><?= $edit_prod ? htmlspecialchars($edit_prod['description']) : '' ?></textarea>
                        </div>
                        
                        <div style="display: flex; gap: 1rem;">
                            <!-- Price Input -->
                            <div class="input-group" style="flex: 1;">
                                <label>Price (INR)</label>
                                <input type="number" step="0.01" name="price" value="<?= $edit_prod ? htmlspecialchars($edit_prod['price']) : '' ?>" required>
                            </div>
                            
                            <!-- Rating Selection -->
                            <div class="input-group" style="flex: 1;">
                                <label>Rating Stars</label>
                                <select name="rating" required>
                                    <?php for ($i = 5; $i >= 1; $i--): ?>
                                        <option value="<?= $i ?>" <?= $edit_prod && intval($edit_prod['rating']) === $i ? 'selected' : '' ?>><?= $i ?> Star<?= $i > 1 ? 's' : '' ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Category Selection -->
                        <div class="input-group">
                            <label>Category</label>
                            <select name="category" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= htmlspecialchars($cat['name']) ?>" <?= $edit_prod && $edit_prod['category'] === $cat['name'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Image File Input with Preview -->
                        <div class="input-group">
                            <label>Product Image</label>
                            <input type="file" name="product_image" id="product_image" accept="image/*" <?= $edit_prod ? '' : 'required' ?>>
                            <div style="margin-top: 1rem; text-align: center;">
                                <?php
                                $preview_src = '';
                                if ($edit_prod) {
                                    $img_url = $edit_prod['image_url'];
                                    $preview_src = (strpos($img_url, 'http://') === 0 || strpos($img_url, 'https://') === 0) ? $img_url : '../' . $img_url;
                                }
                                ?>
                                <img id="image_preview" src="<?= htmlspecialchars($preview_src) ?>" alt="Image Preview" style="display: <?= $edit_prod ? 'inline-block' : 'none' ?>; max-width: 100%; max-height: 180px; border-radius: 10px; border: 2px dashed var(--glass-border); padding: 5px; box-shadow: var(--box-shadow);">
                            </div>
                        </div>
                        
                        <!-- Submit/Cancel Buttons -->
                        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                            <button type="submit" class="btn" style="flex: 2;"><?= $edit_prod ? 'Update Product' : 'Add Product' ?></button>
                            <?php if ($edit_prod): ?>
                                <a href="dashboard.php" class="btn" style="flex: 1; text-align: center; background: #888; color: white;">Cancel</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <!-- Section: Product List -->
                <div style="flex: 2; min-width: 450px;">
                    <div class="catalogue-wrapper">
                        <h3 style="margin-bottom: 1.5rem;">Current Products (<?= count($products) ?>)</h3>
                        <table class="catalogue-table">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Rating</th>
                                    <th style="text-align: center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($products)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; color: #666; padding: 2rem;">No products found. Add one above!</td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach($products as $p): ?>
                                    <tr>
                                        <td>
                                            <?php
                                            $img_url = $p['image_url'];
                                            $img_src = (strpos($img_url, 'http://') === 0 || strpos($img_url, 'https://') === 0) ? $img_url : '../' . $img_url;
                                            ?>
                                            <img src="<?= htmlspecialchars($img_src) ?>" alt="Product" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid var(--glass-border);">
                                        </td>
                                        <td style="font-weight: 600; max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= htmlspecialchars($p['title']) ?></td>
                                        <td><span style="background: rgba(255,255,255,0.6); padding: 0.3rem 0.6rem; border-radius: 8px; font-size: 0.8rem; font-weight: bold;"><?= htmlspecialchars($p['category']) ?></span></td>
                                        <td style="font-weight: bold; color: var(--primary);">₹<?= number_format($p['price'], 2) ?></td>
                                        <td style="color: #ffd700; font-size: 0.9rem;">
                                            <?php 
                                            $rating_stars = intval($p['rating'] ?? 5);
                                            echo str_repeat('★', $rating_stars) . str_repeat('☆', 5 - $rating_stars);
                                            ?>
                                        </td>
                                        <td style="text-align: center;">
                                            <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                                <a href="dashboard.php?edit=<?= $p['id'] ?>" class="btn-icon" style="color: #3498db; background: rgba(52, 152, 219, 0.1);" title="Edit Product">
                                                    <i class="fas fa-pencil-alt"></i>
                                                </a>
                                                <a href="dashboard.php?delete=<?= $p['id'] ?>" class="btn-icon" style="color: #e74c3c; background: rgba(231, 76, 60, 0.1);" title="Delete Product" onclick="return confirm('Are you sure you want to delete this product? This will also remove it from the gallery and catalogue.');">
                                                    <i class="fas fa-trash-alt"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Image Preview Script
        const productImageInput = document.getElementById('product_image');
        const imagePreview = document.getElementById('image_preview');

        if (productImageInput) {
            productImageInput.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.addEventListener('load', function() {
                        imagePreview.setAttribute('src', this.result);
                        imagePreview.style.display = 'inline-block';
                    });
                    reader.readAsDataURL(file);
                } else {
                    imagePreview.style.display = 'none';
                }
            });
        }
        
        // Auto-dismiss alerts after 5 seconds
        setTimeout(() => {
            const successAlert = document.getElementById('success-toast');
            const errorAlert = document.getElementById('error-toast');
            if (successAlert) successAlert.remove();
            if (errorAlert) errorAlert.remove();
        }, 5000);
    </script>
</body>
</html>
