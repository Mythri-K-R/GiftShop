<?php
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();
$adminTitle = 'Add Category';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $name  = sanitizeInput($_POST['name']??'');
    $desc  = sanitizeInput($_POST['description']??'');
    $icon  = sanitizeInput($_POST['icon']??'bi-gift');
    $color = sanitizeInput($_POST['color']??'#7C3AED');
    $order = (int)($_POST['display_order']??0);
    $parentId = !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null;
    $active = isset($_POST['is_active']) ? 1 : 0;

    if (!$name) { $error = 'Category name is required.'; }
    else {
        $slug = slugify($name);
        $existing = dbRow("SELECT id FROM categories WHERE slug = ?", [$slug]);
        if ($existing) $slug .= '-' . time();

        $imgUrl = '';
        if (!empty($_FILES['image']['name'])) {
            $up = uploadImage($_FILES['image'], CATEGORY_UPLOADS, 'cat');
            if ($up) $imgUrl = 'uploads/categories/' . $up;
        }
        if (!$imgUrl) $imgUrl = sanitizeInput($_POST['image_url']??'');

        dbInsert("INSERT INTO categories (name,slug,description,image,icon,color,display_order,is_active,parent_id) VALUES (?,?,?,?,?,?,?,?,?)",
                 [$name,$slug,$desc,$imgUrl,$icon,$color,$order,$active,$parentId]);
        logActivity('add_category','categories',null,"Added category: $name");
        flash('success',"Category \"$name\" added successfully!");
        redirect(SITE_URL.'/admin/categories/index.php');
    }
}
include __DIR__ . '/../includes/header.php';
?>
<form method="post" enctype="multipart/form-data" class="admin-form">
  <?= csrfField() ?>
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="admin-card">
        <div class="admin-card-header"><span class="admin-card-title"><i class="bi bi-grid-fill" style="color:#7C3AED"></i> Category Details</span></div>
        <div class="admin-card-body">
          <?php if ($error): ?><div class="alert alert-danger rounded-3 mb-3"><?= e($error) ?></div><?php endif; ?>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Category Name <span class="text-danger">*</span></label>
              <input type="text" name="name" class="form-control" placeholder="e.g. Photo Mugs" value="<?= e($_POST['name']??'') ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Parent Category</label>
              <select name="parent_id" class="form-select">
                <option value="">None (Top-Level Category)</option>
                <?php
                $allCats = dbRows("SELECT * FROM categories WHERE parent_id IS NULL AND is_active = 1 ORDER BY name ASC");
                $selectedParent = $_POST['parent_id'] ?? $_GET['parent_id'] ?? '';
                foreach ($allCats as $c): ?>
                  <option value="<?= $c['id'] ?>" <?= $selectedParent == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label">Description</label>
              <textarea name="description" class="form-control" rows="3" placeholder="Brief description of this category"><?= e($_POST['description']??'') ?></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label">Bootstrap Icon Class</label>
              <input type="text" name="icon" class="form-control" placeholder="bi-cup-hot" value="<?= e($_POST['icon']??'bi-gift') ?>">
              <div class="form-text">From <a href="https://icons.getbootstrap.com" target="_blank">Bootstrap Icons</a></div>
            </div>
            <div class="col-md-3">
              <label class="form-label">Theme Color</label>
              <input type="color" name="color" class="form-control form-control-color w-100" value="<?= e($_POST['color']??'#7C3AED') ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Display Order</label>
              <input type="number" name="display_order" class="form-control" value="<?= e($_POST['display_order']??0) ?>" min="0">
            </div>
            <div class="col-12">
              <label class="form-label">Category Image</label>
              <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(this,'prev')">
              <div id="prev" class="mt-2"></div>
              <div class="mt-2">
                <label class="form-label">Or Image URL</label>
                <input type="text" name="image_url" class="form-control" placeholder="https://..." value="<?= e($_POST['image_url']??'') ?>">
              </div>
            </div>
            <div class="col-12">
              <label style="display:flex;align-items:center;gap:.6rem;cursor:pointer;font-size:.88rem">
                <input type="checkbox" name="is_active" value="1" checked> ✅ Active (visible on site)
              </label>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="d-flex gap-2">
        <button type="submit" class="btn-admin btn-primary-admin flex-fill justify-content-center"><i class="bi bi-check-circle-fill"></i> Add Category</button>
        <a href="../products/index.php" class="btn-admin" style="background:#F3F4F6;color:#374151">Cancel</a>
      </div>
    </div>
  </div>
</form>
<script>
function previewImage(input, previewId) {
  if (input.files && input.files[0]) {
    const r = new FileReader();
    r.onload = e => { document.getElementById(previewId).innerHTML = '<img src="' + e.target.result + '" style="max-height:150px;border-radius:8px;border:1px solid #E5E7EB">'; };
    r.readAsDataURL(input.files[0]);
  }
}
</script>
<?php echo '</div></div></div><script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js?v=2"></script></body></html>'; ?>

