<?php
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();
$adminTitle = 'Reviews';
$flash = flash('success');
$page = max(1,(int)($_GET['page']??1));
$limit = 20;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    if (isset($_POST['delete_id'])) {
        $id = (int)$_POST['delete_id'];
        if ($id) { dbExec("DELETE FROM reviews WHERE id = ?", [$id]); flash('success','Review deleted.'); }
    } elseif (isset($_POST['toggle_id'])) {
        $id = (int)$_POST['toggle_id'];
        if ($id) { dbExec("UPDATE reviews SET is_active = 1 - is_active WHERE id = ?", [$id]); }
    } elseif (isset($_POST['add_review'])) {
        $name    = sanitizeInput($_POST['name']??'');
        $product = sanitizeInput($_POST['product']??'');
        $rating  = max(1,min(5,(int)($_POST['rating']??5)));
        $review  = sanitizeInput($_POST['review']??'');
        $location = sanitizeInput($_POST['location']??'');
        if ($name && $review) {
            dbInsert("INSERT INTO reviews (name,product,rating,review,location,is_active,created_at) VALUES (?,?,?,?,?,1,?)",
                     [$name,$product,$rating,$review,$location,date('Y-m-d H:i:s')]);
            flash('success','Review added.');
        }
    }
    redirect(SITE_URL.'/admin/reviews/index.php');
}

$total = (int)(dbRow("SELECT COUNT(*) AS c FROM reviews")['c']??0);
$reviews = dbRows("SELECT * FROM reviews ORDER BY created_at DESC LIMIT ? OFFSET ?", [$limit,($page-1)*$limit]);
include __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <div style="font-size:.88rem;color:#9CA3AF"><?= $total ?> reviews</div>
  <button class="btn-admin btn-primary-admin" data-bs-toggle="modal" data-bs-target="#addReviewModal"><i class="bi bi-plus-circle-fill"></i> Add Review</button>
</div>

<?php if ($flash): ?><div class="alert alert-success d-flex gap-2 mb-3" style="border-radius:10px"><i class="bi bi-check-circle-fill"></i><?= e($flash) ?></div><?php endif; ?>

<div class="admin-card">
  <div class="table-responsive">
    <table class="admin-table">
      <thead><tr><th>#</th><th>Customer</th><th>Rating</th><th>Review</th><th>Product</th><th>Date</th><th>Active</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if (empty($reviews)): ?><tr><td colspan="8" class="text-center py-4 text-muted">No reviews yet.</td></tr>
        <?php else: ?>
        <?php foreach ($reviews as $r): ?>
        <tr>
          <td style="color:#9CA3AF;font-size:.78rem"><?= $r['id'] ?></td>
          <td>
            <div style="font-weight:600;font-size:.88rem"><?= e($r['name'] ?? '') ?></div>
            <?php if (!empty($r['location'])): ?><div style="font-size:.76rem;color:#9CA3AF"><i class="bi bi-geo-alt"></i> <?= e($r['location']) ?></div><?php endif; ?>
          </td>
          <td>
            <div style="color:#F59E0B;font-size:.9rem;letter-spacing:1px">
              <?= str_repeat('★',$r['rating']) ?><?= str_repeat('☆',5-$r['rating']) ?>
            </div>
          </td>
          <td style="font-size:.82rem;max-width:220px"><?= e(mb_strimwidth($r['review'],0,90,'…')) ?></td>
          <td style="font-size:.8rem;color:#7C3AED"><?= e($r['product']??'—') ?></td>
          <td style="font-size:.78rem;color:#9CA3AF"><?= date('d M Y', strtotime($r['created_at'])) ?></td>
          <td>
            <form method="post" style="display:inline"><?= csrfField() ?><input type="hidden" name="toggle_id" value="<?= $r['id'] ?>">
              <label class="toggle-switch"><input type="checkbox" <?= $r['is_active']?'checked':'' ?> onchange="this.form.submit()"><span class="toggle-slider"></span></label>
            </form>
          </td>
          <td>
            <form method="post" style="display:inline" onsubmit="return confirm('Delete this review?')"><?= csrfField() ?><input type="hidden" name="delete_id" value="<?= $r['id'] ?>">
              <button type="submit" class="btn-admin btn-delete btn-sm-admin"><i class="bi bi-trash-fill"></i></button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php if ($total > $limit): ?>
<div class="d-flex justify-content-center mt-3">
  <div class="admin-pagination">
    <?php for ($i=1; $i<=ceil($total/$limit); $i++): ?>
    <a href="?page=<?= $i ?>" class="<?= $i===$page?'current':'' ?>"><?= $i ?></a>
    <?php endfor; ?>
  </div>
</div>
<?php endif; ?>

<!-- Add Review Modal -->
<div class="modal fade" id="addReviewModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered"><div class="modal-content" style="border-radius:16px">
    <div class="modal-header border-0 pb-0">
      <h5 class="modal-title" style="font-weight:700">Add Review</h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>
    <div class="modal-body">
      <form method="post">
        <?= csrfField() ?>
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label">Customer Name *</label><input type="text" name="name" class="form-control" required></div>
          <div class="col-md-6"><label class="form-label">Location</label><input type="text" name="location" class="form-control"></div>
          <div class="col-md-6"><label class="form-label">Rating</label><select name="rating" class="form-select"><option value="5">★★★★★ (5)</option><option value="4">★★★★☆ (4)</option><option value="3">★★★☆☆ (3)</option><option value="2">★★☆☆☆ (2)</option><option value="1">★☆☆☆☆ (1)</option></select></div>
          <div class="col-md-6"><label class="form-label">Product Name</label><input type="text" name="product" class="form-control"></div>
          <div class="col-12"><label class="form-label">Review *</label><textarea name="review" class="form-control" rows="3" required></textarea></div>
          <div class="col-12 d-flex gap-2 justify-content-end">
            <button type="button" class="btn btn-secondary btn-sm rounded-pill" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" name="add_review" class="btn btn-sm rounded-pill" style="background:linear-gradient(135deg,#FF4DA6,#7C3AED);color:#fff;padding:.375rem 1.25rem">Add Review</button>
          </div>
        </div>
      </form>
    </div>
  </div></div>
</div>
<?php echo '</div></div></div><script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js?v=2"></script></body></html>'; ?>

