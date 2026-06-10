<?php
if (!defined('SITE_URL')) {
    require_once __DIR__ . '/../../includes/init.php';
}
requireAdmin();
$admin = currentAdmin();
$shopName = getSetting('shop_name','Ratna Graphix');
$currentAdminPage = basename($_SERVER['PHP_SELF'], '.php');
$currentAdminDir  = basename(dirname($_SERVER['PHP_SELF']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($adminTitle) ? e($adminTitle) . ' — Admin' : 'Admin Panel' ?> | <?= e($shopName) ?></title>
  <link rel="stylesheet" href="/assets/vendor/bootstrap/css/bootstrap.min.css?v=2">
  <link rel="stylesheet" href="/assets/vendor/bootstrap-icons/bootstrap-icons.min.css?v=2">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css?v=2">
  <?= isset($extraCss) ? $extraCss : '' ?>
</head>
<body>
<div class="admin-wrap">
  <?php include __DIR__ . '/sidebar.php'; ?>
  <div class="admin-main">
    <!-- Admin Header -->
    <header class="admin-header">
      <button class="btn btn-sm btn-light d-lg-none" id="sidebar-toggle" style="border-radius:8px">
        <i class="bi bi-list"></i>
      </button>
      <div>
        <div class="admin-header-title"><?= isset($adminTitle) ? e($adminTitle) : 'Dashboard' ?></div>
        <?php if (isset($adminSubtitle)): ?>
        <div class="admin-header-subtitle"><?= e($adminSubtitle) ?></div>
        <?php endif; ?>
      </div>
      <div class="admin-user">
        <a href="<?= SITE_URL ?>/index.php" target="_blank"
           class="btn btn-sm" style="background:#F3E8FF;color:#7C3AED;border-radius:8px;font-size:.8rem">
          <i class="bi bi-eye"></i> View Site
        </a>
        <div class="admin-avatar"><?= strtoupper(substr($admin['name'],0,1)) ?></div>
        <div class="d-none d-md-block">
          <div style="font-size:.85rem;font-weight:700;color:#1F2937"><?= e($admin['name']) ?></div>
          <div style="font-size:.72rem;color:#9CA3AF"><?= e(ucfirst($admin['role'])) ?></div>
        </div>
        <a href="<?= SITE_URL ?>/admin/logout.php" class="btn btn-sm btn-outline-danger" style="border-radius:8px;font-size:.8rem">
          <i class="bi bi-box-arrow-right"></i>
        </a>
      </div>
    </header>
    <div class="admin-content">

