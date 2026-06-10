<?php
include 'header.php';

// Fetch categories for form select
$cat_stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle product creation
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

    // Handle Image Upload
    $image_url = 'assets/img/product_mug.png'; // Fallback default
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
            } else {
                $_SESSION['error_msg'] = "Failed to save uploaded image on server.";
            }
        } else {
            $_SESSION['error_msg'] = "Invalid file extension. Allowed formats: JPG, PNG, GIF, WEBP.";
        }
    }

    if (!isset($_SESSION['error_msg'])) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO products (
                    title, emotional_tagline, description, price, category_id, rating, 
                    stock_quantity, stock_status, is_trending, is_new_arrival, 
                    is_customisable, customisation_type, image_url, tags
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $title, $emotional_tagline, $description, $price, $category_id, $rating,
                $stock_quantity, $stock_status, $is_trending, $is_new_arrival,
                $is_customisable, $customisation_type, $image_url, $tags_string
            ]);

            // Synchronize with gallery_items table
            $product_id = $pdo->lastInsertId();
            $gal_stmt = $pdo->prepare("INSERT INTO gallery_items (product_id, image_path, caption) VALUES (?, ?, ?)");
            $gal_stmt->execute([$product_id, $image_url, $title]);

            $_SESSION['success_msg'] = "Product Added Successfully!";
            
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
        <h2><i class="fas fa-plus-circle"></i> Create New Custom Gift Item</h2>
    </div>

    <form method="POST" enctype="multipart/form-data">
        <div class="admin-form-grid">
            <!-- Left inputs panel -->
            <div>
                <div class="admin-input-group">
                    <label>Product Title</label>
                    <input type="text" name="title" required placeholder="e.g. customized ceramic mug">
                </div>

                <div class="admin-input-group">
                    <label>Emotional Tagline</label>
                    <input type="text" name="emotional_tagline" placeholder="e.g. Sip love every morning">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="admin-input-group">
                        <label>Price (INR)</label>
                        <input type="number" step="0.01" name="price" required placeholder="299.00">
                    </div>
                    <div class="admin-input-group">
                        <label>Star Rating</label>
                        <select name="rating" required>
                            <option value="5" selected>5 Stars</option>
                            <option value="4">4 Stars</option>
                            <option value="3">3 Stars</option>
                            <option value="2">2 Stars</option>
                            <option value="1">1 Star</option>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="admin-input-group">
                        <label>Category</label>
                        <select name="category_id" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="admin-input-group">
                        <label>Stock Status</label>
                        <select name="stock_status" required>
                            <option value="In Stock" selected>In Stock</option>
                            <option value="Out of Stock">Out of Stock</option>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="admin-input-group">
                        <label>Stock Quantity</label>
                        <input type="number" name="stock_quantity" value="10" min="0" required>
                    </div>
                    <div class="admin-input-group">
                        <label>Customisation Type</label>
                        <input type="text" name="customisation_type" placeholder="e.g. Photo, Text, Name">
                    </div>
                </div>

                <div class="admin-input-group">
                    <label>Short Description</label>
                    <textarea name="description" rows="4" placeholder="Enter product specifications and detailed descriptions..."></textarea>
                </div>
            </div>

            <!-- Right inputs panel -->
            <div>
                <!-- Image upload widget -->
                <div class="admin-input-group">
                    <label>Product Main Image</label>
                    <div class="admin-file-upload">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p style="margin: 0; font-weight: 500;">Click to select file or drag & drop</p>
                        <span style="font-size: 0.75rem; color: var(--admin-text-muted);">Supports JPG, PNG, GIF, WEBP</span>
                        <input type="file" name="image" id="product-image-file" accept="image/*" required>
                    </div>
                    
                    <!-- Preview block -->
                    <div class="admin-preview-frame" id="image-preview-frame">
                        <img id="image-preview" src="#" alt="Upload Preview">
                    </div>
                </div>

                <!-- Toggles block -->
                <div class="admin-input-group" style="background: rgba(255,255,255,0.02); border: 1px solid var(--admin-border); padding: 1.2rem; border-radius: 12px; margin-bottom: 1.5rem;">
                    <label style="margin-bottom: 1rem; display: block; color: var(--admin-primary);">Product Toggles</label>
                    
                    <label class="admin-checkbox-row">
                        <input type="checkbox" name="is_trending">
                        <span>Mark as Trending Product</span>
                    </label>

                    <label class="admin-checkbox-row">
                        <input type="checkbox" name="is_new_arrival" checked>
                        <span>Mark as New Arrival</span>
                    </label>

                    <label class="admin-checkbox-row">
                        <input type="checkbox" name="is_customisable" checked>
                        <span>Enable Customization Details</span>
                    </label>
                </div>

                <!-- Dynamic tags block -->
                <div class="admin-tag-section">
                    <h4>Occasion Tags</h4>
                    <div class="admin-tags-grid">
                        <?php foreach (['Birthday', 'Anniversary', 'Corporate', 'Friendship', 'Graduation', 'Valentine', 'Festival'] as $tag): ?>
                            <input type="checkbox" name="tags_occasion[]" value="<?= $tag ?>" id="tag-<?= strtolower($tag) ?>" class="admin-tag-checkbox">
                            <label for="tag-<?= strtolower($tag) ?>" class="admin-tag-label"><?= $tag ?></label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="admin-tag-section">
                    <h4>Recipient Tags</h4>
                    <div class="admin-tags-grid">
                        <?php foreach (['Her', 'Him', 'Best Friend', 'Parents', 'Kids', 'Couple', 'Colleagues'] as $tag): ?>
                            <input type="checkbox" name="tags_recipient[]" value="<?= $tag ?>" id="tag-<?= strtolower(str_replace(' ', '', $tag)) ?>" class="admin-tag-checkbox">
                            <label for="tag-<?= strtolower(str_replace(' ', '', $tag)) ?>" class="admin-tag-label"><?= $tag ?></label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="admin-tag-section">
                    <h4>Product Type Tags</h4>
                    <div class="admin-tags-grid">
                        <?php foreach (['Personalised', 'Handmade', 'Combo', 'Ready-made'] as $tag): ?>
                            <input type="checkbox" name="tags_type[]" value="<?= $tag ?>" id="tag-<?= strtolower(str_replace('-', '', $tag)) ?>" class="admin-tag-checkbox">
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
    // Product Image Preview trigger
    const fileInput = document.getElementById('product-image-file');
    const previewFrame = document.getElementById('image-preview-frame');
    const previewImg = document.getElementById('image-preview');

    fileInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewFrame.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            previewImg.src = '#';
            previewFrame.style.display = 'none';
        }
    });
});
</script>
</body>
</html>
