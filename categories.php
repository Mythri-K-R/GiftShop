<?php
require_once 'includes/init.php';
$pageTitle = 'All Categories';
$pageDesc  = 'Browse all our gift categories — mugs, frames, keychains, LED lamps, t-shirts, and more.';
$categories = getCategories(true);
?>
<?php include 'components/header.php'; ?>

<!-- Page Hero -->
<div class="page-hero">
  <div class="container">
    <h1><i class="bi bi-grid-3x3-gap"></i> All Categories</h1>
    <p><?= count($categories) ?> gift categories — something perfect for every occasion</p>
  </div>
</div>

<!-- Breadcrumb -->
<div class="breadcrumb-section">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house"></i> Home</a></li>
        <li class="breadcrumb-item active">Categories</li>
      </ol>
    </nav>
  </div>
</div>

<!-- Categories Grid -->
<section class="section">
  <div class="container">
    <?php if (empty($categories)): ?>
    <div class="empty-state">
      <div class="empty-state-icon"><i class="bi bi-grid-3x3-gap"></i></div>
      <h3>No categories found</h3>
      <p>Categories will appear here once added by admin.</p>
    </div>
    <?php else: ?>
    <div class="row g-3">
      <?php foreach ($categories as $cat): ?>
      <div class="col-6 col-sm-4 col-md-3 col-lg-2-half">
        <a href="category.php?slug=<?= e($cat['slug']) ?>" class="category-card d-block" style="height:100%">
          <div class="category-card-img">
            <img src="<?= e(categoryImage($cat)) ?>" alt="<?= e($cat['name']) ?>" loading="lazy">
            <div class="category-card-icon" style="color:<?= e($cat['color']??'#7C3AED') ?>">
              <i class="bi <?= e($cat['icon']??'bi-gift') ?>"></i>
            </div>
          </div>
          <div class="category-card-body">
            <div class="category-card-name"><?= e($cat['name']) ?></div>
            <div class="category-card-meta">
              <span><?= (int)($cat['product_count']??0) ?> products</span>
              <span class="category-card-view">View <i class="bi bi-arrow-right-short"></i></span>
            </div>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- CTA -->
<section class="section-sm" style="background:var(--light-bg)">
  <div class="container text-center">
    <h3 style="font-weight:700;color:var(--dark);margin-bottom:.5rem">Can't find what you're looking for?</h3>
    <p style="color:var(--muted);font-size:.92rem;margin-bottom:1.25rem">We can create custom products on request. Just drop us a WhatsApp message!</p>
    <a href="https://wa.me/<?= e(getSetting('shop_whatsapp','919876543210')) ?>?text=<?= urlencode("Hello! I'm looking for a custom gift product. Can you help?") ?>"
       target="_blank" class="btn-wa">
      <i class="bi bi-whatsapp"></i> Ask on WhatsApp
    </a>
  </div>
</section>

<!-- Extra grid CSS for better layout -->
<style>.col-lg-2-half{flex:0 0 auto;width:20%}@media(max-width:991px){.col-lg-2-half{width:33.33%}}</style>

<?php include 'components/footer.php'; ?>
