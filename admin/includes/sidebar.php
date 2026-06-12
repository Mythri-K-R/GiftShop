<?php
$newInquiries = 0;
try { $newInquiries = (int) dbRow("SELECT COUNT(*) AS c FROM inquiries WHERE status='new'")['c']; } catch(Exception $e){}
?>
<aside class="admin-sidebar" id="admin-sidebar">
  <div class="sidebar-logo">
    <div class="sidebar-logo-icon"><i class="bi bi-gift-fill"></i></div>
    <div>
      <div class="sidebar-logo-text"><?= e(getSetting('shop_name','Ratna Graphix')) ?></div>
      <div class="sidebar-logo-sub">Admin Panel</div>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-section-label">Main</div>
    <a href="<?= SITE_URL ?>/admin/index.php" class="sidebar-link <?= ($currentAdminPage==='index'&&$currentAdminDir==='admin')?'active':'' ?>">
      <i class="bi bi-speedometer2"></i><span>Dashboard</span>
    </a>

    <div class="nav-section-label">Catalogue</div>
    <a href="<?= SITE_URL ?>/admin/products/index.php" class="sidebar-link <?= ($currentAdminDir==='products' || $currentAdminDir==='categories') ?'active':'' ?>">
      <i class="bi bi-folder2-open"></i><span>Catalogue Explorer</span>
    </a>
    <a href="<?= SITE_URL ?>/admin/banners/index.php" class="sidebar-link <?= $currentAdminDir==='banners'?'active':'' ?>">
      <i class="bi bi-images"></i><span>Banners</span>
    </a>

    <div class="nav-section-label">Customer</div>
    <a href="<?= SITE_URL ?>/admin/enquiries/index.php" class="sidebar-link <?= $currentAdminDir==='enquiries'?'active':'' ?>">
      <i class="bi bi-chat-dots-fill"></i><span>Enquiries</span>
      <?php if ($newInquiries > 0): ?>
      <span class="sidebar-badge"><?= $newInquiries ?></span>
      <?php endif; ?>
    </a>
    <a href="<?= SITE_URL ?>/admin/reviews/index.php" class="sidebar-link <?= $currentAdminDir==='reviews'?'active':'' ?>">
      <i class="bi bi-star-fill"></i><span>Reviews</span>
    </a>

    <div class="nav-section-label">System</div>
    <a href="<?= SITE_URL ?>/admin/settings/index.php" class="sidebar-link <?= $currentAdminDir==='settings'?'active':'' ?>">
      <i class="bi bi-gear-fill"></i><span>Settings</span>
    </a>
    <a href="<?= SITE_URL ?>/index.php" target="_blank" class="sidebar-link">
      <i class="bi bi-box-arrow-up-right"></i><span>View Website</span>
    </a>
    <a href="<?= SITE_URL ?>/admin/logout.php" class="sidebar-link" style="color:rgba(255,100,100,.8)">
      <i class="bi bi-box-arrow-left"></i><span>Logout</span>
    </a>
  </nav>
  <div style="padding:1rem 1.25rem;border-top:1px solid rgba(255,255,255,.07);margin-top:auto">
    <p style="font-size:.68rem;color:rgba(255,255,255,.3);margin:0;text-align:center;line-height:1.5">
      Created by<br>
      <a href="https://mitrasoftwares.in/" target="_blank" rel="noopener"
         style="color:rgba(255,255,255,.45);text-decoration:none;font-weight:600;font-size:.72rem;transition:color .2s"
         onmouseover="this.style.color='#FF4DA6'" onmouseout="this.style.color='rgba(255,255,255,.45)'">
        Mitra Softwares
      </a>
    </p>
  </div>
</aside>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.getElementById('sidebar-toggle');
  const sidebar = document.getElementById('admin-sidebar');
  if (toggle && sidebar) {
    toggle.addEventListener('click', () => sidebar.classList.toggle('open'));
  }
});
</script>
