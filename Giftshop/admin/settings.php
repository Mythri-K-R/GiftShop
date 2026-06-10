<?php
include 'header.php';

// Handle settings submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $settings_to_update = [
        'website_name' => $_POST['website_name'] ?? '',
        'whatsapp_number' => $_POST['whatsapp_number'] ?? '',
        'instagram_link' => $_POST['instagram_link'] ?? '',
        'footer_text' => $_POST['footer_text'] ?? ''
    ];

    // Handle Logo Upload
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['logo']['tmp_name'];
        $file_name = $_FILES['logo']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($file_ext, $allowed_exts)) {
            $new_file_name = 'logo_' . uniqid() . '.' . $file_ext;
            $target_path = __DIR__ . '/../assets/img/uploads/' . $new_file_name;

            if (move_uploaded_file($file_tmp, $target_path)) {
                $settings_to_update['logo_path'] = 'assets/img/uploads/' . $new_file_name;
            }
        }
    }

    try {
        $update_stmt = $pdo->prepare("UPDATE settings SET value = ? WHERE key = ?");
        foreach ($settings_to_update as $key => $value) {
            // Check if key exists first
            $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM settings WHERE key = ?");
            $check_stmt->execute([$key]);
            if ($check_stmt->fetchColumn() > 0) {
                $update_stmt->execute([$value, $key]);
            } else {
                $insert_stmt = $pdo->prepare("INSERT INTO settings (key, value) VALUES (?, ?)");
                $insert_stmt->execute([$key, $value]);
            }
        }
        $_SESSION['success_msg'] = "Branding settings saved successfully!";
        
        // Dynamically regenerate PDF to reflect brand name updates automatically
        @file_get_contents((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost:8000') . '/generate_pdf.php');
        
    } catch (PDOException $e) {
        $_SESSION['error_msg'] = "Failed to save settings: " . $e->getMessage();
    }
    header("Location: settings.php");
    exit;
}

// Fetch all settings
$settings_query = $pdo->query("SELECT * FROM settings");
$settings_rows = $settings_query->fetchAll(PDO::FETCH_ASSOC);
$settings = [];
foreach ($settings_rows as $row) {
    $settings[$row['key']] = $row['value'];
}

// Prefill fallbacks
$website_name = $settings['website_name'] ?? 'Ratna Graphix';
$whatsapp_number = $settings['whatsapp_number'] ?? '+911234567890';
$instagram_link = $settings['instagram_link'] ?? 'https://instagram.com/ratnagraphix';
$logo_path = $settings['logo_path'] ?? 'assets/img/logo.png';
$footer_text = $settings['footer_text'] ?? '© 2026 Ratna Graphix. All Rights Reserved.';
?>

<div style="display: flex; gap: 2.5rem; flex-wrap: wrap;">
    <!-- Left panel: Form fields -->
    <div style="flex: 1.5; min-width: 320px;" class="admin-card">
        <div class="admin-card-header">
            <h2><i class="fas fa-sliders-h"></i> General Settings</h2>
        </div>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="admin-input-group">
                <label>Website Name / Brand Name</label>
                <input type="text" name="website_name" value="<?= htmlspecialchars($website_name) ?>" required>
            </div>

            <div class="admin-input-group">
                <label>Contact Phone (WhatsApp Checkout Number)</label>
                <input type="text" name="whatsapp_number" value="<?= htmlspecialchars($whatsapp_number) ?>" required placeholder="e.g. +911234567890">
                <span style="font-size: 0.75rem; color: var(--admin-text-muted); margin-top: 4px;">Must contain country code (e.g. 91 for India). Used directly for checkout redirects.</span>
            </div>

            <div class="admin-input-group">
                <label>Instagram Link URL</label>
                <input type="text" name="instagram_link" value="<?= htmlspecialchars($instagram_link) ?>" placeholder="e.g. https://instagram.com/account">
            </div>

            <div class="admin-input-group">
                <label>Footer Copyright text</label>
                <textarea name="footer_text" rows="3" required><?= htmlspecialchars($footer_text) ?></textarea>
            </div>

            <!-- Logo upload section -->
            <div class="admin-input-group">
                <label>Upload Brand Logo</label>
                <div class="admin-file-upload">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <p style="margin: 0; font-weight: 500;">Select replacement logo image file</p>
                    <input type="file" name="logo" id="logo-file-input" accept="image/*">
                </div>
                <div class="admin-preview-frame" id="logo-preview-frame" style="display: block;">
                    <img id="logo-preview" src="../<?= htmlspecialchars($logo_path) ?>" alt="Branding Logo">
                </div>
            </div>

            <div style="display: flex; gap: 1rem; justify-content: flex-end; margin-top: 2rem; border-top: 1px solid var(--admin-border); padding-top: 1.5rem;">
                <button type="submit" class="admin-btn">Save Settings Layout</button>
            </div>
        </form>
    </div>

    <!-- Right panel: Quick Info -->
    <div style="flex: 1; min-width: 260px;" class="admin-card" style="height: fit-content;">
        <div class="admin-card-header">
            <h2><i class="fas fa-info-circle"></i> Configuration Info</h2>
        </div>
        <div style="padding: 0.5rem 0; font-size: 0.9rem; color: var(--admin-text-muted); line-height: 1.6;">
            <p>These settings customize the metadata, direct checkout redirection channels, and logos across the online store website dynamically.</p>
            
            <p><strong style="color: var(--admin-primary);">WhatsApp Redirection</strong>: Ensure the phone number format contains country codes and does not include any spaces or non-numeric characters for optimal checkout click-throughs.</p>
            
            <p><strong style="color: var(--admin-primary);">Catalogue Auto-Update</strong>: Changing the website name or logo details triggers a dynamic regeneration of the catalogue PDF files automatically in the background.</p>
        </div>
    </div>
</div>

<?php
// Close layout tags from header.php
?>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const fileInput = document.getElementById('logo-file-input');
    const previewImg = document.getElementById('logo-preview');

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
