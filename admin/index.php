<?php
require_once __DIR__ . '/../includes/init.php';
requireAdmin();
$adminTitle    = 'Dashboard';
$adminSubtitle = 'Welcome back, ' . currentAdmin()['name'];

// Stats
$totalProducts   = (int)(dbRow("SELECT COUNT(*) AS c FROM products WHERE is_active=1")['c'] ?? 0);
$totalCategories = (int)(dbRow("SELECT COUNT(*) AS c FROM categories WHERE is_active=1")['c'] ?? 0);
$totalInquiries  = (int)(dbRow("SELECT COUNT(*) AS c FROM inquiries")['c'] ?? 0);
$newInquiries    = (int)(dbRow("SELECT COUNT(*) AS c FROM inquiries WHERE status='new'")['c'] ?? 0);
$totalWaRequests = (int)(dbRow("SELECT COUNT(*) AS c FROM whatsapp_requests")['c'] ?? 0);
$totalDownloads  = (int)(dbRow("SELECT COUNT(*) AS c FROM catalogue_downloads")['c'] ?? 0);
$totalViews      = (int)(dbRow("SELECT COALESCE(SUM(view_count),0) AS c FROM products")['c'] ?? 0);
$totalReviews    = (int)(dbRow("SELECT COUNT(*) AS c FROM reviews WHERE is_active=1")['c'] ?? 0);

// Top viewed products
$topProducts = dbRows("SELECT p.name, p.code, p.thumbnail, p.view_count, c.name AS cat
                        FROM products p JOIN categories c ON p.category_id=c.id
                        ORDER BY p.view_count DESC LIMIT 5");

// Recent inquiries
$recentInquiries = dbRows("SELECT * FROM inquiries ORDER BY created_at DESC LIMIT 5");

// Recent WhatsApp requests
$recentWa = dbRows("SELECT * FROM whatsapp_requests ORDER BY created_at DESC LIMIT 5");

include __DIR__ . '/includes/header.php';
?>

<!-- Stat Cards -->
<div class="stat-cards">
  <div class="stat-card">
    <div class="stat-icon" style="background:#FFF0F7"><i class="bi bi-bag-heart-fill" style="color:#FF4DA6"></i></div>
    <div>
      <div class="stat-val"><?= number_format($totalProducts) ?></div>
      <div class="stat-lbl">Total Products</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#F3E8FF"><i class="bi bi-grid-fill" style="color:#7C3AED"></i></div>
    <div>
      <div class="stat-val"><?= number_format($totalCategories) ?></div>
      <div class="stat-lbl">Categories</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#DBEAFE"><i class="bi bi-chat-dots-fill" style="color:#2563EB"></i></div>
    <div>
      <div class="stat-val"><?= number_format($totalInquiries) ?></div>
      <div class="stat-lbl">Inquiries
        <?php if ($newInquiries): ?><span style="background:#FF4DA6;color:#fff;font-size:.6rem;padding:.1rem .4rem;border-radius:50px;margin-left:.3rem"><?= $newInquiries ?> new</span><?php endif; ?>
      </div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#D1FAE5"><i class="bi bi-whatsapp" style="color:#10B981"></i></div>
    <div>
      <div class="stat-val"><?= number_format($totalWaRequests) ?></div>
      <div class="stat-lbl">WhatsApp Requests</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#FEF9EE"><i class="bi bi-file-earmark-pdf-fill" style="color:#F59E0B"></i></div>
    <div>
      <div class="stat-val"><?= number_format($totalDownloads) ?></div>
      <div class="stat-lbl">Catalogue Downloads</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:#FFF0F7"><i class="bi bi-eye-fill" style="color:#FF4DA6"></i></div>
    <div>
      <div class="stat-val"><?= number_format($totalViews) ?></div>
      <div class="stat-lbl">Product Views</div>
    </div>
  </div>
</div>

<!-- Quick Actions -->
<div class="row g-3 mb-4">
  <div class="col-12">
    <div class="admin-card">
      <div class="admin-card-header">
        <span class="admin-card-title"><i class="bi bi-lightning-charge-fill" style="color:#F59E0B"></i> Quick Actions</span>
      </div>
      <div class="admin-card-body">
        <div class="d-flex gap-2 flex-wrap">
          <a href="products/add.php" class="btn-admin btn-primary-admin"><i class="bi bi-plus-circle-fill"></i> Add Product</a>
          <a href="categories/add.php" class="btn-admin" style="background:#F3E8FF;color:#7C3AED"><i class="bi bi-plus-circle-fill"></i> Add Category</a>
          <a href="banners/add.php" class="btn-admin" style="background:#DBEAFE;color:#2563EB"><i class="bi bi-plus-circle-fill"></i> Add Banner</a>
          <a href="reviews/index.php" class="btn-admin" style="background:#FEF9EE;color:#D97706"><i class="bi bi-star-fill"></i> Reviews</a>
          <a href="enquiries/index.php" class="btn-admin" style="background:#D1FAE5;color:#065F46"><i class="bi bi-chat-dots"></i> Enquiries <?php if($newInquiries):?><span style="background:#EF4444;color:#fff;border-radius:50px;font-size:.65rem;padding:.1rem .4rem"><?=$newInquiries?></span><?php endif;?></a>
          <a href="../catalogue.php" target="_blank" class="btn-admin" style="background:#FFF0F7;color:#FF4DA6"><i class="bi bi-book-half"></i> View Catalogue</a>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  <!-- Top Products -->
  <div class="col-lg-6">
    <div class="admin-card">
      <div class="admin-card-header">
        <span class="admin-card-title"><i class="bi bi-fire" style="color:#EF4444"></i> Top Viewed Products</span>
        <a href="products/index.php" class="btn-admin btn-sm-admin btn-view-admin">View All</a>
      </div>
      <div class="admin-card-body p-0">
        <table class="admin-table">
          <thead><tr><th>Product</th><th>Category</th><th>Views</th></tr></thead>
          <tbody>
            <?php if (empty($topProducts)): ?>
            <tr><td colspan="3" class="text-center text-muted py-3">No products yet</td></tr>
            <?php else: ?>
            <?php foreach ($topProducts as $p): ?>
            <tr>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <img src="<?= e($p['thumbnail'] ?: 'https://placehold.co/44x44/f3e8ff/7c3aed?text=G') ?>" alt="">
                  <div>
                    <div style="font-weight:600;font-size:.85rem"><?= e(mb_strimwidth($p['name'],0,30,'…')) ?></div>
                    <div style="font-size:.72rem;color:#9CA3AF;font-family:monospace"><?= e($p['code']) ?></div>
                  </div>
                </div>
              </td>
              <td style="font-size:.82rem;color:#6B7280"><?= e($p['cat']) ?></td>
              <td><span style="font-weight:700;color:#FF4DA6"><?= number_format($p['view_count']) ?></span></td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Recent Inquiries -->
  <div class="col-lg-6">
    <div class="admin-card">
      <div class="admin-card-header">
        <span class="admin-card-title"><i class="bi bi-chat-dots" style="color:#2563EB"></i> Recent Inquiries</span>
        <a href="enquiries/index.php" class="btn-admin btn-sm-admin btn-view-admin">View All</a>
      </div>
      <div class="admin-card-body p-0">
        <table class="admin-table">
          <thead><tr><th>Name</th><th>Subject</th><th>Date</th><th>Status</th></tr></thead>
          <tbody>
            <?php if (empty($recentInquiries)): ?>
            <tr><td colspan="4" class="text-center text-muted py-3">No inquiries yet</td></tr>
            <?php else: ?>
            <?php foreach ($recentInquiries as $inq): ?>
            <tr>
              <td>
                <div style="font-weight:600;font-size:.85rem"><?= e($inq['name']) ?></div>
                <div style="font-size:.72rem;color:#9CA3AF"><?= e($inq['phone'] ?: $inq['email']) ?></div>
              </td>
              <td style="font-size:.82rem"><?= e(mb_strimwidth($inq['subject']?:'General',0,20,'…')) ?></td>
              <td style="font-size:.78rem;color:#9CA3AF"><?= date('d M', strtotime($inq['created_at'])) ?></td>
              <td><span class="status-badge <?= $inq['status']==='new'?'badge-new':($inq['status']==='read'?'badge-read':'badge-active') ?>"><?= ucfirst($inq['status']) ?></span></td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Recent WhatsApp Requests -->
<div class="row g-3 mt-0">
  <div class="col-12">
    <div class="admin-card mt-3">
      <div class="admin-card-header">
        <span class="admin-card-title"><i class="bi bi-whatsapp" style="color:#25D366"></i> Recent WhatsApp Requests</span>
        <a href="enquiries/index.php?tab=whatsapp" class="btn-admin btn-sm-admin btn-view-admin">View All</a>
      </div>
      <div class="admin-card-body p-0">
        <div class="table-responsive">
          <table class="admin-table">
            <thead><tr><th>Customer</th><th>Product</th><th>Type</th><th>Date</th></tr></thead>
            <tbody>
              <?php if (empty($recentWa)): ?>
              <tr><td colspan="4" class="text-center text-muted py-3">No WhatsApp requests yet</td></tr>
              <?php else: ?>
              <?php foreach ($recentWa as $wa): ?>
              <tr>
                <td>
                  <div style="font-weight:600;font-size:.85rem"><?= e($wa['name'] ?: 'Anonymous') ?></div>
                  <div style="font-size:.72rem;color:#9CA3AF"><?= e($wa['phone'] ?: '—') ?></div>
                </td>
                <td style="font-size:.82rem"><?= e(mb_strimwidth($wa['product_name']?:'Cart Order',0,30,'…')) ?></td>
                <td><span class="status-badge badge-new"><?= ucfirst($wa['type']) ?></span></td>
                <td style="font-size:.78rem;color:#9CA3AF"><?= date('d M H:i', strtotime($wa['created_at'])) ?></td>
              </tr>
              <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
echo '</div></div></div>';
echo '<script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js?v=2"></script>';
echo '</body></html>';
?>

