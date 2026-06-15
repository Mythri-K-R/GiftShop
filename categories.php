<?php
require_once 'includes/init.php';
$pageTitle = 'All Categories';
$pageDesc  = 'Browse all our gift categories — mugs, frames, ID cards, name plates, LED boards and more.';
$parents   = getCategories(true); // top-level with product counts
?>
<?php include 'components/header.php'; ?>

<!-- Page Hero -->
<div class="page-hero" style="background: url('assets/img/banner_gifts.png') center/cover no-repeat; padding: 5rem 0; text-align: center; color: #fff;">
  <div class="container" style="position: relative; z-index: 2;">
    <h1 style="font-weight: 800; font-size: clamp(2rem, 5vw, 3rem); text-shadow: 0 4px 15px rgba(0,0,0,0.8); margin-bottom: 0.5rem;"><i class="bi bi-grid-3x3-gap"></i> All Categories</h1>
    <p style="font-size: 1.15rem; font-weight: 600; opacity: 0.95; text-shadow: 0 2px 8px rgba(0,0,0,0.8);"><?= count($parents) ?> main categories — something perfect for every occasion</p>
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

<!-- Categories -->
<section class="section">
  <div class="container">
    <?php if (empty($parents)): ?>
    <div class="empty-state">
      <div class="empty-state-icon"><i class="bi bi-grid-3x3-gap"></i></div>
      <h3>No categories found</h3>
      <p>Categories will appear here once added by admin.</p>
    </div>
    <?php else: ?>

    <?php foreach ($parents as $parent):
      $children = getCategoryChildren($parent['id'], true);
      if (empty($children)) continue;
    ?>
    <div class="mb-4">
      <h3 class="mb-3" style="font-size: 1.4rem; font-weight: 800; color: var(--dark); border-left: 4px solid var(--pink); padding-left: 10px; display: flex; align-items: center;">
        <?= e($parent['name']) ?>
      </h3>
      
      <div class="child-cat-grid">
        <?php foreach ($children as $child): ?>
        <a href="category.php?slug=<?= e($child['slug']) ?>" class="cat-child-card">
          <div class="cat-child-img">
            <img src="<?= e(categoryImage($child)) ?>" alt="<?= e($child['name']) ?>" loading="lazy">
          </div>
          <div class="cat-child-body">
            <div class="cat-child-name"><?= e($child['name']) ?></div>
          </div>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endforeach; ?>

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

<style>
/* ── Child category grid ───────────────────────────────── */
.child-cat-grid{display:grid;grid-template-columns:repeat(auto-fill, minmax(160px, 1fr));gap:1rem;align-items:start}
@media(max-width:576px){.child-cat-grid{grid-template-columns:repeat(2,1fr);gap:0.75rem}}

/* Sub-category cards */

.cat-child-card{display:block;text-decoration:none;border-radius:var(--radius);overflow:hidden;background:#fff;border:1.5px solid #eee;box-shadow:0 1px 4px rgba(0,0,0,.06);transition:all var(--transition)}
.cat-child-card:hover{transform:translateY(-3px);box-shadow:0 0 0 2px var(--pink),0 6px 16px rgba(255,77,166,.18);border-color:var(--pink)}
.cat-child-img{position:relative;padding-top:72%;overflow:hidden;background:var(--light-bg)}
.cat-child-img img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .4s ease}
.cat-child-card:hover .cat-child-img img{transform:scale(1.07)}
.cat-child-body{padding:.6rem .5rem;text-align:center;}
.cat-child-name{font-size:.95rem;font-weight:700;color:var(--dark);line-height:1.2;margin:0}
@media(max-width:576px){
  .cat-child-name{font-size:.85rem}
}
</style>

<?php include 'components/footer.php'; ?>
