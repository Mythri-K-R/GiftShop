<?php
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();
$adminTitle = 'Banners';
$flash = flash('success');
$banners = dbRows("SELECT * FROM banners ORDER BY display_order ASC");
include __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <div style="font-size:.88rem;color:#9CA3AF"><?= count($banners) ?> banners</div>
  <a href="add.php" class="btn-admin btn-primary-admin"><i class="bi bi-plus-circle-fill"></i> Add Banner</a>
</div>
<?php if ($flash): ?><div class="alert alert-success alert-dismissible d-flex gap-2 mb-3" style="border-radius:10px"><i class="bi bi-check-circle-fill"></i> <?= e($flash) ?><button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button></div><?php endif; ?>
<div class="admin-card">
  <div class="table-responsive">
    <table class="admin-table">
      <thead><tr><th>Preview</th><th>Title</th><th>Subtitle</th><th>Button</th><th>Order</th><th>Active</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if (empty($banners)): ?><tr><td colspan="7" class="text-center py-4 text-muted">No banners. <a href="add.php">Add one?</a></td></tr>
        <?php else: ?>
        <?php foreach ($banners as $b): ?>
        <tr>
          <td><img src="<?= e($b['image']) ?>" alt="Banner" style="width:80px;height:44px;object-fit:cover;border-radius:6px"></td>
          <td style="font-weight:600;font-size:.88rem"><?= e(mb_strimwidth($b['title'],0,40,'…')) ?></td>
          <td style="font-size:.82rem;color:#6B7280"><?= e(mb_strimwidth($b['subtitle']??'',0,40,'…')) ?></td>
          <td><a href="<?= e($b['button_link']) ?>" style="font-size:.8rem;color:#7C3AED"><?= e($b['button_text']) ?></a></td>
          <td><?= $b['display_order'] ?></td>
          <td>
            <label class="toggle-switch">
              <input type="checkbox" <?= $b['is_active']?'checked':'' ?> onchange="toggleActive('banner',<?= $b['id'] ?>,this.checked)">
              <span class="toggle-slider"></span>
            </label>
          </td>
          <td>
            <div class="d-flex gap-1">
              <a href="edit.php?id=<?= $b['id'] ?>" class="btn-admin btn-edit btn-sm-admin"><i class="bi bi-pencil-fill"></i></a>
              <button onclick="confirmDelete(<?= $b['id'] ?>,'<?= addslashes(e($b['title'])) ?>')" class="btn-admin btn-delete btn-sm-admin"><i class="bi bi-trash-fill"></i></button>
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
  <div class="modal-dialog modal-dialog-centered modal-sm"><div class="modal-content" style="border-radius:12px">
    <div class="modal-body text-center p-4">
      <div style="font-size:2rem;color:#EF4444;margin-bottom:.75rem"><i class="bi bi-trash-fill"></i></div>
      <h5>Delete Banner?</h5><p id="del-name" style="font-size:.88rem;color:#6B7280;margin-bottom:1.5rem"></p>
      <form method="post" action="delete.php"><?= csrfField() ?><input type="hidden" name="id" id="del-id">
        <div class="d-flex gap-2 justify-content-center"><button type="button" class="btn btn-secondary btn-sm rounded-pill" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-danger btn-sm rounded-pill"><i class="bi bi-trash"></i> Delete</button></div>
      </form>
    </div>
  </div></div>
</div>
<script>
function confirmDelete(id,name){document.getElementById('del-id').value=id;document.getElementById('del-name').textContent='"'+name+'"';new bootstrap.Modal(document.getElementById('deleteModal')).show();}
function toggleActive(type,id,active){fetch('../../api/toggle.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({type,id,active})}).catch(()=>{});}
</script>
<?php echo '</div></div></div><script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js?v=2"></script></body></html>'; ?>

