<?php
include 'header.php';

// Handle Image Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Fetch image path to unlink
    $img_stmt = $pdo->prepare("SELECT image_path FROM gallery_items WHERE id = ?");
    $img_stmt->execute([$id]);
    $image_path = $img_stmt->fetchColumn();

    if ($image_path && strpos($image_path, 'assets/img/uploads/') === 0) {
        $file_to_del = __DIR__ . '/../' . $image_path;
        if (file_exists($file_to_del)) {
            @unlink($file_to_del);
        }
    }

    try {
        $stmt = $pdo->prepare("DELETE FROM gallery_items WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['success_msg'] = "Gallery Image Removed Successfully!";
    } catch (PDOException $e) {
        $_SESSION['error_msg'] = "Failed to remove image: " . $e->getMessage();
    }
    header("Location: gallery.php");
    exit;
}

// Handle Custom Image Upload to Gallery
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $caption = $_POST['caption'] ?? '';
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['image']['tmp_name'];
        $file_name = $_FILES['image']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($file_ext, $allowed_exts)) {
            $new_file_name = uniqid('gal_', true) . '.' . $file_ext;
            $target_path = __DIR__ . '/../assets/img/uploads/' . $new_file_name;

            if (move_uploaded_file($file_tmp, $target_path)) {
                $image_path = 'assets/img/uploads/' . $new_file_name;
                
                try {
                    $stmt = $pdo->prepare("INSERT INTO gallery_items (image_path, caption) VALUES (?, ?)");
                    $stmt->execute([$image_path, $caption]);
                    $_SESSION['success_msg'] = "Standalone Gallery Image Added!";
                } catch (PDOException $e) {
                    $_SESSION['error_msg'] = "Database error: " . $e->getMessage();
                }
            } else {
                $_SESSION['error_msg'] = "Failed to save file to server.";
            }
        } else {
            $_SESSION['error_msg'] = "Invalid file extension.";
        }
    } else {
        $_SESSION['error_msg'] = "Please select a valid image file.";
    }
    header("Location: gallery.php");
    exit;
}

// Fetch all gallery items
$stmt = $pdo->query("
    SELECT g.*, p.title as product_title 
    FROM gallery_items g 
    LEFT JOIN products p ON g.product_id = p.id 
    ORDER BY g.created_at DESC
");
$gallery_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div style="display: flex; gap: 2rem; flex-wrap: wrap; margin-bottom: 2rem;">
    <!-- Left Panel: Grid View -->
    <div style="flex: 2; min-width: 380px;" class="admin-card">
        <div class="admin-card-header">
            <h2><i class="fas fa-images"></i> Showcase Collection</h2>
        </div>
        
        <?php if (empty($gallery_items)): ?>
            <div style="text-align: center; color: var(--admin-text-muted); padding: 4rem;">No images currently saved in the showcase.</div>
        <?php else: ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 1.2rem;">
                <?php foreach ($gallery_items as $item): ?>
                    <div style="background: rgba(255,255,255,0.02); border: 1px solid var(--admin-border); border-radius: 12px; overflow: hidden; display: flex; flex-direction: column; position: relative;">
                        <img src="../<?= htmlspecialchars($item['image_path']) ?>" alt="Gallery" style="width: 100%; height: 110px; object-fit: cover;">
                        <div style="padding: 0.5rem; flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                            <span style="font-size: 0.75rem; font-weight: 500; display: block; color: var(--admin-text-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 110px;" title="<?= htmlspecialchars($item['caption']) ?>">
                                <?= htmlspecialchars($item['caption'] ?: 'No Caption') ?>
                            </span>
                            <?php if ($item['product_title']): ?>
                                <span style="font-size: 0.65rem; color: var(--admin-primary); margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 110px;">Link: <?= htmlspecialchars($item['product_title']) ?></span>
                            <?php else: ?>
                                <span style="font-size: 0.65rem; color: var(--admin-secondary); margin-top: 2px;">Standalone</span>
                            <?php endif; ?>
                        </div>
                        <!-- Delete Overlay Hover button -->
                        <a href="gallery.php?delete=<?= $item['id'] ?>" style="position: absolute; right: 5px; top: 5px; background: rgba(231, 76, 60, 0.9); color: #fff; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none; font-size: 0.75rem;" onclick="return confirm('Are you sure you want to remove this image from the gallery?');" title="Remove Image">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Right Panel: Upload Box -->
    <div style="flex: 1; min-width: 280px;" class="admin-card">
        <div class="admin-card-header">
            <h2><i class="fas fa-plus-circle"></i> Upload Showcase Image</h2>
        </div>
        <form method="POST" enctype="multipart/form-data">
            <div class="admin-input-group">
                <label>Caption / Title</label>
                <input type="text" name="caption" placeholder="e.g. Happy Customer Couple Mug">
            </div>

            <div class="admin-input-group">
                <label>Select Showcase Image File</label>
                <div class="admin-file-upload">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <p style="margin: 0; font-weight: 500;">Click to upload file</p>
                    <input type="file" name="image" id="gallery-image-file" accept="image/*" required>
                </div>
                <div class="admin-preview-frame" id="gallery-preview-frame">
                    <img id="gallery-preview" src="#" alt="Preview">
                </div>
            </div>

            <button type="submit" class="admin-btn" style="width: 100%; margin-top: 1.5rem;">Upload Image to Gallery</button>
        </form>
    </div>
</div>

<?php
// Close layout tags from header.php
?>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const fileInput = document.getElementById('gallery-image-file');
    const previewFrame = document.getElementById('gallery-preview-frame');
    const previewImg = document.getElementById('gallery-preview');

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
});
</script>
</body>
</html>
