<?php
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();
$id = (int)($_GET['id']??0);
$cat = $id ? dbRow("SELECT * FROM categories WHERE id = ?", [$id]) : null;
if (!$cat) { flash('success','Category not found.'); redirect(SITE_URL.'/admin/categories/index.php'); }
$adminTitle = 'Edit Category: ' . $cat['name'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $name  = sanitizeInput($_POST['name']??'');
    $desc  = sanitizeInput($_POST['description']??'');
    $icon  = sanitizeInput($_POST['icon_class']??'bi-gift');
    $color = sanitizeInput($_POST['color']??'#FF4DA6');
    $order = (int)($_POST['display_order']??0);
    $active= isset($_POST['is_active'])?1:0;

    if (!$name) { $error = 'Category name is required.'; }
    else {
        $slug = slugify($name);
        $existing = dbRow("SELECT id FROM categories WHERE slug = ? AND id != ?", [$slug,$id]);
        if ($existing) $slug .= '-' . time();

        $imgUrl = $cat['image'];
        if (!empty($_FILES['image']['name'])) {
            $up = uploadImage($_FILES['image'], CATEGORY_UPLOADS, 'cat');
            if ($up) $imgUrl = 'uploads/categories/' . $up;
        } elseif (!empty($_POST['image_url'])) {
            $imgUrl = sanitizeInput($_POST['image_url']);
        }

        dbExec("UPDATE categories SET name=?,slug=?,description=?,image=?,icon_class=?,color=?,display_order=?,is_active=? WHERE id=?",
               [$name,$slug,$desc,$imgUrl,$icon,$color,$order,$active,$id]);
        logActivity('edit_category','categories',$id,"Edited: $name");
        flash('success',"Category \"$name\" updated.");
        redirect(SITE_URL.'/admin/categories/index.php');
    }
}
include __DIR__ . '/../includes/header.php';
?>
<form method="post" enctype="multipart/form-data" class="admin-form">
  <?= csrfField() ?>
  <?php if ($error): ?><div class="alert alert-danger rounded-3 mb-3"><?= e($error) ?></div><?php endif; ?>
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="admin-card">
        <div class="admin-card-header"><span class="admin-card-title"><i class="bi bi-folder-fill" style="color:#7C3AED"></i> Category Details</span></div>
        <div class="admin-card-body">
          <div class="row g-3">
            <div class="col-md-8"><label class="form-label">Category Name *</label><input type="text" name="name" class="form-control" required value="<?= e($cat['name']) ?>"></div>
            <div class="col-md-4"><label class="form-label">Display Order</label><input type="number" name="display_order" class="form-control" value="<?= $cat['display_order']??0 ?>"></div>
            <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"><?= e($cat['description']??'') ?></textarea></div>
            <div class="col-md-6">
              <label class="form-label">Bootstrap Icon Class</label>
              <input type="text" name="icon_class" class="form-control" value="<?= e($cat['icon_class']??'bi-gift') ?>" placeholder="bi-gift">
              <div class="form-text">e.g. bi-mug-hot, bi-gift, bi-camera. See <a href="https://icons.getbootstrap.com" target="_blank">Bootstrap Icons</a></div>
            </div>
            <div class="col-md-6"><label class="form-label">Theme Color</label><input type="color" name="color" class="form-control form-control-color" value="<?= e($cat['color']??'#FF4DA6') ?>"></div>
            <div class="col-12">
              <?php if ($cat['image']): ?><img src="<?= e($cat['image']) ?>" alt="Current" style="height:80px;border-radius:8px;margin-bottom:.5rem"><br><?php endif; ?>
              <label class="form-label">Upload New Image</label>
              <input type="file" name="image" class="form-control mb-2" accept="image/*">
              <label class="form-label">Or Image URL</label>
              <input type="text" name="image_url" class="form-control" value="<?= e($cat['image']) ?>">
            </div>
            <div class="col-12"><label style="display:flex;align-items:center;gap:.6rem;cursor:pointer;font-size:.88rem"><input type="checkbox" name="is_active" value="1" <?= $cat['is_active']?'checked':'' ?>> Active</label></div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="d-flex gap-2">
        <button type="submit" class="btn-admin btn-primary-admin flex-fill justify-content-center"><i class="bi bi-check-circle-fill"></i> Update</button>
        <a href="index.php" class="btn-admin" style="background:#F3F4F6;color:#374151">Cancel</a>
      </div>
    </div>
  </div>
</form>
<?php echo '</div></div></div><script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js?v=2"></script></body></html>'; ?>

