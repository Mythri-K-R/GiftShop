<?php
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();
$id = (int)($_GET['id']??0);
$p = $id ? dbRow("SELECT * FROM products WHERE id = ?", [$id]) : null;
if (!$p) { flash('success','Product not found.'); redirect(SITE_URL.'/admin/products/index.php'); }
$adminTitle = 'Edit Product: ' . $p['name'];
$categories = dbRows("SELECT * FROM categories WHERE is_active=1 ORDER BY name");
$images = dbRows("SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order", [$id]);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $name     = sanitizeInput($_POST['name']??'');
    $catId    = (int)($_POST['category_id']??0);
    $code     = sanitizeInput($_POST['product_code']??'');
    $price    = (float)($_POST['price']??0);
    $discount = (int)($_POST['discount_percent']??0);
    $desc     = sanitizeInput($_POST['description']??'');
    $features = sanitizeInput($_POST['features']??'');
    $material = sanitizeInput($_POST['material']??'');
    $dims     = sanitizeInput($_POST['dimensions']??'');
    $weight   = sanitizeInput($_POST['weight']??'');
    $colors   = sanitizeInput($_POST['colors']??'');
    $sizes    = sanitizeInput($_POST['sizes']??'');
    $moq      = (int)($_POST['min_order_qty']??1);
    $stock    = (int)($_POST['stock']??0);
    $metaT    = sanitizeInput($_POST['meta_title']??'');
    $metaD    = sanitizeInput($_POST['meta_desc']??'');
    $trending = isset($_POST['is_trending'])?1:0;
    $bestsel  = isset($_POST['is_bestseller'])?1:0;
    $featured = isset($_POST['is_featured'])?1:0;
    $newArr   = isset($_POST['is_new_arrival'])?1:0;
    $corp     = isset($_POST['is_corporate'])?1:0;
    $festival = isset($_POST['is_festival'])?1:0;
    $custom   = isset($_POST['is_customizable'])?1:0;
    $active   = isset($_POST['is_active'])?1:0;
    $instock  = isset($_POST['in_stock'])?1:0;

    if (!$name) { $error = 'Product name is required.'; }
    elseif (!$catId) { $error = 'Please select a category.'; }
    elseif ($price <= 0) { $error = 'Price must be greater than 0.'; }
    else {
        // Generate slug
        $slug = slugify($name);
        $existing = dbRow("SELECT id FROM products WHERE slug = ? AND id != ?", [$slug,$id]);
        if ($existing) $slug .= '-' . time();

        // Handle primary image
        $imgUrl = $p['image'];
        if (!empty($_FILES['image']['name'])) {
            $up = uploadImage($_FILES['image'], PRODUCT_UPLOADS, 'product');
            if ($up) $imgUrl = 'uploads/products/' . $up;
        } elseif (!empty($_POST['image_url'])) {
            $imgUrl = sanitizeInput($_POST['image_url']);
        }

        dbExec("UPDATE products SET category_id=?,name=?,slug=?,product_code=?,price=?,discount_percent=?,description=?,features=?,material=?,dimensions=?,weight=?,colors=?,sizes=?,min_order_qty=?,stock=?,meta_title=?,meta_desc=?,is_trending=?,is_bestseller=?,is_featured=?,is_new_arrival=?,is_corporate=?,is_festival=?,is_customizable=?,is_active=?,in_stock=?,image=? WHERE id=?",
               [$catId,$name,$slug,$code,$price,$discount,$desc,$features,$material,$dims,$weight,$colors,$sizes,$moq,$stock,$metaT,$metaD,$trending,$bestsel,$featured,$newArr,$corp,$festival,$custom,$active,$instock,$imgUrl,$id]);

        // Handle additional images
        if (!empty($_FILES['extra_images']['name'][0])) {
            foreach ($_FILES['extra_images']['tmp_name'] as $k => $tmp) {
                if (!$_FILES['extra_images']['error'][$k] && $tmp) {
                    $fakeFile = ['name'=>$_FILES['extra_images']['name'][$k],'tmp_name'=>$tmp,'error'=>0,'size'=>$_FILES['extra_images']['size'][$k],'type'=>$_FILES['extra_images']['type'][$k]];
                    $up = uploadImage($fakeFile, PRODUCT_UPLOADS, 'product');
                    if ($up) dbInsert("INSERT INTO product_images (product_id,image,sort_order) VALUES (?,?,0)", [$id,'uploads/products/'.$up]);
                }
            }
        }

        logActivity('edit_product','products',$id,"Edited: $name");
        flash('success',"Product \"$name\" updated.");
        redirect(SITE_URL.'/admin/products/index.php');
    }
}
include __DIR__ . '/../includes/header.php';
?>
<form method="post" enctype="multipart/form-data" class="admin-form">
  <?= csrfField() ?>
  <?php if ($error): ?><div class="alert alert-danger rounded-3 mb-3"><?= e($error) ?></div><?php endif; ?>
  <div class="row g-4">
    <!-- Left column -->
    <div class="col-lg-8">
      <div class="admin-card mb-4">
        <div class="admin-card-header"><span class="admin-card-title"><i class="bi bi-box-seam" style="color:#7C3AED"></i> Basic Info</span></div>
        <div class="admin-card-body">
          <div class="row g-3">
            <div class="col-12"><label class="form-label">Product Name *</label><input type="text" name="name" class="form-control" required value="<?= e($p['name']) ?>"></div>
            <div class="col-md-6"><label class="form-label">Category *</label><select name="category_id" class="form-select" required><?php foreach($categories as $c): ?><option value="<?= $c['id'] ?>" <?= $c['id']==$p['category_id']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-6"><label class="form-label">Product Code / SKU</label><input type="text" name="product_code" class="form-control" value="<?= e($p['product_code']??'') ?>"></div>
            <div class="col-md-6"><label class="form-label">Price (₹) *</label><input type="number" name="price" class="form-control" min="0" step="0.01" required value="<?= $p['price'] ?>"></div>
            <div class="col-md-6"><label class="form-label">Discount %</label><input type="number" name="discount_percent" class="form-control" min="0" max="100" value="<?= $p['discount_percent']??0 ?>"></div>
            <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="4"><?= e($p['description']??'') ?></textarea></div>
            <div class="col-12"><label class="form-label">Features (pipe-separated: Feature 1|Feature 2)</label><input type="text" name="features" class="form-control" value="<?= e($p['features']??'') ?>"></div>
          </div>
        </div>
      </div>

      <div class="admin-card mb-4">
        <div class="admin-card-header"><span class="admin-card-title"><i class="bi bi-rulers" style="color:#2563EB"></i> Details</span></div>
        <div class="admin-card-body">
          <div class="row g-3">
            <div class="col-md-4"><label class="form-label">Material</label><input type="text" name="material" class="form-control" value="<?= e($p['material']??'') ?>"></div>
            <div class="col-md-4"><label class="form-label">Dimensions</label><input type="text" name="dimensions" class="form-control" value="<?= e($p['dimensions']??'') ?>"></div>
            <div class="col-md-4"><label class="form-label">Weight</label><input type="text" name="weight" class="form-control" value="<?= e($p['weight']??'') ?>"></div>
            <div class="col-md-4"><label class="form-label">Colors (comma-separated)</label><input type="text" name="colors" class="form-control" value="<?= e($p['colors']??'') ?>"></div>
            <div class="col-md-4"><label class="form-label">Sizes (comma-separated)</label><input type="text" name="sizes" class="form-control" value="<?= e($p['sizes']??'') ?>"></div>
            <div class="col-md-2"><label class="form-label">Min Order Qty</label><input type="number" name="min_order_qty" class="form-control" min="1" value="<?= $p['min_order_qty']??1 ?>"></div>
            <div class="col-md-2"><label class="form-label">Stock</label><input type="number" name="stock" class="form-control" min="0" value="<?= $p['stock']??0 ?>"></div>
          </div>
        </div>
      </div>

      <div class="admin-card mb-4">
        <div class="admin-card-header"><span class="admin-card-title"><i class="bi bi-search" style="color:#059669"></i> SEO</span></div>
        <div class="admin-card-body">
          <div class="row g-3">
            <div class="col-12"><label class="form-label">Meta Title</label><input type="text" name="meta_title" class="form-control" value="<?= e($p['meta_title']??'') ?>"></div>
            <div class="col-12"><label class="form-label">Meta Description</label><textarea name="meta_desc" class="form-control" rows="2"><?= e($p['meta_desc']??'') ?></textarea></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Right column -->
    <div class="col-lg-4">
      <div class="admin-card mb-4">
        <div class="admin-card-header"><span class="admin-card-title"><i class="bi bi-image" style="color:#F59E0B"></i> Images</span></div>
        <div class="admin-card-body">
          <?php if ($p['image']): ?><img src="<?= e($p['image']) ?>" alt="Current" style="width:100%;max-height:180px;object-fit:cover;border-radius:10px;margin-bottom:.75rem"><? endif; ?>
          <label class="form-label">Replace Main Image</label>
          <input type="file" name="image" class="form-control mb-2" accept="image/*">
          <label class="form-label">Or Image URL</label>
          <input type="text" name="image_url" class="form-control mb-3" placeholder="https://..." value="<?= e($p['image']) ?>">
          <?php if ($images): ?>
          <div style="font-size:.82rem;font-weight:600;margin-bottom:.4rem">Additional Images</div>
          <div class="d-flex flex-wrap gap-1 mb-2">
            <?php foreach($images as $img): ?>
            <div style="position:relative">
              <img src="<?= e($img['image']) ?>" style="width:56px;height:56px;object-fit:cover;border-radius:6px">
              <form method="post" action="../../api/toggle.php" style="position:absolute;top:-6px;right:-6px">
                <?= csrfField() ?><input type="hidden" name="type" value="product_image"><input type="hidden" name="id" value="<?= $img['id'] ?>">
              </form>
            </div>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
          <label class="form-label">Add More Images</label>
          <input type="file" name="extra_images[]" class="form-control" accept="image/*" multiple>
        </div>
      </div>

      <div class="admin-card mb-4">
        <div class="admin-card-header"><span class="admin-card-title"><i class="bi bi-tags-fill" style="color:#FF4DA6"></i> Flags</span></div>
        <div class="admin-card-body">
          <?php $flags=[['is_trending','Trending','fire'],['is_bestseller','Best Seller','star-fill'],['is_featured','Featured','bookmark-fill'],['is_new_arrival','New Arrival','lightning-fill'],['is_corporate','Corporate Gift','briefcase-fill'],['is_festival','Festival Special','balloon-fill'],['is_customizable','Customizable','palette-fill'],['is_active','Active','check-circle-fill'],['in_stock','In Stock','box-seam']]; ?>
          <?php foreach($flags as [$key,$label,$icon]): ?>
          <label style="display:flex;align-items:center;gap:.5rem;margin-bottom:.5rem;cursor:pointer;font-size:.85rem">
            <input type="checkbox" name="<?= $key ?>" value="1" <?= ($p[$key]??0)?'checked':'' ?>> <i class="bi bi-<?= $icon ?>"></i> <?= $label ?>
          </label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="d-flex gap-2">
        <button type="submit" class="btn-admin btn-primary-admin flex-fill justify-content-center"><i class="bi bi-check-circle-fill"></i> Update</button>
        <a href="index.php" class="btn-admin" style="background:#F3F4F6;color:#374151">Cancel</a>
      </div>
    </div>
  </div>
</form>
<?php echo '</div></div></div><script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js?v=2"></script></body></html>'; ?>

