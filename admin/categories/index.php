<?php
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();
$adminTitle = 'Categories';
$flash = flash('success');
$categories = dbRows("SELECT c.*, COUNT(p.id) AS product_count FROM categories c LEFT JOIN products p ON p.category_id=c.id AND p.is_active=1 GROUP BY c.id ORDER BY c.display_order ASC");
include __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <div style="font-size:.88rem;color:#9CA3AF"><?= count($categories) ?> categories</div>
  <a href="add.php" class="btn-admin btn-primary-admin"><i class="bi bi-plus-circle-fill"></i> Add Category</a>
</div>

<?php if ($flash): ?>
<div class="alert alert-success alert-dismissible d-flex align-items-center gap-2 mb-3" style="border-radius:10px">
  <i class="bi bi-check-circle-fill"></i> <?= e($flash) ?>
  <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="admin-card">
  <div class="table-responsive">
    <table class="admin-table">
      <thead><tr><th>Image</th><th>Name</th><th>Slug</th><th>Products</th><th>Order</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if (empty($categories)): ?>
        <tr><td colspan="7" class="text-center py-4 text-muted">No categories. <a href="add.php">Add one?</a></td></tr>
        <?php else: ?>
        <?php foreach ($categories as $cat): ?>
        <tr>
          <td><img src="<?= e($cat['image'] ?: 'https://placehold.co/44x44/f3e8ff/7c3aed?text=Cat') ?>" alt="<?= e($cat['name']) ?>"></td>
          <td>
            <div style="font-weight:700;font-size:.9rem"><?= e($cat['name']) ?></div>
            <?php if ($cat['description']): ?>
            <div style="font-size:.75rem;color:#9CA3AF;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= e($cat['description']) ?></div>
            <?php endif; ?>
          </td>
          <td style="font-family:monospace;font-size:.8rem;color:#6B7280"><?= e($cat['slug']) ?></td>
          <td><span style="font-weight:700;color:#7C3AED"><?= $cat['product_count'] ?></span></td>
          <td><?= $cat['display_order'] ?></td>
          <td>
            <label class="toggle-switch">
              <input type="checkbox" <?= $cat['is_active']?'checked':'' ?> onchange="toggleActive('category', <?= $cat['id'] ?>, this.checked)">
              <span class="toggle-slider"></span>
            </label>
          </td>
          <td>
            <div class="d-flex gap-1">
              <a href="edit.php?id=<?= $cat['id'] ?>" class="btn-admin btn-edit btn-sm-admin"><i class="bi bi-pencil-fill"></i></a>
              <a href="../../category.php?slug=<?= e($cat['slug']) ?>" target="_blank" class="btn-admin btn-view-admin btn-sm-admin"><i class="bi bi-eye-fill"></i></a>
              <button onclick="confirmDelete(<?= $cat['id'] ?>, '<?= addslashes(e($cat['name'])) ?>')" class="btn-admin btn-delete btn-sm-admin"><i class="bi bi-trash-fill"></i></button>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content" style="border-radius:12px">
      <div class="modal-body text-center p-4">
        <div style="font-size:2rem;color:#EF4444;margin-bottom:.75rem"><i class="bi bi-trash-fill"></i></div>
        <h5 style="font-weight:700">Delete Category?</h5>
        <p id="del-name" style="font-size:.88rem;color:#6B7280;margin-bottom:1.5rem"></p>
        <form method="post" action="delete.php">
          <?= csrfField() ?>
          <input type="hidden" name="id" id="del-id">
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
  document.getElementById('del-id').value = id;
  document.getElementById('del-name').textContent = '"' + name + '"';
  new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
function toggleActive(type, id, active) {
  fetch('../../api/toggle.php', {method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({type,id,active})}).catch(()=>{});
}
</script>
<?php echo '</div></div></div><script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js?v=2"></script></body></html>'; ?>

