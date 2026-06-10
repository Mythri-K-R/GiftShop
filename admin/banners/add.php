<?php
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();
$adminTitle = 'Add Banner';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $title    = sanitizeInput($_POST['title']??'');
    $subtitle = sanitizeInput($_POST['subtitle']??'');
    $btnText  = sanitizeInput($_POST['button_text']??'Shop Now');
    $btnLink  = sanitizeInput($_POST['button_link']??'#');
    $overlay  = sanitizeInput($_POST['overlay_color']??'rgba(124,58,237,0.5)');
    $order    = (int)($_POST['display_order']??0);
    $active   = isset($_POST['is_active'])?1:0;
    $start    = sanitizeInput($_POST['start_date']??'') ?: null;
    $end      = sanitizeInput($_POST['end_date']??'') ?: null;

    if (!$title) { $error = 'Banner title is required.'; }
    else {
        $imgUrl = '';
        if (!empty($_FILES['image']['name'])) {
            $up = uploadImage($_FILES['image'], BANNER_UPLOADS, 'banner');
            if ($up) $imgUrl = 'uploads/banners/' . $up;
        }
        if (!$imgUrl) $imgUrl = sanitizeInput($_POST['image_url']??'');
        if (!$imgUrl) { $error = 'Please provide a banner image.'; }
        else {
            dbInsert("INSERT INTO banners (title,subtitle,image,button_text,button_link,overlay_color,display_order,is_active,start_date,end_date) VALUES (?,?,?,?,?,?,?,?,?,?)",
                     [$title,$subtitle,$imgUrl,$btnText,$btnLink,$overlay,$order,$active,$start,$end]);
            logActivity('add_banner','banners',null,"Added banner: $title");
            flash('success',"Banner \"$title\" added.");
            redirect(SITE_URL.'/admin/banners/index.php');
        }
    }
}
include __DIR__ . '/../includes/header.php';
?>
<form method="post" enctype="multipart/form-data" class="admin-form">
  <?= csrfField() ?>
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="admin-card">
        <div class="admin-card-header"><span class="admin-card-title"><i class="bi bi-images" style="color:#2563EB"></i> Banner Details</span></div>
        <div class="admin-card-body">
          <?php if ($error): ?><div class="alert alert-danger rounded-3 mb-3"><?= e($error) ?></div><?php endif; ?>
          <div class="row g-3">
            <div class="col-12"><label class="form-label">Title <span class="text-danger">*</span></label><input type="text" name="title" class="form-control" placeholder="e.g. Personalized Birthday Gifts" value="<?= e($_POST['title']??'') ?>" required></div>
            <div class="col-12"><label class="form-label">Subtitle</label><input type="text" name="subtitle" class="form-control" placeholder="A short tagline for the banner" value="<?= e($_POST['subtitle']??'') ?>"></div>
            <div class="col-md-6"><label class="form-label">Button Text</label><input type="text" name="button_text" class="form-control" value="<?= e($_POST['button_text']??'Shop Now') ?>"></div>
            <div class="col-md-6"><label class="form-label">Button Link</label><input type="text" name="button_link" class="form-control" placeholder="products.php?filter=trending" value="<?= e($_POST['button_link']??'#') ?>"></div>
            <div class="col-md-6"><label class="form-label">Overlay Color</label><input type="text" name="overlay_color" class="form-control" placeholder="rgba(124,58,237,0.5)" value="<?= e($_POST['overlay_color']??'rgba(124,58,237,0.5)') ?>"><div class="form-text">CSS rgba color for image overlay</div></div>
            <div class="col-md-6"><label class="form-label">Display Order</label><input type="number" name="display_order" class="form-control" value="<?= e($_POST['display_order']??0) ?>" min="0"></div>
            <div class="col-md-6"><label class="form-label">Schedule Start Date</label><input type="date" name="start_date" class="form-control" value="<?= e($_POST['start_date']??'') ?>"></div>
            <div class="col-md-6"><label class="form-label">Schedule End Date</label><input type="date" name="end_date" class="form-control" value="<?= e($_POST['end_date']??'') ?>"></div>
            <div class="col-12">
              <label class="form-label">Banner Image (Recommended: 1400×600px)</label>
              <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(this,'prev')">
              <div id="prev" class="mt-2"></div>
              <div class="mt-2"><label class="form-label">Or Image URL</label><input type="text" name="image_url" class="form-control" placeholder="https://..." value="<?= e($_POST['image_url']??'') ?>"></div>
            </div>
            <div class="col-12"><label style="display:flex;align-items:center;gap:.6rem;cursor:pointer;font-size:.88rem"><input type="checkbox" name="is_active" value="1" checked> ✅ Active</label></div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="d-flex gap-2">
        <button type="submit" class="btn-admin btn-primary-admin flex-fill justify-content-center"><i class="bi bi-check-circle-fill"></i> Add Banner</button>
        <a href="index.php" class="btn-admin" style="background:#F3F4F6;color:#374151">Cancel</a>
      </div>
    </div>
  </div>
</form>
<script>function previewImage(input,id){if(input.files&&input.files[0]){const r=new FileReader();r.onload=e=>{document.getElementById(id).innerHTML='<img src="'+e.target.result+'" style="max-height:120px;border-radius:8px;border:1px solid #E5E7EB">';};r.readAsDataURL(input.files[0]);}}</script>
<?php echo '</div></div></div><script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js?v=2"></script></body></html>'; ?>

