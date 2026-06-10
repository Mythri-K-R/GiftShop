<?php
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();
$adminTitle = 'Site Settings';
$flash = flash('success');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $fields = [
        'site_name','site_tagline','site_email','site_phone','site_whatsapp',
        'site_address','site_facebook','site_instagram','site_youtube',
        'meta_title','meta_description','meta_keywords',
        'currency_symbol','products_per_page','admin_email',
        'google_maps_embed','announcement_bar','announcement_active'
    ];
    foreach ($fields as $key) {
        $val = sanitizeInput($_POST[$key]??'');
        $existing = dbRow("SELECT id FROM settings WHERE setting_key = ?", [$key]);
        if ($existing) {
            dbExec("UPDATE settings SET setting_val = ? WHERE setting_key = ?", [$val,$key]);
        } else {
            dbInsert("INSERT INTO settings (setting_key,setting_val) VALUES (?,?)", [$key,$val]);
        }
    }
    // Handle logo upload
    if (!empty($_FILES['site_logo']['name'])) {
        $up = uploadImage($_FILES['site_logo'], PRODUCT_UPLOADS, 'logo');
        if ($up) {
            $logoVal = 'uploads/products/'.$up;
            $existing = dbRow("SELECT id FROM settings WHERE setting_key = 'site_logo'");
            if ($existing) dbExec("UPDATE settings SET setting_val = ? WHERE setting_key = 'site_logo'", [$logoVal]);
            else dbInsert("INSERT INTO settings (setting_key,setting_val) VALUES ('site_logo',?)", [$logoVal]);
        }
    }
    logActivity('update_settings','settings',null,'Site settings updated');
    flash('success','Settings saved successfully.');
    redirect(SITE_URL.'/admin/settings/index.php');
}

// Load all settings
$rows = dbRows("SELECT setting_key, setting_val FROM settings");
$s = [];
foreach ($rows as $row) $s[$row['setting_key']] = $row['setting_val'];
$g = fn($k,$d='') => $s[$k]??$d;

include __DIR__ . '/../includes/header.php';
?>
<?php if ($flash): ?><div class="alert alert-success d-flex gap-2 mb-3" style="border-radius:10px"><i class="bi bi-check-circle-fill"></i><?= e($flash) ?></div><?php endif; ?>

<form method="post" enctype="multipart/form-data">
  <?= csrfField() ?>
  <div class="row g-4">

    <!-- General Settings -->
    <div class="col-12">
      <div class="admin-card">
        <div class="admin-card-header"><span class="admin-card-title"><i class="bi bi-gear-fill" style="color:#7C3AED"></i> General</span></div>
        <div class="admin-card-body">
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Site Name</label><input type="text" name="site_name" class="form-control" value="<?= e($g('site_name','Ratna Graphix')) ?>"></div>
            <div class="col-md-6"><label class="form-label">Tagline</label><input type="text" name="site_tagline" class="form-control" value="<?= e($g('site_tagline','Premium Personalised Gifts')) ?>"></div>
            <div class="col-md-6">
              <label class="form-label">Site Logo</label>
              <?php if ($g('site_logo')): ?>
              <div class="mb-2"><img src="<?= e($g('site_logo')) ?>" alt="Logo" style="height:48px;border-radius:8px;border:1px solid #E5E7EB"></div>
              <?php endif; ?>
              <input type="file" name="site_logo" class="form-control" accept="image/*">
            </div>
            <div class="col-md-6"><label class="form-label">Products Per Page</label><input type="number" name="products_per_page" class="form-control" value="<?= e($g('products_per_page','24')) ?>" min="6" max="96"></div>
            <div class="col-md-6"><label class="form-label">Currency Symbol</label><input type="text" name="currency_symbol" class="form-control" value="<?= e($g('currency_symbol','₹')) ?>"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Contact -->
    <div class="col-12">
      <div class="admin-card">
        <div class="admin-card-header"><span class="admin-card-title"><i class="bi bi-telephone-fill" style="color:#2563EB"></i> Contact Info</span></div>
        <div class="admin-card-body">
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="site_email" class="form-control" value="<?= e($g('site_email')) ?>"></div>
            <div class="col-md-6"><label class="form-label">Admin Email</label><input type="email" name="admin_email" class="form-control" value="<?= e($g('admin_email')) ?>"></div>
            <div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="site_phone" class="form-control" value="<?= e($g('site_phone')) ?>"></div>
            <div class="col-md-6"><label class="form-label">WhatsApp Number (with country code, e.g. 919876543210)</label><input type="text" name="site_whatsapp" class="form-control" value="<?= e($g('site_whatsapp')) ?>"></div>
            <div class="col-12"><label class="form-label">Address</label><textarea name="site_address" class="form-control" rows="2"><?= e($g('site_address')) ?></textarea></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Social Media -->
    <div class="col-12">
      <div class="admin-card">
        <div class="admin-card-header"><span class="admin-card-title"><i class="bi bi-share-fill" style="color:#FF4DA6"></i> Social Media</span></div>
        <div class="admin-card-body">
          <div class="row g-3">
            <div class="col-md-4"><label class="form-label"><i class="bi bi-facebook text-primary"></i> Facebook URL</label><input type="url" name="site_facebook" class="form-control" value="<?= e($g('site_facebook')) ?>"></div>
            <div class="col-md-4"><label class="form-label"><i class="bi bi-instagram" style="color:#E1306C"></i> Instagram URL</label><input type="url" name="site_instagram" class="form-control" value="<?= e($g('site_instagram')) ?>"></div>
            <div class="col-md-4"><label class="form-label"><i class="bi bi-youtube text-danger"></i> YouTube URL</label><input type="url" name="site_youtube" class="form-control" value="<?= e($g('site_youtube')) ?>"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- SEO -->
    <div class="col-12">
      <div class="admin-card">
        <div class="admin-card-header"><span class="admin-card-title"><i class="bi bi-search" style="color:#059669"></i> SEO / Meta</span></div>
        <div class="admin-card-body">
          <div class="row g-3">
            <div class="col-12"><label class="form-label">Meta Title</label><input type="text" name="meta_title" class="form-control" value="<?= e($g('meta_title')) ?>"></div>
            <div class="col-12"><label class="form-label">Meta Description</label><textarea name="meta_description" class="form-control" rows="2"><?= e($g('meta_description')) ?></textarea></div>
            <div class="col-12"><label class="form-label">Meta Keywords</label><input type="text" name="meta_keywords" class="form-control" value="<?= e($g('meta_keywords')) ?>"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Announcement Bar -->
    <div class="col-12">
      <div class="admin-card">
        <div class="admin-card-header"><span class="admin-card-title"><i class="bi bi-megaphone-fill" style="color:#F59E0B"></i> Announcement Bar</span></div>
        <div class="admin-card-body">
          <div class="row g-3">
            <div class="col-12"><label class="form-label">Announcement Text (shown at top of site)</label><input type="text" name="announcement_bar" class="form-control" value="<?= e($g('announcement_bar')) ?>" placeholder="🎁 Order via WhatsApp and collect from our store!"></div>
            <div class="col-12"><label style="display:flex;align-items:center;gap:.6rem;cursor:pointer;font-size:.88rem"><input type="checkbox" name="announcement_active" value="1" <?= $g('announcement_active')?'checked':'' ?>> Show announcement bar</label></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Google Maps -->
    <div class="col-12">
      <div class="admin-card">
        <div class="admin-card-header"><span class="admin-card-title"><i class="bi bi-geo-alt-fill" style="color:#EF4444"></i> Google Maps</span></div>
        <div class="admin-card-body">
          <label class="form-label">Google Maps Embed URL (from "Share > Embed a map" &gt; copy src value)</label>
          <input type="url" name="google_maps_embed" class="form-control" value="<?= e($g('google_maps_embed')) ?>" placeholder="https://www.google.com/maps/embed?pb=...">
        </div>
      </div>
    </div>

    <div class="col-12 d-flex justify-content-end">
      <button type="submit" class="btn-admin btn-primary-admin" style="padding:.75rem 2.5rem;font-size:1rem"><i class="bi bi-check-circle-fill"></i> Save Settings</button>
    </div>
  </div>
</form>
<?php echo '</div></div></div><script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js?v=2"></script></body></html>'; ?>

