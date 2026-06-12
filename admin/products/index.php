<?php
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();

$catId = (int)($_GET['cat_id'] ?? 0);
$q     = sanitizeInput($_GET['q'] ?? '');

// Handle Breadcrumbs
$breadcrumbs = [];
$currentCat = null;
if ($catId > 0) {
    $currentCat = dbRow("SELECT * FROM categories WHERE id = ?", [$catId]);
    if ($currentCat) {
        $breadcrumbs[] = $currentCat;
        if ($currentCat['parent_id']) {
            $parent = dbRow("SELECT * FROM categories WHERE id = ?", [$currentCat['parent_id']]);
            if ($parent) array_unshift($breadcrumbs, $parent);
        }
    } else {
        $catId = 0; // Invalid category, go to root
    }
}

$adminTitle    = 'Catalogue Explorer';
$adminSubtitle = $currentCat ? 'Browsing: ' . $currentCat['name'] : 'Root Directory';

// Fetch Folders (Categories)
$folderWhere = "parent_id " . ($catId > 0 ? "= " . $catId : "IS NULL");
$folderParams = [];
if ($q) {
    $folderWhere .= " AND name LIKE ?";
    $folderParams[] = "%$q%";
}
$folders = dbRows("SELECT c.*, 
    (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) as direct_products,
    (SELECT COUNT(*) FROM categories sub WHERE sub.parent_id = c.id) as sub_folders
    FROM categories c WHERE $folderWhere ORDER BY display_order ASC", $folderParams);

// Fetch Files (Products)
$files = [];
if ($catId > 0 || $q) {
    $fileWhere = $catId > 0 ? "p.category_id = $catId" : "1=1";
    $fileParams = [];
    if ($q) {
        $fileWhere .= " AND (p.name LIKE ? OR p.code LIKE ?)";
        $fileParams[] = "%$q%";
        $fileParams[] = "%$q%";
    }
    // Only show products if we are inside a category, OR if we are searching (then show all matching products)
    if ($catId > 0 || $q) {
        $files = dbRows("SELECT p.*, c.name AS cat FROM products p JOIN categories c ON p.category_id=c.id WHERE $fileWhere ORDER BY p.created_at DESC", $fileParams);
    }
}

$flash = flash('success');
include __DIR__ . '/../includes/header.php';
?>

<!-- Breadcrumb Navigation -->
<nav aria-label="breadcrumb" class="mb-4">
  <ol class="breadcrumb" style="font-size: 1.1rem; font-weight: 600; padding: 12px 16px; background: #fff; border-radius: 8px; border: 1px solid var(--border);">
    <li class="breadcrumb-item"><a href="index.php" style="color: var(--purple); text-decoration: none;"><i class="bi bi-hdd-fill text-muted"></i> Catalogue Root</a></li>
    <?php foreach ($breadcrumbs as $index => $bc): ?>
        <?php if ($index === count($breadcrumbs) - 1 && !$q): ?>
            <li class="breadcrumb-item active" aria-current="page"><?= e($bc['name']) ?></li>
        <?php else: ?>
            <li class="breadcrumb-item"><a href="index.php?cat_id=<?= $bc['id'] ?>" style="color: var(--purple); text-decoration: none;"><?= e($bc['name']) ?></a></li>
        <?php endif; ?>
    <?php endforeach; ?>
    <?php if ($q): ?>
        <li class="breadcrumb-item active">Search: "<?= e($q) ?>"</li>
    <?php endif; ?>
  </ol>
</nav>

<!-- Toolbar -->
<div class="d-flex align-items-center justify-content-between gap-3 mb-4 flex-wrap">
  <div class="d-flex gap-2 flex-wrap">
    <form method="get" class="d-flex gap-2">
      <?php if ($catId > 0): ?><input type="hidden" name="cat_id" value="<?= $catId ?>"><?php endif; ?>
      <input type="text" name="q" class="form-control form-control-sm" placeholder="Search here..." value="<?= e($q) ?>" style="width:220px;border-radius:8px">
      <button type="submit" class="btn-admin btn-view-admin btn-sm-admin"><i class="bi bi-search"></i></button>
      <?php if ($q): ?><a href="index.php<?= $catId ? '?cat_id='.$catId : '' ?>" class="btn-admin btn-sm-admin" style="background:#FEE2E2;color:#DC2626"><i class="bi bi-x"></i></a><?php endif; ?>
    </form>
  </div>
  <div class="d-flex gap-2">
    <?php if ($catId > 0): ?>
      <a href="../categories/add.php?parent_id=<?= $catId ?>" class="btn-admin" style="background:#F3F4F6;color:#374151"><i class="bi bi-folder-plus"></i> Add Subcategory Here</a>
      <a href="add.php?category_id=<?= $catId ?>" class="btn-admin btn-primary-admin"><i class="bi bi-file-earmark-plus-fill"></i> Add Product Here</a>
    <?php else: ?>
      <a href="../categories/add.php" class="btn-admin btn-primary-admin"><i class="bi bi-folder-plus"></i> Add Main Category</a>
    <?php endif; ?>
  </div>
</div>

<?php if ($flash): ?>
<div class="alert alert-success alert-dismissible d-flex align-items-center gap-2 mb-3" style="border-radius:10px">
  <i class="bi bi-check-circle-fill"></i> <?= e($flash) ?>
  <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Explorer View -->
<div class="admin-card">
  <div class="table-responsive">
    <table class="admin-table table-hover">
      <thead>
        <tr>
          <th style="width: 60px;" class="text-center">Type</th>
          <th>Name</th>
          <th>Info</th>
          <th>Status</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($catId > 0 && !$q): ?>
        <tr onclick="window.location='index.php<?= $currentCat['parent_id'] ? '?cat_id='.$currentCat['parent_id'] : '' ?>'" style="cursor: pointer; background: #FAFAFA;">
          <td class="text-center"><i class="bi bi-arrow-90deg-up" style="color: #9CA3AF; font-size: 1.2rem;"></i></td>
          <td colspan="4"><span style="color: #6B7280; font-weight: 600;">.. (Go Up)</span></td>
        </tr>
        <?php endif; ?>

        <?php if (empty($folders) && empty($files)): ?>
        <tr><td colspan="5" class="text-center py-5 text-muted">
            <i class="bi bi-folder-x" style="font-size: 3rem; color: #D1D5DB; display: block; margin-bottom: 10px;"></i>
            This folder is empty.
        </td></tr>
        <?php endif; ?>

        <!-- Render Folders -->
        <?php foreach ($folders as $folder): ?>
        <tr style="cursor: pointer;" onclick="window.location='index.php?cat_id=<?= $folder['id'] ?>'">
          <td class="text-center">
             <i class="bi bi-folder-fill" style="color: #FCD34D; font-size: 1.8rem; text-shadow: 0 2px 4px rgba(0,0,0,0.1);"></i>
          </td>
          <td>
            <div style="font-weight:700;font-size:.95rem;color: var(--dark);"><?= e($folder['name']) ?></div>
            <div style="font-size:.75rem;color:#9CA3AF;font-family:monospace;">/<?= e($folder['slug']) ?></div>
          </td>
          <td>
            <div style="font-size:.8rem;color:#6B7280; font-weight: 500;">
              <?php if ($catId == 0): ?>
                <span style="color: #8B5CF6;"><i class="bi bi-folder2"></i> <?= $folder['sub_folders'] ?> subfolders</span>
              <?php else: ?>
                <span style="color: #EC4899;"><i class="bi bi-box-seam"></i> <?= $folder['direct_products'] ?> products</span>
              <?php endif; ?>
            </div>
          </td>
          <td onclick="event.stopPropagation();">
            <label class="toggle-switch" title="Toggle Active">
              <input type="checkbox" <?= $folder['is_active']?'checked':'' ?> onchange="toggleActive('category', <?= $folder['id'] ?>, this.checked)">
              <span class="toggle-slider"></span>
            </label>
          </td>
          <td class="text-end" onclick="event.stopPropagation();">
            <div class="d-flex gap-1 justify-content-end">
              <a href="../categories/edit.php?id=<?= $folder['id'] ?>" class="btn-admin btn-edit btn-sm-admin" title="Edit Category"><i class="bi bi-pencil-fill"></i></a>
              <button onclick="confirmDelete(<?= $folder['id'] ?>, '<?= addslashes(e($folder['name'])) ?>', 'category')" class="btn-admin btn-delete btn-sm-admin" title="Delete Category"><i class="bi bi-trash-fill"></i></button>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>

        <!-- Render Files (Products) -->
        <?php foreach ($files as $p): 
            $imgSrc = $p['thumbnail'];
            if ($imgSrc && !str_starts_with($imgSrc, 'http') && !str_starts_with($imgSrc, '/')) {
                $imgSrc = '../../' . $imgSrc;
            }
            $imgSrc = $imgSrc ?: 'https://placehold.co/44x44/f3e8ff/7c3aed?text=P';
        ?>
        <tr>
          <td class="text-center">
             <img src="<?= e($imgSrc) ?>" alt="" style="width: 44px; height: 44px; border-radius: 8px; object-fit: cover; border: 1px solid var(--border);">
          </td>
          <td>
            <div style="font-weight:600;font-size:.9rem;color: var(--dark);"><?= e($p['name']) ?></div>
            <div class="d-flex gap-2 align-items-center mt-1">
              <span style="font-family:monospace;font-size:.72rem;color:#6B7280; background: #F3F4F6; padding: 2px 6px; border-radius: 4px;">#<?= e($p['code']) ?></span>
              <?php if ($q): ?><span class="badge bg-light text-dark" style="font-size: .65rem; border: 1px solid #E5E7EB;"><?= e($p['cat']) ?></span><?php endif; ?>
            </div>
          </td>
          <td>
            <div style="font-weight:800;color:var(--pink);font-size:.95rem">₹<?= number_format($p['price']) ?></div>
            <div style="font-size:.75rem;color:#9CA3AF">Stock: <?= $p['stock_qty'] > 0 ? '<span style="color:#10B981;font-weight:600">' . $p['stock_qty'] . '</span>' : '<span style="color:#EF4444;font-weight:600;">0</span>' ?></div>
          </td>
          <td>
            <label class="toggle-switch" title="Toggle Active">
              <input type="checkbox" <?= $p['is_active']?'checked':'' ?> onchange="toggleActive('product', <?= $p['id'] ?>, this.checked)">
              <span class="toggle-slider"></span>
            </label>
            <div class="d-flex gap-1 mt-2">
              <label title="Trending" style="cursor:pointer;font-size:.75rem;background:#FFF0F7;padding:1px 4px;border-radius:4px;border:1px solid #FF4DA6">
                <input type="checkbox" <?= $p['is_trending']?'checked':'' ?> onchange="toggleFlag('product_trending', <?= $p['id'] ?>, this.checked)"> 🔥
              </label>
              <label title="Best Seller" style="cursor:pointer;font-size:.75rem;background:#FEF9EE;padding:1px 4px;border-radius:4px;border:1px solid #D97706">
                <input type="checkbox" <?= $p['is_best_seller']?'checked':'' ?> onchange="toggleFlag('product_bestseller', <?= $p['id'] ?>, this.checked)"> ⭐
              </label>
              <label title="New" style="cursor:pointer;font-size:.75rem;background:#F0FDF4;padding:1px 4px;border-radius:4px;border:1px solid #10B981">
                <input type="checkbox" <?= $p['is_new_arrival']?'checked':'' ?> onchange="toggleFlag('product_new', <?= $p['id'] ?>, this.checked)"> ✨
              </label>
            </div>
          </td>
          <td class="text-end">
            <div class="d-flex gap-1 justify-content-end">
              <a href="edit.php?id=<?= $p['id'] ?>" class="btn-admin btn-edit btn-sm-admin" title="Edit Product"><i class="bi bi-pencil-fill"></i></a>
              <a href="../../product.php?slug=<?= e($p['slug']) ?>" target="_blank" class="btn-admin btn-view-admin btn-sm-admin" title="View Product"><i class="bi bi-eye-fill"></i></a>
              <button onclick="confirmDelete(<?= $p['id'] ?>, '<?= addslashes(e($p['name'])) ?>', 'product')" class="btn-admin btn-delete btn-sm-admin" title="Delete Product"><i class="bi bi-trash-fill"></i></button>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Delete confirmation modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content" style="border-radius:12px">
      <div class="modal-body text-center p-4">
        <div style="font-size:2rem;color:#EF4444;margin-bottom:.75rem"><i class="bi bi-trash-fill"></i></div>
        <h5 style="font-weight:700" id="del-title">Delete Item?</h5>
        <p id="delete-name" style="font-size:.88rem;color:#6B7280;margin-bottom:1.5rem"></p>
        <form id="delete-form" method="post" action="">
          <?= csrfField() ?>
          <input type="hidden" name="id" id="delete-id">
          <div class="d-flex gap-2 justify-content-center">
            <button type="button" class="btn btn-secondary btn-sm rounded-pill" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-danger btn-sm rounded-pill"><i class="bi bi-trash"></i> Delete</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
function confirmDelete(id, name, type) {
  document.getElementById('delete-id').value = id;
  document.getElementById('delete-name').textContent = '"' + name + '"';
  document.getElementById('del-title').textContent = type === 'category' ? 'Delete Category?' : 'Delete Product?';
  // Point to appropriate delete script
  document.getElementById('delete-form').action = type === 'category' ? '../categories/delete.php' : 'delete.php';
  new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
function toggleActive(type, id, active) {
  fetch('../../api/toggle.php', {
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body:JSON.stringify({type, id, active})
  }).catch(()=>{});
}
function toggleFlag(type, id, active) {
  fetch('../../api/toggle.php', {
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body:JSON.stringify({type, id, active})
  }).catch(()=>{});
}
</script>

<?php
echo '</div></div></div>';
echo '<script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js?v=2"></script>';
echo '</body></html>';
?>
