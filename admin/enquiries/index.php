<?php
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();
$adminTitle = 'Enquiries & WhatsApp Requests';
$tab = sanitizeInput($_GET['tab'] ?? 'inquiries');
$page = max(1,(int)($_GET['page']??1));
$limit = 20;
$flash = flash('success');

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    verifyCsrf();
    $id = (int)($_POST['id']??0);
    $status = sanitizeInput($_POST['status']??'read');
    if ($id) { dbExec("UPDATE inquiries SET status=? WHERE id=?", [$status,$id]); }
}

if ($tab === 'whatsapp') {
    $total = (int)(dbRow("SELECT COUNT(*) AS c FROM whatsapp_requests")['c']??0);
    $items = dbRows("SELECT * FROM whatsapp_requests ORDER BY created_at DESC LIMIT ? OFFSET ?", [$limit,($page-1)*$limit]);
} else {
    $total = (int)(dbRow("SELECT COUNT(*) AS c FROM inquiries")['c']??0);
    $items = dbRows("SELECT * FROM inquiries ORDER BY created_at DESC LIMIT ? OFFSET ?", [$limit,($page-1)*$limit]);
}

include __DIR__ . '/../includes/header.php';
?>
<!-- Tabs -->
<div class="d-flex gap-2 mb-4 flex-wrap">
  <a href="?tab=inquiries" class="btn-admin <?= $tab==='inquiries'?'btn-primary-admin':'' ?>" style="<?= $tab==='inquiries'?'':'background:#F3F4F6;color:#374151' ?>">
    <i class="bi bi-envelope-fill"></i> Contact Inquiries
  </a>
  <a href="?tab=whatsapp" class="btn-admin <?= $tab==='whatsapp'?'btn-primary-admin':'' ?>" style="<?= $tab==='whatsapp'?'':'background:#F3F4F6;color:#374151' ?>">
    <i class="bi bi-whatsapp"></i> WhatsApp Requests
  </a>
</div>

<?php if ($flash): ?><div class="alert alert-success d-flex gap-2 mb-3" style="border-radius:10px"><i class="bi bi-check-circle-fill"></i><?= e($flash) ?></div><?php endif; ?>

<div class="admin-card">
  <div class="admin-card-header">
    <span class="admin-card-title"><i class="bi bi-chat-dots-fill" style="color:#2563EB"></i> <?= $tab==='whatsapp'?'WhatsApp Requests':'Contact Inquiries' ?> (<?= number_format($total) ?>)</span>
  </div>
  <div class="table-responsive">
    <?php if ($tab === 'inquiries'): ?>
    <table class="admin-table">
      <thead><tr><th>#</th><th>Name</th><th>Contact</th><th>Subject</th><th>Message</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php if (empty($items)): ?><tr><td colspan="8" class="text-center py-4 text-muted">No inquiries yet.</td></tr>
        <?php else: ?>
        <?php foreach ($items as $inq): ?>
        <tr>
          <td style="color:#9CA3AF;font-size:.78rem"><?= $inq['id'] ?></td>
          <td style="font-weight:600;font-size:.88rem"><?= e($inq['name']) ?></td>
          <td style="font-size:.8rem">
            <?php if ($inq['phone']): ?><div><i class="bi bi-telephone"></i> <?= e($inq['phone']) ?></div><?php endif; ?>
            <?php if ($inq['email']): ?><div><i class="bi bi-envelope"></i> <?= e($inq['email']) ?></div><?php endif; ?>
          </td>
          <td style="font-size:.82rem"><?= e($inq['subject']?:'General') ?></td>
          <td style="font-size:.82rem;max-width:200px"><?= e(mb_strimwidth($inq['message'],0,80,'…')) ?></td>
          <td style="font-size:.78rem;color:#9CA3AF"><?= date('d M Y H:i', strtotime($inq['created_at'])) ?></td>
          <td><span class="status-badge <?= ['new'=>'badge-new','read'=>'badge-read','replied'=>'badge-active','closed'=>'badge-inactive'][$inq['status']]??'badge-new' ?>"><?= ucfirst($inq['status']) ?></span></td>
          <td>
            <div class="d-flex gap-1 flex-wrap">
              <?php foreach(['read','replied','closed'] as $s): ?>
              <?php if ($inq['status'] !== $s): ?>
              <form method="post" style="display:inline">
                <?= csrfField() ?>
                <input type="hidden" name="id" value="<?= $inq['id'] ?>">
                <input type="hidden" name="status" value="<?= $s ?>">
                <button type="submit" name="update_status" class="btn-admin btn-sm-admin" style="background:#F3F4F6;color:#374151;font-size:.7rem"><?= ucfirst($s) ?></button>
              </form>
              <?php endif; ?>
              <?php endforeach; ?>
              <?php if ($inq['phone']): ?>
              <a href="https://wa.me/91<?= preg_replace('/\D/','',$inq['phone']) ?>?text=<?= urlencode('Hello '.$inq['name'].', regarding your inquiry about "'.$inq['subject'].'"') ?>"
                 target="_blank" class="btn-admin btn-sm-admin" style="background:#D1FAE5;color:#065F46"><i class="bi bi-whatsapp"></i></a>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
    <?php else: ?>
    <table class="admin-table">
      <thead><tr><th>#</th><th>Customer</th><th>Product</th><th>Type</th><th>Qty</th><th>Remarks</th><th>Date</th></tr></thead>
      <tbody>
        <?php if (empty($items)): ?><tr><td colspan="7" class="text-center py-4 text-muted">No WhatsApp requests yet.</td></tr>
        <?php else: ?>
        <?php foreach ($items as $wa): ?>
        <tr>
          <td style="color:#9CA3AF;font-size:.78rem"><?= $wa['id'] ?></td>
          <td>
            <div style="font-weight:600;font-size:.88rem"><?= e($wa['name']?:'—') ?></div>
            <div style="font-size:.78rem;color:#9CA3AF"><?= e($wa['phone']?:'—') ?></div>
          </td>
          <td style="font-size:.82rem"><?= e(mb_strimwidth($wa['product_name']?:'Cart Order',0,30,'…')) ?></td>
          <td><span class="status-badge badge-new"><?= ucfirst($wa['type']) ?></span></td>
          <td style="font-size:.85rem;font-weight:600"><?= $wa['quantity'] ?></td>
          <td style="font-size:.82rem;max-width:180px"><?= e(mb_strimwidth($wa['remarks']??'—',0,60,'…')) ?></td>
          <td style="font-size:.78rem;color:#9CA3AF"><?= date('d M Y H:i', strtotime($wa['created_at'])) ?></td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</div>

<!-- Pagination -->
<?php if ($total > $limit): ?>
<div class="d-flex justify-content-center mt-3">
  <div class="admin-pagination">
    <?php for ($i=1; $i<=ceil($total/$limit); $i++): ?>
    <a href="?tab=<?= $tab ?>&page=<?= $i ?>" class="<?= $i===$page?'current':'' ?>"><?= $i ?></a>
    <?php endfor; ?>
  </div>
</div>
<?php endif; ?>

<?php echo '</div></div></div><script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js?v=2"></script></body></html>'; ?>

