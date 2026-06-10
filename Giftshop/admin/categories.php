<?php
include 'header.php';

// Handle Add / Edit Category Submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add' || $action === 'edit') {
        $id = intval($_POST['id'] ?? 0);
        $name = $_POST['name'] ?? '';
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_POST['slug'] ?: $name)));
        $tagline = $_POST['tagline'] ?? '';
        $existing_image = $_POST['existing_image'] ?? '';

        $image_url = $existing_image ?: 'assets/img/banner_gifts.png';

        // Image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['image']['tmp_name'];
            $file_name = $_FILES['image']['name'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

            if (in_array($file_ext, $allowed_exts)) {
                $new_file_name = uniqid('cat_', true) . '.' . $file_ext;
                $target_path = __DIR__ . '/../assets/img/uploads/' . $new_file_name;

                if (move_uploaded_file($file_tmp, $target_path)) {
                    $image_url = 'assets/img/uploads/' . $new_file_name;
                    
                    // Delete old image if it is an uploaded file
                    if (!empty($existing_image) && strpos($existing_image, 'assets/img/uploads/') === 0) {
                        $old_file = __DIR__ . '/../' . $existing_image;
                        if (file_exists($old_file)) {
                            @unlink($old_file);
                        }
                    }
                }
            }
        }

        if ($action === 'add') {
            try {
                $stmt = $pdo->prepare("INSERT INTO categories (name, slug, tagline, image_url) VALUES (?, ?, ?, ?)");
                $stmt->execute([$name, $slug, $tagline, $image_url]);
                $_SESSION['success_msg'] = "Category Added Successfully!";
            } catch (PDOException $e) {
                $_SESSION['error_msg'] = "Failed to add category: " . $e->getMessage();
            }
        } else {
            try {
                $stmt = $pdo->prepare("UPDATE categories SET name = ?, slug = ?, tagline = ?, image_url = ? WHERE id = ?");
                $stmt->execute([$name, $slug, $tagline, $image_url, $id]);
                $_SESSION['success_msg'] = "Category Updated Successfully!";
            } catch (PDOException $e) {
                $_SESSION['error_msg'] = "Failed to update category: " . $e->getMessage();
            }
        }
        header("Location: categories.php");
        exit;
    }
}

// Handle Delete Category
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Fetch image
    $img_stmt = $pdo->prepare("SELECT image_url FROM categories WHERE id = ?");
    $img_stmt->execute([$id]);
    $image_url = $img_stmt->fetchColumn();

    if ($image_url && strpos($image_url, 'assets/img/uploads/') === 0) {
        $file_to_del = __DIR__ . '/../' . $image_url;
        if (file_exists($file_to_del)) {
            @unlink($file_to_del);
        }
    }

    try {
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['success_msg'] = "Category Deleted Successfully!";
    } catch (PDOException $e) {
        $_SESSION['error_msg'] = "Failed to delete category: " . $e->getMessage();
    }
    header("Location: categories.php");
    exit;
}

// Fetch all categories
$stmt = $pdo->query("SELECT * FROM categories ORDER BY id ASC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div style="display: flex; gap: 2rem; flex-wrap: wrap;">
    <!-- Left panel: List Categories -->
    <div style="flex: 1.5; min-width: 350px;" class="admin-card">
        <div class="admin-card-header">
            <h2><i class="fas fa-tags"></i> Current Categories</h2>
        </div>
        <div class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Img</th>
                        <th>Category Name</th>
                        <th>Slug</th>
                        <th>Tagline</th>
                        <th style="text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td>
                                <img src="../<?= htmlspecialchars($cat['image_url'] ?: 'assets/img/banner_gifts.png') ?>" alt="Thumb" class="admin-img-thumb">
                            </td>
                            <td style="font-weight: 600; color: #fff;"><?= htmlspecialchars($cat['name']) ?></td>
                            <td style="color: var(--admin-text-muted);"><?= htmlspecialchars($cat['slug']) ?></td>
                            <td style="font-size: 0.85rem; color: var(--admin-text-muted);"><?= htmlspecialchars($cat['tagline'] ?: '-') ?></td>
                            <td>
                                <div style="display: flex; gap: 8px; justify-content: center;">
                                    <button class="admin-icon-btn admin-icon-btn-edit" onclick="editCategory(<?= $cat['id'] ?>, '<?= htmlspecialchars(addslashes($cat['name'])) ?>', '<?= htmlspecialchars(addslashes($cat['slug'])) ?>', '<?= htmlspecialchars(addslashes($cat['tagline'] ?? '')) ?>', '<?= htmlspecialchars(addslashes($cat['image_url'] ?? '')) ?>')">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="categories.php?delete=<?= $cat['id'] ?>" class="admin-icon-btn admin-icon-btn-delete" onclick="return confirm('Are you sure you want to delete this category? Products in this category will become uncategorized.');">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right panel: Add / Edit Form -->
    <div style="flex: 1; min-width: 280px;" class="admin-card">
        <div class="admin-card-header">
            <h2 id="form-title"><i class="fas fa-plus-circle"></i> Add New Category</h2>
        </div>
        <form method="POST" enctype="multipart/form-data" id="category-form">
            <input type="hidden" name="action" value="add" id="form-action">
            <input type="hidden" name="id" value="" id="form-id">
            <input type="hidden" name="existing_image" value="" id="form-existing-image">

            <div class="admin-input-group">
                <label>Category Name</label>
                <input type="text" name="name" id="field-name" required placeholder="e.g. Customized Keychains">
            </div>

            <div class="admin-input-group">
                <label>Slug (URL Identifier - Optional)</label>
                <input type="text" name="slug" id="field-slug" placeholder="e.g. customized-keychains">
            </div>

            <div class="admin-input-group">
                <label>Descriptive Tagline</label>
                <input type="text" name="tagline" id="field-tagline" placeholder="e.g. Keep your keys locked in love.">
            </div>

            <div class="admin-input-group">
                <label>Category Thumbnail Image</label>
                <div class="admin-file-upload">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <p style="margin: 0; font-weight: 500;">Select thumbnail image</p>
                    <input type="file" name="image" id="field-image-file" accept="image/*">
                </div>
                <div class="admin-preview-frame" id="form-preview-frame">
                    <img id="form-preview" src="#" alt="Preview">
                </div>
            </div>

            <div style="display: flex; gap: 1rem; justify-content: flex-end; margin-top: 1.5rem;">
                <button type="button" class="admin-btn admin-btn-secondary" style="display: none;" id="btn-cancel" onclick="resetForm()">Cancel Edit</button>
                <button type="submit" class="admin-btn" id="btn-submit">Save Category</button>
            </div>
        </form>
    </div>
</div>

<?php
// Close layout tags from header.php
?>
    </main>
</div>

<script>
const formTitle = document.getElementById('form-title');
const formAction = document.getElementById('form-action');
const formId = document.getElementById('form-id');
const formExistingImage = document.getElementById('form-existing-image');
const fieldName = document.getElementById('field-name');
const fieldSlug = document.getElementById('field-slug');
const fieldTagline = document.getElementById('field-tagline');
const btnCancel = document.getElementById('btn-cancel');
const btnSubmit = document.getElementById('btn-submit');
const previewFrame = document.getElementById('form-preview-frame');
const previewImg = document.getElementById('form-preview');
const fileInput = document.getElementById('field-image-file');

// Trigger preview
fileInput.addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            previewFrame.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});

function editCategory(id, name, slug, tagline, imageUrl) {
    formTitle.innerHTML = '<i class="fas fa-edit"></i> Edit Category';
    formAction.value = 'edit';
    formId.value = id;
    formExistingImage.value = imageUrl;
    fieldName.value = name;
    fieldSlug.value = slug;
    fieldTagline.value = tagline;
    btnCancel.style.display = 'inline-flex';
    btnSubmit.innerHTML = 'Update Category';
    
    if (imageUrl) {
        previewImg.src = '../' + imageUrl;
        previewFrame.style.display = 'block';
    } else {
        previewImg.src = '#';
        previewFrame.style.display = 'none';
    }
}

function resetForm() {
    formTitle.innerHTML = '<i class="fas fa-plus-circle"></i> Add New Category';
    formAction.value = 'add';
    formId.value = '';
    formExistingImage.value = '';
    fieldName.value = '';
    fieldSlug.value = '';
    fieldTagline.value = '';
    btnCancel.style.display = 'none';
    btnSubmit.innerHTML = 'Save Category';
    previewImg.src = '#';
    previewFrame.style.display = 'none';
    fileInput.value = '';
}
</script>
</body>
</html>
