<?php
if (!defined('SITE_URL')) require_once __DIR__ . '/../includes/init.php';
$shopName    = getSetting('shop_name', 'Ratna Graphix');
$shopTagline = getSetting('shop_tagline', 'Your Premium Gift Destination');
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$waNumber    = getSetting('shop_whatsapp', '919876543210');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="wa-number" content="<?= e($waNumber) ?>">
  <title><?= isset($pageTitle) ? e($pageTitle) . ' — ' . e($shopName) : e($shopName) . ' — ' . e($shopTagline) ?></title>
  <meta name="description" content="<?= isset($pageDesc) ? e($pageDesc) : e(getSetting('meta_description', '')) ?>">

  <!-- Bootstrap 5 + Bootstrap Icons (local) -->
  <link rel="stylesheet" href="<?= SITE_URL ?>/assets/vendor/bootstrap/css/bootstrap.min.css?v=2">
  <link rel="stylesheet" href="<?= SITE_URL ?>/assets/vendor/bootstrap-icons/bootstrap-icons.min.css?v=2">
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <!-- Main CSS -->
  <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css?v=7">
  <?= isset($extraCss) ? $extraCss : '' ?>
</head>
<body>

<!-- Sticky Header -->
<header class="site-header">
  <div class="header-inner">
    <!-- Logo -->
    <a href="<?= SITE_URL ?>/index.php" class="header-logo">
      <img src="<?= SITE_URL ?>/assets/img/logo.svg" alt="<?= e($shopName) ?>" onerror="this.style.display='none'">
      <div class="logo-text">
        <?= e($shopName) ?>
        <span><?= e($shopTagline) ?></span>
      </div>
    </a>

    <!-- Search -->
    <div class="header-search d-none d-lg-block">
      <input type="text" class="search-input" placeholder="Search mugs, frames, keychains..." autocomplete="off">
      <button class="search-btn" type="button"><i class="bi bi-search"></i></button>
      <div class="search-dropdown"></div>
    </div>

    <!-- Quick Contact / Support (fills space on large screens) -->
    <div class="header-support d-none d-xl-flex align-items-center gap-3 ms-4 me-auto">
      <div style="display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; background: rgba(255, 77, 166, 0.1); color: var(--pink); border-radius: 50%; font-size: 1.2rem;">
        <i class="bi bi-headset"></i>
      </div>
      <div>
        <div style="font-size: 0.75rem; color: var(--muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Call us anytime</div>
        <a href="tel:+<?= e($waNumber) ?>" style="font-size: 0.95rem; font-weight: 800; color: var(--dark); text-decoration: none; display: block; line-height: 1.2;">+<?= e($waNumber) ?></a>
      </div>
    </div>

    <!-- Header Actions -->
    <div class="header-actions ms-auto">
      <a href="<?= SITE_URL ?>/products.php" class="header-action-btn d-lg-none" title="Search">
        <i class="bi bi-search"></i>
      </a>
      <a href="<?= SITE_URL ?>/wishlist.php" class="header-action-btn" title="Wishlist">
        <i class="bi bi-heart"></i>
        <span class="badge-count wishlist-badge" style="display:none">0</span>
      </a>
      <a href="<?= SITE_URL ?>/cart.php" class="header-action-btn" title="Cart">
        <i class="bi bi-cart3"></i>
        <span class="badge-count cart-badge" style="display:none">0</span>
      </a>
      <a href="<?= SITE_URL ?>/catalogue.php" class="btn-grad d-none d-md-inline-flex" style="padding:.45rem 1rem;font-size:.82rem">
        <i class="bi bi-book"></i> Catalogue
      </a>
    </div>
  </div>

  <!-- Desktop Nav -->
  <nav class="main-nav d-none d-lg-block">
    <ul>
      <li><a href="<?= SITE_URL ?>/index.php" class="<?= $currentPage==='index'?'active':'' ?>">Home</a></li>
      <li><a href="<?= SITE_URL ?>/categories.php" class="<?= $currentPage==='categories'?'active':'' ?>">Categories</a></li>
      <li><a href="<?= SITE_URL ?>/products.php" class="<?= $currentPage==='products'?'active':'' ?>">All Products</a></li>
      <li><a href="<?= SITE_URL ?>/products.php?filter=trending">Trending</a></li>
      <li><a href="<?= SITE_URL ?>/products.php?filter=bestseller">Best Sellers</a></li>
      <li><a href="<?= SITE_URL ?>/products.php?filter=new">New Arrivals</a></li>
      <li><a href="<?= SITE_URL ?>/products.php?filter=corporate">Corporate Gifts</a></li>
      <li><a href="<?= SITE_URL ?>/products.php?filter=festival">Festival Gifts</a></li>
      <li><a href="<?= SITE_URL ?>/catalogue.php" class="<?= $currentPage==='catalogue'?'active':'' ?>">Catalogue</a></li>
      <li><a href="<?= SITE_URL ?>/about.php" class="<?= $currentPage==='about'?'active':'' ?>">About</a></li>
      <li><a href="<?= SITE_URL ?>/contact.php" class="<?= $currentPage==='contact'?'active':'' ?>">Contact</a></li>
    </ul>
  </nav>
</header>
