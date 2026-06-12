<?php
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();
$adminTitle = 'Add Product';
$categories = getAllCategories();
$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $name      = sanitizeInput($_POST['name'] ?? '');
    $catId     = (int)($_POST['category_id'] ?? 0);
    $code      = strtoupper(sanitizeInput($_POST['code'] ?? ''));
    $price     = (float)($_POST['price'] ?? 0);
    $compPrice = (float)($_POST['compare_price'] ?? 0) ?: null;
    $desc      = sanitizeInput($_POST['description'] ?? '');
    $features  = sanitizeInput($_POST['features'] ?? '');
    $material  = sanitizeInput($_POST['material'] ?? '');
    $dims      = sanitizeInput($_POST['dimensions'] ?? '');
    $weight    = sanitizeInput($_POST['weight'] ?? '');
    $colors    = sanitizeInput($_POST['colors'] ?? '');
    $sizes     = sanitizeInput($_POST['sizes'] ?? '');
    $tags      = sanitizeInput($_POST['tags'] ?? '');
    $stock     = (int)($_POST['stock_qty'] ?? 100);
    $trending  = isset($_POST['is_trending']) ? 1 : 0;
    $best      = isset($_POST['is_best_seller']) ? 1 : 0;
    $featured  = isset($_POST['is_featured']) ? 1 : 0;
    $newArr    = isset($_POST['is_new_arrival']) ? 1 : 0;
    $recommend = isset($_POST['is_recommended']) ? 1 : 0;
    $festival  = isset($_POST['is_festival']) ? 1 : 0;
    $corporate = isset($_POST['is_corporate']) ? 1 : 0;
    $custom    = isset($_POST['is_customizable']) ? 1 : 0;
    $active    = isset($_POST['is_active']) ? 1 : 0;
    $metaTitle = sanitizeInput($_POST['meta_title'] ?? '');
    $metaDesc  = sanitizeInput($_POST['meta_desc'] ?? '');

    if (!$name || !$catId || !$code || $price <= 0) {
        $error = 'Name, category, code, and price are required.';
    } else {
        $slug = slugify($name);
        // Ensure unique slug
        $existing = dbRow("SELECT id FROM products WHERE slug = ?", [$slug]);
        if ($existing) $slug .= '-' . time();

        // Handle thumbnail upload
        $thumbnail = '';
        if (!empty($_FILES['thumbnail']['name'])) {
            $uploaded = uploadImage($_FILES['thumbnail'], PRODUCT_UPLOADS, 'prod');
            if ($uploaded) $thumbnail = 'uploads/products/' . $uploaded;
            else $error = 'Image upload failed. ';
        }
        if (!$thumbnail) $thumbnail = sanitizeInput($_POST['thumbnail_url'] ?? '');

        if (!$error) {
            try {
                $id = dbInsert("INSERT INTO products (category_id,name,slug,code,price,compare_price,description,features,material,dimensions,weight,colors,sizes,tags,stock_qty,is_trending,is_best_seller,is_featured,is_new_arrival,is_recommended,is_festival,is_corporate,is_customizable,is_active,thumbnail,meta_title,meta_desc) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
                [$catId,$name,$slug,$code,$price,$compPrice,$desc,$features,$material,$dims,$weight,$colors,$sizes,$tags,$stock,$trending,$best,$featured,$newArr,$recommend,$festival,$corporate,$custom,$active,$thumbnail,$metaTitle,$metaDesc]);
                logActivity('add_product','products',$id,"Added product: $name");
                flash('success',"Product \"$name\" added successfully!");
                redirect(SITE_URL . '/admin/products/index.php');
            } catch (Exception $e) {
                $error = 'Failed to save product: ' . $e->getMessage();
            }
        }
    }
}
include __DIR__ . '/../includes/header.php';
?>

<form method="post" enctype="multipart/form-data" class="admin-form">
  <?= csrfField() ?>
  <div class="row g-4">
    <!-- Main fields -->
    <div class="col-lg-8">
      <div class="admin-card mb-3">
        <div class="admin-card-header">
          <span class="admin-card-title"><i class="bi bi-bag-plus-fill" style="color:#FF4DA6"></i> Product Information</span>
        </div>
        <div class="admin-card-body">
          <?php if ($error): ?><div class="alert alert-danger mb-3 rounded-3"><?= e($error) ?></div><?php endif; ?>
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label">Product Name <span class="text-danger">*</span></label>
              <input type="text" name="name" class="form-control" placeholder="e.g. Magic Color Changing Mug" value="<?= e($_POST['name']??'') ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Product Code <span class="text-danger">*</span></label>
              <input type="text" name="code" class="form-control" placeholder="e.g. MUG-001" value="<?= e($_POST['code']??'') ?>" required style="font-family:monospace">
            </div>
            <div class="col-md-6">
              <label class="form-label">Category <span class="text-danger">*</span></label>
              <select name="category_id" class="form-select" required>
                <option value="">Select Category</option>
                <?php 
                $selectedCat = $_POST['category_id'] ?? $_GET['category_id'] ?? '';
                foreach ($categories as $c): 
                  $prefix = $c['parent_id'] ? '-- ' : '';
                ?>
                <option value="<?= $c['id'] ?>" <?= $selectedCat == $c['id'] ? 'selected' : '' ?>><?= $prefix ?><?= e($c['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Price (₹) <span class="text-danger">*</span></label>
              <input type="number" name="price" class="form-control" placeholder="299" min="0" step="0.01" value="<?= e($_POST['price']??'') ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Compare Price (₹) <small class="text-muted">(original/MRP)</small></label>
              <input type="number" name="compare_price" class="form-control" placeholder="499" min="0" step="0.01" value="<?= e($_POST['compare_price']??'') ?>">
            </div>
            <div class="col-12">
              <label class="form-label">Description</label>
              <textarea name="description" class="form-control" rows="4" placeholder="Describe the product..."><?= e($_POST['description']??'') ?></textarea>
            </div>
            <div class="col-12">
              <label class="form-label">Features <small class="text-muted">(separate with | pipe)</small></label>
              <input type="text" name="features" class="form-control" placeholder="Feature 1|Feature 2|Feature 3" value="<?= e($_POST['features']??'') ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label">Material</label>
              <input type="text" name="material" class="form-control" placeholder="Ceramic" value="<?= e($_POST['material']??'') ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label">Dimensions</label>
              <input type="text" name="dimensions" class="form-control" placeholder="10x8x12 cm" value="<?= e($_POST['dimensions']??'') ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label">Weight</label>
              <input type="text" name="weight" class="form-control" placeholder="350g" value="<?= e($_POST['weight']??'') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Colors <small class="text-muted">(comma separated)</small></label>
              <input type="text" name="colors" class="form-control" placeholder="Red, Blue, White" value="<?= e($_POST['colors']??'') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Sizes <small class="text-muted">(comma separated)</small></label>
              <input type="text" name="sizes" class="form-control" placeholder="S, M, L, XL" value="<?= e($_POST['sizes']??'') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Stock Quantity</label>
              <input type="number" name="stock_qty" class="form-control" value="<?= e($_POST['stock_qty']??100) ?>" min="0">
            </div>
            <div class="col-md-6">
              <label class="form-label">Tags <small class="text-muted">(comma separated)</small></label>
              <input type="text" name="tags" class="form-control" placeholder="gift, mug, photo, custom" value="<?= e($_POST['tags']??'') ?>">
            </div>
          </div>
        </div>
      </div>

      <!-- SEO -->
      <div class="admin-card">
        <div class="admin-card-header">
          <span class="admin-card-title"><i class="bi bi-search" style="color:#2563EB"></i> SEO</span>
        </div>
        <div class="admin-card-body">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label">Meta Title</label>
              <input type="text" name="meta_title" class="form-control" placeholder="Leave blank to auto-generate" value="<?= e($_POST['meta_title']??'') ?>">
            </div>
            <div class="col-12">
              <label class="form-label">Meta Description</label>
              <textarea name="meta_desc" class="form-control" rows="2" placeholder="Brief description for search engines"><?= e($_POST['meta_desc']??'') ?></textarea>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
      <!-- Image Upload -->
      <div class="admin-card mb-3">
        <div class="admin-card-header">
          <span class="admin-card-title"><i class="bi bi-image" style="color:#7C3AED"></i> Thumbnail</span>
        </div>
        <div class="admin-card-body">
          <div class="mb-3">
            <label class="form-label">Upload Image</label>
            <input type="file" name="thumbnail" class="form-control" accept="image/*" onchange="previewImage(this)">
            <div id="img-preview" class="mt-2"></div>
          </div>
          <div>
            <label class="form-label">Or Image URL</label>
            <input type="text" name="thumbnail_url" class="form-control" placeholder="https://..." value="<?= e($_POST['thumbnail_url']??'') ?>">
          </div>
        </div>
      </div>

      <!-- Flags -->
      <div class="admin-card mb-3">
        <div class="admin-card-header">
          <span class="admin-card-title"><i class="bi bi-tags-fill" style="color:#F59E0B"></i> Product Flags</span>
        </div>
        <div class="admin-card-body">
          <?php
          $flags = [
            'is_trending'    => ['🔥','Trending'],
            'is_best_seller' => ['⭐','Best Seller'],
            'is_featured'    => ['💎','Featured'],
            'is_new_arrival' => ['✨','New Arrival'],
            'is_recommended' => ['👍','Recommended'],
            'is_festival'    => ['🎉','Festival Gift'],
            'is_corporate'   => ['💼','Corporate Gift'],
            'is_customizable'=> ['🎨','Customizable'],
          ];
          foreach ($flags as $k => $f): ?>
          <label style="display:flex;align-items:center;gap:.6rem;padding:.3rem 0;cursor:pointer;font-size:.88rem">
            <input type="checkbox" name="<?= $k ?>" value="1"
                   <?= (isset($_POST[$k]) || ($k==='is_new_arrival'&&!isset($_POST['submitted']))) ? 'checked' : '' ?>>
            <?= $f[0] ?> <?= $f[1] ?>
          </label>
          <?php endforeach; ?>
          <hr class="my-2">
          <label style="display:flex;align-items:center;gap:.6rem;padding:.3rem 0;cursor:pointer;font-size:.88rem">
            <input type="checkbox" name="is_active" value="1" checked>
            ✅ Active (visible on site)
          </label>
          <input type="hidden" name="submitted" value="1">
        </div>
      </div>

      <!-- Submit -->
      <div class="d-flex gap-2">
        <button type="submit" class="btn-admin btn-primary-admin flex-fill justify-content-center">
          <i class="bi bi-check-circle-fill"></i> Add Product
        </button>
        <a href="index.php" class="btn-admin" style="background:#F3F4F6;color:#374151">Cancel</a>
      </div>
    </div>
  </div>
</form>

<script>
function previewImage(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => {
      document.getElementById('img-preview').innerHTML =
        '<img src="' + e.target.result + '" style="width:100%;max-height:150px;object-fit:contain;border-radius:8px;border:1px solid #E5E7EB">';
    };
    reader.readAsDataURL(input.files[0]);
  }
}
</script>

<?php
echo '</div></div></div>';
echo '<script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js?v=2"></script>';
echo '</body></html>';
?>

