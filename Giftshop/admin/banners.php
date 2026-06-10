<?php
include 'header.php';

// Delete banner
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $s  = $pdo->prepare("SELECT image_url FROM banners WHERE id = ?");
    $s->execute([$id]);
    $img = $s->fetchColumn();
    if ($img && strpos($img, 'assets/img/uploads/') === 0) {
        $f = __DIR__ . '/../' . $img;
        if (file_exists($f)) @unlink($f);
    }
    $pdo->prepare("DELETE FROM banners WHERE id = ?")->execute([$id]);
    $_SESSION['success_msg'] = "Banner deleted.";
    header("Location: banners.php");
    exit;
}

// Toggle active
if (isset($_GET['toggle_active'], $_GET['id'])) {
    $id  = intval($_GET['id']);
    $s   = $pdo->prepare("SELECT is_active FROM banners WHERE id = ?");
    $s->execute([$id]);
    $cur = (int)$s->fetchColumn();
    $pdo->prepare("UPDATE banners SET is_active = ? WHERE id = ?")->execute([$cur ? 0 : 1, $id]);
    $_SESSION['success_msg'] = $cur ? "Banner deactivated." : "Banner is now live.";
    header("Location: banners.php");
    exit;
}

// Add new banner(s)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title      = trim($_POST['title']      ?? '');
    $subtitle   = trim($_POST['subtitle']   ?? '');
    $link_url   = trim($_POST['link_url']   ?? '');
    $badge_text = trim($_POST['badge_text'] ?? '');
    $sort_order = intval($_POST['sort_order'] ?? 0);

    if ($title === '') {
        $_SESSION['error_msg'] = "Banner title is required.";
        header("Location: banners.php");
        exit;
    }

    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $added   = 0;

    // Support multiple file uploads
    $files = $_FILES['images'] ?? [];
    // Normalise to array form
    if (!empty($files['name']) && !is_array($files['name'])) {
        $files = [
            'name'     => [$files['name']],
            'tmp_name' => [$files['tmp_name']],
            'error'    => [$files['error']],
        ];
    }

    if (!empty($files['name'])) {
        foreach ($files['name'] as $i => $fname_orig) {
            if ($files['error'][$i] !== UPLOAD_ERR_OK) continue;
            $ext = strtolower(pathinfo($fname_orig, PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed)) continue;
            $fname  = uniqid('banner_', true) . '.' . $ext;
            $target = __DIR__ . '/../assets/img/uploads/' . $fname;
            if (!file_exists(dirname($target))) mkdir(dirname($target), 0777, true);
            if (move_uploaded_file($files['tmp_name'][$i], $target)) {
                $image_url = 'assets/img/uploads/' . $fname;
                $use_title = $added === 0 ? $title : $title . ' ' . ($added + 1);
                $pdo->prepare("INSERT INTO banners (title, subtitle, image_url, link_url, badge_text, sort_order) VALUES (?,?,?,?,?,?)")
                    ->execute([$use_title, $subtitle, $image_url, $link_url, $badge_text, $sort_order + $added]);
                $added++;
            }
        }
    }

    if ($added === 0) {
        $_SESSION['error_msg'] = "Please select at least one image (JPG, PNG, GIF or WEBP).";
        header("Location: banners.php");
        exit;
    }

    $_SESSION['success_msg'] = $added === 1 ? "Banner added successfully!" : "$added banners added successfully!";
    header("Location: banners.php");
    exit;
}

// Fetch all banners
$banners = $pdo->query("SELECT * FROM banners ORDER BY sort_order ASC, created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
$active_count = count(array_filter($banners, fn($b) => $b['is_active']));
?>

<!-- Add Banner Form -->
<div class="admin-card">
    <div class="admin-card-header">
        <h2><i class="fas fa-plus-circle"></i> Add Banners</h2>
        <span style="font-size:0.85rem; color:var(--admin-text-muted);"><?= $active_count ?> live banner<?= $active_count !== 1 ? 's' : '' ?> &bull; <strong style="color:var(--admin-primary);">Multiple images supported</strong></span>
    </div>
    <form method="POST" enctype="multipart/form-data">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">
            <div>
                <div class="admin-input-group">
                    <label>Banner Title *</label>
                    <input type="text" name="title" required placeholder="e.g. Valentine's Day Special">
                </div>
                <div class="admin-input-group">
                    <label>Subtitle</label>
                    <input type="text" name="subtitle" placeholder="e.g. Gifts starting from ₹199">
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                    <div class="admin-input-group">
                        <label>Link URL</label>
                        <input type="text" name="link_url" placeholder="e.g. mugs.php">
                    </div>
                    <div class="admin-input-group">
                        <label>Badge Text</label>
                        <input type="text" name="badge_text" placeholder="e.g. Sale 50% Off">
                    </div>
                </div>
                <div class="admin-input-group" style="max-width:160px;">
                    <label>Sort Order <span style="font-weight:400;">(lower = first)</span></label>
                    <input type="number" name="sort_order" value="0" min="0">
                </div>
            </div>
            <div>
                <div class="admin-input-group">
                    <label>Banner Image(s) * <span style="font-weight:400; color:var(--admin-primary);">— select multiple at once</span></label>
                    <div class="admin-file-upload" id="banner-drop-zone">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p style="margin:0; font-weight:500;">Click to select one or more images</p>
                        <span style="font-size:0.75rem; color:var(--admin-text-muted);">JPG, PNG, WEBP — recommended 1200×450px</span>
                        <input type="file" name="images[]" id="banner-img-file" accept="image/*" multiple required>
                    </div>
                    <div id="banner-previews" style="display:flex; flex-wrap:wrap; gap:8px; margin-top:0.8rem;"></div>
                </div>
            </div>
        </div>
        <div style="display:flex; gap:1rem; justify-content:flex-end; margin-top:1rem; border-top:1px solid var(--admin-border); padding-top:1rem;">
            <button type="submit" class="admin-btn"><i class="fas fa-plus"></i> Add Banner(s)</button>
        </div>
    </form>
</div>

<!-- Existing Banners -->
<div class="admin-card">
    <div class="admin-card-header">
        <h2><i class="fas fa-images"></i> Current Banners</h2>
    </div>
    <?php if (empty($banners)): ?>
        <p style="color:var(--admin-text-muted);">No banners yet. Add one above to have it appear on the homepage.</p>
    <?php else: ?>
    <div class="admin-banner-grid">
        <?php foreach ($banners as $b): ?>
        <div class="admin-banner-card" style="<?= !$b['is_active'] ? 'opacity:0.5;' : '' ?>">
            <div style="position:relative;">
                <img src="../<?= htmlspecialchars($b['image_url']) ?>" alt="<?= htmlspecialchars($b['title']) ?>">
                <?php if ($b['is_active']): ?>
                <span style="position:absolute; top:8px; right:8px; background:var(--admin-success); color:#fff; font-size:0.7rem; font-weight:700; padding:3px 8px; border-radius:20px;">LIVE</span>
                <?php else: ?>
                <span style="position:absolute; top:8px; right:8px; background:rgba(0,0,0,0.6); color:#aaa; font-size:0.7rem; font-weight:700; padding:3px 8px; border-radius:20px;">OFF</span>
                <?php endif; ?>
                <?php if (!empty($b['badge_text'])): ?>
                <span style="position:absolute; top:8px; left:8px; background:var(--admin-secondary); color:#fff; font-size:0.7rem; font-weight:700; padding:3px 8px; border-radius:20px;"><?= htmlspecialchars($b['badge_text']) ?></span>
                <?php endif; ?>
            </div>
            <div class="admin-banner-card-body">
                <div style="font-weight:700; font-size:0.95rem;"><?= htmlspecialchars($b['title']) ?></div>
                <?php if (!empty($b['subtitle'])): ?>
                <div style="font-size:0.8rem; color:var(--admin-text-muted); margin-top:3px;"><?= htmlspecialchars($b['subtitle']) ?></div>
                <?php endif; ?>
                <?php if (!empty($b['link_url'])): ?>
                <div style="font-size:0.75rem; color:var(--admin-primary); margin-top:4px;"><i class="fas fa-link"></i> <?= htmlspecialchars($b['link_url']) ?></div>
                <?php endif; ?>
                <div style="font-size:0.72rem; color:var(--admin-text-muted); margin-top:4px;">Order: <?= $b['sort_order'] ?></div>
                <div class="admin-banner-card-actions">
                    <a href="banners.php?toggle_active=1&id=<?= $b['id'] ?>"
                       class="admin-btn <?= $b['is_active'] ? 'admin-btn-secondary' : '' ?>"
                       style="padding:0.4rem 0.9rem; font-size:0.8rem; flex:1; justify-content:center;">
                        <i class="fas fa-<?= $b['is_active'] ? 'eye-slash' : 'eye' ?>"></i>
                        <?= $b['is_active'] ? 'Deactivate' : 'Activate' ?>
                    </a>
                    <a href="banners.php?delete=<?= $b['id'] ?>"
                       class="admin-btn admin-btn-danger"
                       style="padding:0.4rem 0.8rem; font-size:0.8rem;"
                       onclick="return confirm('Delete this banner?');">
                        <i class="fas fa-trash"></i>
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const fileInput    = document.getElementById('banner-img-file');
    const previewsBox  = document.getElementById('banner-previews');

    fileInput.addEventListener('change', function() {
        previewsBox.innerHTML = '';
        Array.from(this.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = e => {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.cssText = 'width:100px;height:60px;object-fit:cover;border-radius:8px;border:2px solid var(--admin-border);';
                previewsBox.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    });

    const alertBanner = document.getElementById('admin-flash-alert');
    if (alertBanner) {
        setTimeout(() => {
            alertBanner.style.transition = 'opacity 0.6s ease';
            alertBanner.style.opacity = '0';
            setTimeout(() => alertBanner.remove(), 600);
        }, 4000);
    }
});
</script>
</body>
</html>
