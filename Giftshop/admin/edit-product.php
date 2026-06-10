<?php
include 'header.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id === 0) {
    header("Location: products.php");
    exit;
}

// Fetch Product detail
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    $_SESSION['error_msg'] = "Product record not found!";
    header("Location: products.php");
    exit;
}

// Fetch categories for form select
$cat_stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);

// Parse tags into array
$product_tags = explode(',', strtolower($product['tags'] ?? ''));

// Handle product updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $emotional_tagline = $_POST['emotional_tagline'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = floatval($_POST['price'] ?? 0);
    $category_id = intval($_POST['category_id'] ?? 0);
    $rating = intval($_POST['rating'] ?? 5);
    $stock_quantity = intval($_POST['stock_quantity'] ?? 10);
    $stock_status = $_POST['stock_status'] ?? 'In Stock';
    $customisation_type = $_POST['customisation_type'] ?? '';
    
    // Toggles
    $is_trending = isset($_POST['is_trending']) ? 1 : 0;
    $is_new_arrival = isset($_POST['is_new_arrival']) ? 1 : 0;
    $is_customisable = isset($_POST['is_customisable']) ? 1 : 0;

    // Compile tags from checkboxes
    $selected_tags = [];
    if (isset($_POST['tags_occasion']) && is_array($_POST['tags_occasion'])) {
        $selected_tags = array_merge($selected_tags, $_POST['tags_occasion']);
    }
    if (isset($_POST['tags_recipient']) && is_array($_POST['tags_recipient'])) {
        $selected_tags = array_merge($selected_tags, $_POST['tags_recipient']);
    }
    if (isset($_POST['tags_type']) && is_array($_POST['tags_type'])) {
        $selected_tags = array_merge($selected_tags, $_POST['tags_type']);
    }
    $tags_string = implode(',', array_map('strtolower', $selected_tags));

    // Handle Image Replacement
    $image_url = $product['image_url']; // Keep existing
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['image']['tmp_name'];
        $file_name = $_FILES['image']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($file_ext, $allowed_exts)) {
            $new_file_name = uniqid('prod_', true) . '.' . $file_ext;
            $target_path = __DIR__ . '/../assets/img/uploads/' . $new_file_name;
            
            // Create uploads folder if not exists
            if (!file_exists(__DIR__ . '/../assets/img/uploads/')) {
                mkdir(__DIR__ . '/../assets/img/uploads/', 0777, true);
            }

            if (move_uploaded_file($file_tmp, $target_path)) {
                $image_url = 'assets/img/uploads/' . $new_file_name;
                
                // Delete old image if it is an uploaded file
                if (!empty($product['image_url']) && strpos($product['image_url'], 'assets/img/uploads/') === 0) {
                    $old_file = __DIR__ . '/../' . $product['image_url'];
                    if (file_exists($old_file)) {
                        @unlink($old_file);
                    }
                }
            } else {
                $_SESSION['error_msg'] = "Failed to save replacement image file.";
            }
        } else {
            $_SESSION['error_msg'] = "Invalid file extension. Allowed formats: JPG, PNG, GIF, WEBP.";
        }
    }

    if (!isset($_SESSION['error_msg'])) {
        try {
            $stmt = $pdo->prepare("
                UPDATE products SET 
                    title = ?, emotional_tagline = ?, description = ?, price = ?, 
                    category_id = ?, rating = ?, stock_quantity = ?, stock_status = ?, 
                    is_trending = ?, is_new_arrival = ?, is_customisable = ?, 
                    customisation_type = ?, image_url = ?, tags = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $title, $emotional_tagline, $description, $price,
                $category_id, $rating, $stock_quantity, $stock_status,
                $is_trending, $is_new_arrival, $is_customisable,
                $customisation_type, $image_url, $tags_string, $id
            ]);

            // Sync with gallery_items table
            $gal_check = $pdo->prepare("SELECT id FROM gallery_items WHERE product_id = ?");
            $gal_check->execute([$id]);
            $gal_id = $gal_check->fetchColumn();
            if ($gal_id) {
                $gal_up = $pdo->prepare("UPDATE gallery_items SET image_path = ?, caption = ? WHERE product_id = ?");
                $gal_up->execute([$image_url, $title, $id]);
            } else {
                $gal_ins = $pdo->prepare("INSERT INTO gallery_items (product_id, image_path, caption) VALUES (?, ?, ?)");
                $gal_ins->execute([$id, $image_url, $title]);
            }

            $_SESSION['success_msg'] = "Product Updated Successfully!";
            
            // Dynamically regenerate PDF and QR to reflect updates automatically
            @file_get_contents((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost:8000') . '/generate_pdf.php');

            header("Location: products.php");
            exit;
        } catch (PDOException $e) {
            $_SESSION['error_msg'] = "Database error: " . $e->getMessage();
        }
    }
}
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h2><i class="fas fa-edit"></i> Edit Product Details: <?= htmlspecialchars($product['title']) ?></h2>
    </div>

    <form method="POST" enctype="multipart/form-data">
        <div class="admin-form-grid">
            <!-- Left inputs panel -->
            <div>
                <div class="admin-input-group">
                    <label>Product Title</label>
                    <input type="text" name="title" value="<?= htmlspecialchars($product['title']) ?>" required>
                </div>

                <div class="admin-input-group">
                    <label>Emotional Tagline</label>
                    <input type="text" name="emotional_tagline" value="<?= htmlspecialchars($product['emotional_tagline'] ?? '') ?>">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="admin-input-group">
                        <label>Price (INR)</label>
                        <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required>
                    </div>
                    <div class="admin-input-group">
                        <label>Star Rating</label>
                        <select name="rating" required>
                            <option value="5" <?= $product['rating'] == 5 ? 'selected' : '' ?>>5 Stars</option>
                            <option value="4" <?= $product['rating'] == 4 ? 'selected' : '' ?>>4 Stars</option>
                            <option value="3" <?= $product['rating'] == 3 ? 'selected' : '' ?>>3 Stars</option>
                            <option value="2" <?= $product['rating'] == 2 ? 'selected' : '' ?>>2 Stars</option>
                            <option value="1" <?= $product['rating'] == 1 ? 'selected' : '' ?>>1 Star</option>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="admin-input-group">
                        <label>Category</label>
                        <select name="category_id" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $product['category_id'] == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="admin-input-group">
                        <label>Stock Status</label>
                        <select name="stock_status" required>
                            <option value="In Stock" <?= $product['stock_status'] === 'In Stock' ? 'selected' : '' ?>>In Stock</option>
                            <option value="Out of Stock" <?= $product['stock_status'] === 'Out of Stock' ? 'selected' : '' ?>>Out of Stock</option>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="admin-input-group">
                        <label>Stock Quantity</label>
                        <input type="number" name="stock_quantity" value="<?= $product['stock_quantity'] ?>" min="0" required>
                    </div>
                    <div class="admin-input-group">
                        <label>Customisation Type</label>
                        <input type="text" name="customisation_type" value="<?= htmlspecialchars($product['customisation_type'] ?? '') ?>" placeholder="e.g. Photo, Text, Name">
                    </div>
                </div>

                <div class="admin-input-group">
                    <label>Short Description</label>
                    <textarea name="description" rows="4"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
                </div>
            </div>

            <!-- Right inputs panel -->
            <div>
                <!-- Image replacement widget -->
                <div class="admin-input-group">
                    <label>Replace Product Image (Optional)</label>
                    <div class="admin-file-upload">
                        <i class="fas fa-image"></i>
                        <p style="margin: 0; font-weight: 500;">Click to upload replacement image</p>
                        <span style="font-size: 0.75rem; color: var(--admin-text-muted);">Leave empty to keep existing image</span>
                        <input type="file" name="image" id="product-image-file" accept="image/*">
                    </div>
                    
                    <!-- Preview frame showing active image by default -->
                    <div class="admin-preview-frame" id="image-preview-frame" style="display: block;">
                        <img id="image-preview" src="../<?= htmlspecialchars($product['image_url']) ?>" alt="Active Image">
                    </div>
                </div>

                <!-- Toggles -->
                <div class="admin-input-group" style="background: rgba(255,255,255,0.02); border: 1px solid var(--admin-border); padding: 1.2rem; border-radius: 12px; margin-bottom: 1.5rem;">
                    <label style="margin-bottom: 1rem; display: block; color: var(--admin-primary);">Product Toggles</label>
                    
                    <label class="admin-checkbox-row">
                        <input type="checkbox" name="is_trending" <?= $product['is_trending'] == 1 ? 'checked' : '' ?>>
                        <span>Mark as Trending Product</span>
                    </label>

                    <label class="admin-checkbox-row">
                        <input type="checkbox" name="is_new_arrival" <?= $product['is_new_arrival'] == 1 ? 'checked' : '' ?>>
                        <span>Mark as New Arrival</span>
                    </label>

                    <label class="admin-checkbox-row">
                        <input type="checkbox" name="is_customisable" <?= $product['is_customisable'] == 1 ? 'checked' : '' ?>>
                        <span>Enable Customization Details</span>
                    </label>
                </div>

                <!-- Dynamic tags selection checkboxes -->
                <div class="admin-tag-section">
                    <h4>Occasion Tags</h4>
                    <div class="admin-tags-grid">
                        <?php foreach (['Birthday', 'Anniversary', 'Corporate', 'Friendship', 'Graduation', 'Valentine', 'Festival'] as $tag): ?>
                            <input type="checkbox" name="tags_occasion[]" value="<?= $tag ?>" id="tag-<?= strtolower($tag) ?>" class="admin-tag-checkbox" <?= in_array(strtolower($tag), $product_tags) ? 'checked' : '' ?>>
                            <label for="tag-<?= strtolower($tag) ?>" class="admin-tag-label"><?= $tag ?></label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="admin-tag-section">
                    <h4>Recipient Tags</h4>
                    <div class="admin-tags-grid">
                        <?php foreach (['Her', 'Him', 'Best Friend', 'Parents', 'Kids', 'Couple', 'Colleagues'] as $tag): ?>
                            <input type="checkbox" name="tags_recipient[]" value="<?= $tag ?>" id="tag-<?= strtolower(str_replace(' ', '', $tag)) ?>" class="admin-tag-checkbox" <?= in_array(strtolower($tag), $product_tags) ? 'checked' : '' ?>>
                            <label for="tag-<?= strtolower(str_replace(' ', '', $tag)) ?>" class="admin-tag-label"><?= $tag ?></label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="admin-tag-section">
                    <h4>Product Type Tags</h4>
                    <div class="admin-tags-grid">
                        <?php foreach (['Personalised', 'Handmade', 'Combo', 'Ready-made'] as $tag): ?>
                            <input type="checkbox" name="tags_type[]" value="<?= $tag ?>" id="tag-<?= strtolower(str_replace('-', '', $tag)) ?>" class="admin-tag-checkbox" <?= in_array(strtolower($tag), $product_tags) ? 'checked' : '' ?>>
                            <label for="tag-<?= strtolower(str_replace('-', '', $tag)) ?>" class="admin-tag-label"><?= $tag ?></label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 1rem; justify-content: flex-end; margin-top: 2rem; border-top: 1px solid var(--admin-border); padding-top: 1.5rem;">
            <a href="products.php" class="admin-btn admin-btn-secondary">Cancel</a>
            <button type="submit" class="admin-btn">Save Product Asset</button>
        </div>
    </form>
</div>

<?php
// Close layout tags from header.php
?>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const fileInput = document.getElementById('product-image-file');
    const previewImg = document.getElementById('image-preview');

    fileInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
});
</script>
</body>
</html>
