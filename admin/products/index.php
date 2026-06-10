<?php
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();
$adminTitle    = 'Products';
$adminSubtitle = 'Manage your product catalogue';

$page  = max(1,(int)($_GET['page']??1));
$q     = sanitizeInput($_GET['q']??'');
$catId = (int)($_GET['cat']??0);
$limit = ADMIN_PER_PAGE;

$where  = ['p.is_active IN (0,1)'];
$params = [];
if ($q)     { $where[] = '(p.name LIKE ? OR p.code LIKE ?)'; $params[] = "%$q%"; $params[] = "%$q%"; }
if ($catId) { $where[] = 'p.category_id = ?'; $params[] = $catId; }

$countSql = "SELECT COUNT(*) FROM products p WHERE " . implode(' AND ', $where);
$stmt = db()->prepare($countSql); $stmt->execute($params); $total = (int)$stmt->fetchColumn();

$params[] = $limit; $params[] = ($page-1)*$limit;
$products = dbRows("SELECT p.*, c.name AS cat FROM products p JOIN categories c ON p.category_id=c.id WHERE " . implode(' AND ', $where) . " ORDER BY p.created_at DESC LIMIT ? OFFSET ?", $params);

$categories = getCategories();
$flash = flash('success');
include __DIR__ . '/../includes/header.php';
?>

<!-- Toolbar -->
<div class="d-flex align-items-center justify-content-between gap-3 mb-4 flex-wrap">
  <div class="d-flex gap-2 flex-wrap">
    <form method="get" class="d-flex gap-2">
      <input type="text" name="q" class="form-control form-control-sm" placeholder="Search products..." value="<?= e($q) ?>" style="width:220px;border-radius:8px">
      <select name="cat" class="form-select form-select-sm" style="width:160px;border-radius:8px">
        <option value="">All Categories</option>
        <?php foreach ($categories as $c): ?>
        <option value="<?= $c['id'] ?>" <?= $catId===$c['id']?'selected':'' ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn-admin btn-view-admin btn-sm-admin"><i class="bi bi-search"></i></button>
      <?php if ($q||$catId): ?><a href="index.php" class="btn-admin btn-sm-admin" style="background:#FEE2E2;color:#DC2626"><i class="bi bi-x"></i></a><?php endif; ?>
    </form>
  </div>
  <div class="d-flex gap-2">
    <a href="add.php" class="btn-admin btn-primary-admin"><i class="bi bi-plus-circle-fill"></i> Add Product</a>
  </div>
</div>

<?php if ($flash): ?>
<div class="alert alert-success alert-dismissible d-flex align-items-center gap-2 mb-3" style="border-radius:10px">
  <i class="bi bi-check-circle-fill"></i> <?= e($flash) ?>
  <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Products Table -->
<div class="admin-card">
  <div class="admin-card-header">
    <span class="admin-card-title"><i class="bi bi-bag-heart-fill" style="color:#FF4DA6"></i> Products (<?= number_format($total) ?>)</span>
    <span style="font-size:.8rem;color:#9CA3AF">Showing <?= (($page-1)*$limit)+1 ?>–<?= min($page*$limit,$total) ?></span>
  </div>
  <div class="table-responsive">
    <table class="admin-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Product</th>
          <th>Code</th>
          <th>Category</th>
          <th>Price</th>
          <th>Flags</th>
          <th>Stock</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($products)): ?>
        <tr><td colspan="9" class="text-center py-4 text-muted">No products found. <a href="add.php">Add one?</a></td></tr>
        <?php else: ?>
        <?php foreach ($products as $p): ?>
        <tr>
          <td style="color:#9CA3AF;font-size:.78rem"><?= $p['id'] ?></td>
          <td>
            <div class="d-flex align-items-center gap-2">
              <img src="<?= e($p['thumbnail'] ?: 'https://placehold.co/44x44/f3e8ff/7c3aed?text=G') ?>" alt="">
              <div>
                <div style="font-weight:600;font-size:.85rem;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= e($p['name']) ?></div>
                <div style="font-size:.7rem;color:#9CA3AF"><?= date('d M Y', strtotime($p['created_at'])) ?></div>
              </div>
            </div>
          </td>
          <td style="font-family:monospace;font-size:.8rem;color:#6B7280"><?= e($p['code']) ?></td>
          <td style="font-size:.82rem"><?= e($p['cat']) ?></td>
          <td>
            <div style="font-weight:700;color:#FF4DA6;font-size:.88rem">₹<?= number_format($p['price']) ?></div>
            <?php if ($p['compare_price'] > $p['price']): ?>
            <div style="font-size:.72rem;text-decoration:line-through;color:#9CA3AF">₹<?= number_format($p['compare_price']) ?></div>
            <?php endif; ?>
          </td>
          <td>
            <div class="d-flex gap-1 flex-wrap">
              <?php if ($p['is_trending']): ?><span class="status-badge" style="background:#FFF0F7;color:#FF4DA6">🔥</span><?php endif; ?>
              <?php if ($p['is_best_seller']): ?><span class="status-badge" style="background:#FEF9EE;color:#D97706">⭐</span><?php endif; ?>
              <?php if ($p['is_new_arrival']): ?><span class="status-badge badge-new">New</span><?php endif; ?>
              <?php if ($p['is_corporate']): ?><span class="status-badge badge-read">Corp</span><?php endif; ?>
            </div>
          </td>
          <td style="font-size:.85rem"><?= $p['stock_qty'] > 0 ? '<span style="color:#10B981;font-weight:600">' . $p['stock_qty'] . '</span>' : '<span style="color:#EF4444">0</span>' ?></td>
          <td>
            <label class="toggle-switch" title="Toggle Active">
              <input type="checkbox" <?= $p['is_active']?'checked':'' ?> onchange="toggleActive('product', <?= $p['id'] ?>, this.checked)">
              <span class="toggle-slider"></span>
            </label>
          </td>
          <td>
            <div class="d-flex gap-1">
              <a href="edit.php?id=<?= $p['id'] ?>" class="btn-admin btn-edit btn-sm-admin" title="Edit"><i class="bi bi-pencil-fill"></i></a>
              <a href="../../product.php?slug=<?= e($p['slug']) ?>" target="_blank" class="btn-admin btn-view-admin btn-sm-admin" title="View"><i class="bi bi-eye-fill"></i></a>
              <button onclick="confirmDelete(<?= $p['id'] ?>, '<?= addslashes(e($p['name'])) ?>')" class="btn-admin btn-delete btn-sm-admin" title="Delete"><i class="bi bi-trash-fill"></i></button>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Pagination -->
<?php if ($total > $limit): ?>
<div class="d-flex justify-content-center mt-3">
  <div class="admin-pagination">
    <?php for ($i=1; $i<=ceil($total/$limit); $i++): ?>
    <a href="?page=<?= $i ?>&q=<?= urlencode($q) ?>&cat=<?= $catId ?>" class="<?= $i===$page?'current':'' ?>"><?= $i ?></a>
    <?php endfor; ?>
  </div>
</div>
<?php endif; ?>

<!-- Delete confirmation modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content" style="border-radius:12px">
      <div class="modal-body text-center p-4">
        <div style="font-size:2rem;color:#EF4444;margin-bottom:.75rem"><i class="bi bi-trash-fill"></i></div>
        <h5 style="font-weight:700">Delete Product?</h5>
        <p id="delete-product-name" style="font-size:.88rem;color:#6B7280;margin-bottom:1.5rem"></p>
        <form id="delete-form" method="post" action="delete.php">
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
function confirmDelete(id, name) {
  document.getElementById('delete-id').value = id;
  document.getElementById('delete-product-name').textContent = '"' + name + '"';
  new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
function toggleActive(type, id, active) {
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

