<?php
require_once 'includes/init.php';
$shopName     = getSetting('shop_name','Ratna Graphix');
$shopTagline  = getSetting('shop_tagline','Your Premium Gift Destination');
$shopPhone    = getSetting('shop_phone','');
$shopWhatsapp = getSetting('shop_whatsapp','');
$shopAddress  = getSetting('shop_address','');
$shopEmail    = getSetting('shop_email','');
$allCategories = getCategories();
$categoryProducts = [];
foreach ($allCategories as $cat) {
    $prods = getProducts(['category_id' => $cat['id']], 50, 0);
    if (!empty($prods)) {
        $categoryProducts[$cat['id']] = ['cat' => $cat, 'products' => $prods];
    }
}
$totalProducts = array_sum(array_map(fn($c) => count($c['products']), $categoryProducts));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($shopName) ?> — Product Catalogue 2026</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

/* ── Reset ──────────────────────────────────────────────── */
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Inter',Arial,sans-serif;background:#f0f0f0;color:#1F2937;font-size:14px}

/* ── Print page setup ───────────────────────────────────── */
@page{size:A4 portrait;margin:1.2cm 1.3cm}

/* ── Screen wrapper ─────────────────────────────────────── */
.page-wrapper{max-width:794px;margin:0 auto;background:#fff}

/* ── Toolbar (screen only) ──────────────────────────────── */
.toolbar{position:fixed;top:0;left:0;right:0;z-index:999;background:#1F2937;color:#fff;
  padding:.6rem 1.5rem;display:flex;align-items:center;justify-content:space-between;gap:.75rem}
.toolbar-title{font-weight:700;font-size:.9rem;opacity:.9}
.toolbar-btns{display:flex;gap:.5rem}
.btn-print{background:linear-gradient(135deg,#FF4DA6,#7C3AED);color:#fff;border:none;
  border-radius:50px;padding:.45rem 1.25rem;font-weight:700;cursor:pointer;font-size:.85rem}
.btn-back{background:transparent;color:rgba(255,255,255,.7);border:1.5px solid rgba(255,255,255,.3);
  border-radius:50px;padding:.45rem 1rem;font-weight:600;cursor:pointer;font-size:.85rem}
.page-wrapper{margin-top:48px}

/* ── Page sections ──────────────────────────────────────── */
.section-page{background:#fff;padding:0}

/* ── COVER ──────────────────────────────────────────────── */
.cover-page{
  background:linear-gradient(145deg,#2d0a4e 0%,#1a1060 40%,#0c1f4a 100%);
  color:#fff;display:flex;flex-direction:column;justify-content:center;align-items:center;
  text-align:center;padding:3rem 2.5rem;min-height:80vh;position:relative;overflow:hidden
}
.cover-deco{position:absolute;border-radius:50%;pointer-events:none;opacity:.12}
.cover-deco-1{width:350px;height:350px;background:#FF4DA6;top:-80px;right:-80px}
.cover-deco-2{width:280px;height:280px;background:#7C3AED;bottom:-60px;left:-60px}
.cover-deco-3{width:180px;height:180px;background:#2563EB;top:40%;left:5%}
.cover-inner{position:relative;z-index:1;max-width:520px}
.cover-badge{display:inline-block;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.25);
  border-radius:50px;padding:.3rem 1rem;font-size:.72rem;font-weight:700;letter-spacing:.1em;
  text-transform:uppercase;margin-bottom:1.5rem}
.cover-logo{font-size:3rem;font-weight:900;letter-spacing:-1.5px;margin-bottom:.35rem;
  background:linear-gradient(135deg,#fff,rgba(255,255,255,.7));-webkit-background-clip:text;
  -webkit-text-fill-color:transparent;background-clip:text}
.cover-tagline{font-size:1rem;opacity:.75;margin-bottom:1.75rem;font-weight:400}
.cover-rule{width:60px;height:3px;background:linear-gradient(90deg,#FF4DA6,#7C3AED);border-radius:2px;margin:0 auto 1.75rem}
.cover-edition{font-size:.8rem;font-weight:600;opacity:.6;letter-spacing:.1em;text-transform:uppercase;margin-bottom:2rem}
.cover-stats{display:flex;justify-content:center;gap:2.5rem;margin-bottom:2rem}
.cover-stat-num{font-size:2.2rem;font-weight:900;line-height:1;color:#FF4DA6}
.cover-stat-lbl{font-size:.65rem;opacity:.6;text-transform:uppercase;letter-spacing:.07em;margin-top:.2rem}
.cover-contacts{font-size:.8rem;opacity:.65;line-height:2;background:rgba(255,255,255,.06);
  border-radius:10px;padding:.85rem 1.5rem;margin-top:.5rem;border:1px solid rgba(255,255,255,.1)}

/* ── TABLE OF CONTENTS ──────────────────────────────────── */
.toc-page{padding:2.5rem 2rem;background:#fff}
.toc-eyebrow{font-size:.7rem;font-weight:700;color:#FF4DA6;letter-spacing:.12em;text-transform:uppercase;margin-bottom:.35rem}
.toc-heading{font-size:1.6rem;font-weight:800;color:#1F2937;margin-bottom:.25rem}
.toc-sub{font-size:.85rem;color:#6B7280;margin-bottom:1.5rem}
.toc-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:.6rem}
.toc-item{display:flex;align-items:center;gap:.6rem;padding:.55rem .8rem;
  border:1.5px solid #F3F4F6;border-radius:8px;transition:border-color .15s}
.toc-num{width:22px;height:22px;border-radius:50%;background:linear-gradient(135deg,#FF4DA6,#7C3AED);
  color:#fff;display:flex;align-items:center;justify-content:center;font-size:.65rem;font-weight:800;flex-shrink:0}
.toc-cat-name{font-size:.8rem;font-weight:600;color:#374151}
.toc-cat-count{font-size:.7rem;color:#9CA3AF}
.toc-divider{border:none;border-top:2px solid #F3F4F6;margin:1.5rem 0}

/* ── CATEGORY SECTION ───────────────────────────────────── */
.cat-section{padding:0 0 1.5rem}
.cat-header{display:flex;align-items:center;gap:.85rem;padding:1rem 1.2rem;margin-bottom:1rem;
  border-radius:10px;position:relative;overflow:hidden}
.cat-header-icon{width:44px;height:44px;border-radius:8px;background:rgba(255,255,255,.25);
  display:flex;align-items:center;justify-content:center;font-size:1.25rem;flex-shrink:0}
.cat-header-text .cat-name{font-size:1.1rem;font-weight:800;color:#fff;margin-bottom:.15rem}
.cat-header-text .cat-meta{font-size:.75rem;color:rgba(255,255,255,.75)}
.cat-header-text .cat-desc{font-size:.75rem;color:rgba(255,255,255,.65);margin-top:.2rem}

/* ── PRODUCT GRID ───────────────────────────────────────── */
.products-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:.7rem}
.product-card{border:1px solid #E5E7EB;border-radius:8px;overflow:hidden;background:#fff;
  break-inside:avoid;page-break-inside:avoid}
.product-img{width:100%;aspect-ratio:1;object-fit:cover;background:#F8FAFC;display:block}
.product-body{padding:.6rem .7rem}
.product-cat-tag{font-size:.6rem;font-weight:700;color:#7C3AED;text-transform:uppercase;letter-spacing:.04em;margin-bottom:.2rem}
.product-name{font-size:.75rem;font-weight:700;color:#1F2937;margin-bottom:.15rem;line-height:1.3;
  display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.product-code{font-size:.62rem;color:#9CA3AF;font-family:monospace;margin-bottom:.3rem}
.product-price{font-size:.88rem;font-weight:800;color:#FF4DA6}
.product-orig{font-size:.68rem;text-decoration:line-through;color:#9CA3AF;margin-left:.3rem}
.product-off{font-size:.6rem;font-weight:700;color:#10B981;margin-left:.25rem}
.product-badges{display:flex;gap:.2rem;flex-wrap:wrap;margin-top:.3rem}
.product-badge{font-size:.55rem;font-weight:700;padding:.1rem .35rem;border-radius:3px;text-transform:uppercase}
.badge-t{background:#FFF0F7;color:#FF4DA6}
.badge-b{background:#FFFBEB;color:#D97706}
.badge-n{background:#ECFDF5;color:#10B981}
.badge-d{background:#FEE2E2;color:#DC2626}

/* ── SECTION FOOTER ─────────────────────────────────────── */
.cat-footer{display:flex;justify-content:space-between;align-items:center;
  padding:.55rem 1rem;background:#1F2937;border-radius:6px;margin-top:.85rem;
  font-size:.7rem;color:rgba(255,255,255,.6)}

/* ── BACK COVER ─────────────────────────────────────────── */
.back-cover{background:linear-gradient(145deg,#1a0533,#1e1348,#0f1f3d);
  color:#fff;display:flex;flex-direction:column;justify-content:center;align-items:center;
  text-align:center;padding:3rem 2.5rem;min-height:80vh;position:relative;overflow:hidden}

/* ── PRINT OVERRIDES ────────────────────────────────────── */
@media print {
  .toolbar{display:none!important}
  .page-wrapper{margin-top:0;max-width:none;background:none}
  body{background:#fff}
  .section-break{break-before:page;page-break-before:always}
  .cover-page,.back-cover{min-height:0;height:100%;padding:2cm 2cm}
  .products-grid{grid-template-columns:repeat(4,1fr);gap:.55rem}
  .cat-section{padding-bottom:1rem}
}

/* ── SCREEN ─────────────────────────────────────────────── */
@media screen {
  .section-break{border-top:3px dashed #e5e7eb;margin-top:2rem;padding-top:2rem}
  .cat-section{padding:0 1.5rem 1.5rem}
  .toc-page{padding:2.5rem 2.5rem}
  .cover-page,.back-cover{min-height:600px}
}
</style>
</head>
<body>

<!-- Toolbar (screen only) -->
<div class="toolbar">
  <span class="toolbar-title">📄 <?= e($shopName) ?> — Product Catalogue 2026</span>
  <div class="toolbar-btns">
    <button class="btn-back" onclick="history.back()">← Back</button>
    <button class="btn-print" onclick="window.print()">🖨 Print / Save as PDF</button>
  </div>
</div>

<div class="page-wrapper">

<!-- ══════════════════════════════════════════════════════════
     COVER PAGE
════════════════════════════════════════════════════════════ -->
<div class="cover-page">
  <div class="cover-deco cover-deco-1"></div>
  <div class="cover-deco cover-deco-2"></div>
  <div class="cover-deco cover-deco-3"></div>
  <div class="cover-inner">
    <div class="cover-badge">✦ Official Product Catalogue ✦</div>
    <div class="cover-logo"><?= e($shopName) ?></div>
    <div class="cover-tagline"><?= e($shopTagline) ?></div>
    <div class="cover-rule"></div>
    <div class="cover-edition">2026 Edition</div>
    <div class="cover-stats">
      <div><div class="cover-stat-num"><?= count($categoryProducts) ?>+</div><div class="cover-stat-lbl">Categories</div></div>
      <div><div class="cover-stat-num"><?= $totalProducts ?>+</div><div class="cover-stat-lbl">Products</div></div>
      <div><div class="cover-stat-num">100%</div><div class="cover-stat-lbl">Customizable</div></div>
    </div>
    <div class="cover-contacts">
      <?php if ($shopPhone): ?><div>📞 <?= e($shopPhone) ?></div><?php endif; ?>
      <?php if ($shopWhatsapp): ?><div>💬 wa.me/<?= e($shopWhatsapp) ?></div><?php endif; ?>
      <?php if ($shopEmail): ?><div>✉ <?= e($shopEmail) ?></div><?php endif; ?>
      <?php if ($shopAddress): ?><div>📍 <?= e($shopAddress) ?></div><?php endif; ?>
    </div>
  </div>
</div>

<!-- ══════════════════════════════════════════════════════════
     TABLE OF CONTENTS
════════════════════════════════════════════════════════════ -->
<div class="toc-page section-break">
  <div class="toc-eyebrow">Inside this catalogue</div>
  <div class="toc-heading">Table of Contents</div>
  <div class="toc-sub">Browse <?= $totalProducts ?>+ personalized gift products across <?= count($categoryProducts) ?> categories</div>
  <div class="toc-grid">
    <?php $i=1; foreach ($categoryProducts as $cpd): ?>
    <div class="toc-item">
      <div class="toc-num"><?= $i++ ?></div>
      <div>
        <div class="toc-cat-name"><?= e($cpd['cat']['name']) ?></div>
        <div class="toc-cat-count"><?= count($cpd['products']) ?> products</div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <hr class="toc-divider">
  <p style="font-size:.75rem;color:#9CA3AF;text-align:center">All products are 100% customizable &nbsp;·&nbsp; Same day preparation available &nbsp;·&nbsp; Bulk order discounts available</p>
</div>

<!-- ══════════════════════════════════════════════════════════
     CATEGORY PAGES
════════════════════════════════════════════════════════════ -->
<?php foreach ($categoryProducts as $cpd):
  $cat   = $cpd['cat'];
  $prods = $cpd['products'];
  $color = $cat['color'] ?? '#FF4DA6';
?>
<div class="cat-section section-break">

  <!-- Category header -->
  <div class="cat-header" style="background:linear-gradient(135deg,<?= e($color) ?>,#7C3AED)">
    <div class="cat-header-icon">🎁</div>
    <div class="cat-header-text">
      <div class="cat-name"><?= e($cat['name']) ?></div>
      <div class="cat-meta"><?= count($prods) ?> products &nbsp;·&nbsp; All customizable</div>
      <?php if ($cat['description']): ?>
      <div class="cat-desc"><?= e(mb_strimwidth($cat['description'],0,110,'…')) ?></div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Products -->
  <div class="products-grid">
    <?php foreach ($prods as $p):
      $pDisc = (!empty($p['compare_price']) && $p['compare_price'] > $p['price'])
               ? round((($p['compare_price'] - $p['price']) / $p['compare_price']) * 100) : 0;
    ?>
    <div class="product-card">
      <img src="<?= e(productImage($p)) ?>" alt="<?= e($p['name']) ?>" class="product-img" loading="lazy">
      <div class="product-body">
        <div class="product-cat-tag"><?= e($p['category_name']) ?></div>
        <div class="product-name"><?= e($p['name']) ?></div>
        <div class="product-code"># <?= e($p['code']) ?></div>
        <div>
          <span class="product-price">₹<?= number_format($p['price']) ?></span>
          <?php if (!empty($p['compare_price']) && $p['compare_price'] > $p['price']): ?>
          <span class="product-orig">₹<?= number_format($p['compare_price']) ?></span>
          <span class="product-off"><?= $pDisc ?>% off</span>
          <?php endif; ?>
        </div>
        <div class="product-badges">
          <?php if ($p['is_trending']): ?><span class="product-badge badge-t">Trending</span><?php endif; ?>
          <?php if ($p['is_best_seller']): ?><span class="product-badge badge-b">Best Seller</span><?php endif; ?>
          <?php if ($p['is_new_arrival']): ?><span class="product-badge badge-n">New</span><?php endif; ?>
          <?php if ($pDisc >= 10): ?><span class="product-badge badge-d"><?= $pDisc ?>% OFF</span><?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="cat-footer">
    <span><?= e($shopName) ?> &nbsp;·&nbsp; <?= e($shopTagline) ?></span>
    <span><?= e($shopPhone) ?> &nbsp;·&nbsp; wa.me/<?= e($shopWhatsapp) ?></span>
  </div>

</div>
<?php endforeach; ?>

<!-- ══════════════════════════════════════════════════════════
     BACK COVER
════════════════════════════════════════════════════════════ -->
<div class="back-cover section-break">
  <div class="cover-deco cover-deco-1"></div>
  <div class="cover-deco cover-deco-2"></div>
  <div class="cover-inner">
    <div style="font-size:2.5rem;margin-bottom:.75rem">🎁</div>
    <div class="cover-logo"><?= e($shopName) ?></div>
    <div class="cover-tagline"><?= e($shopTagline) ?></div>
    <div class="cover-rule"></div>
    <div style="display:flex;justify-content:center;gap:1.5rem;flex-wrap:wrap;margin-bottom:1.5rem;font-size:.8rem;opacity:.8">
      <span>✦ 100% Customizable</span>
      <span>✦ Same Day Prep</span>
      <span>✦ Store Pickup</span>
      <span>✦ Bulk Discounts</span>
    </div>
    <div class="cover-contacts">
      <?php if ($shopPhone): ?><div>📞 <?= e($shopPhone) ?></div><?php endif; ?>
      <?php if ($shopWhatsapp): ?><div>💬 wa.me/<?= e($shopWhatsapp) ?></div><?php endif; ?>
      <?php if ($shopEmail): ?><div>✉ <?= e($shopEmail) ?></div><?php endif; ?>
      <?php if ($shopAddress): ?><div>📍 <?= e($shopAddress) ?></div><?php endif; ?>
    </div>
    <div style="margin-top:1.5rem;font-size:.72rem;opacity:.35">© <?= date('Y') ?> <?= e($shopName) ?>. All rights reserved.</div>
  </div>
</div>

</div><!-- /.page-wrapper -->

<script>
window.addEventListener('load', function() {
  setTimeout(function() {
    if (confirm('Ready to save as PDF?\n\nClick OK → then choose "Save as PDF" in the print dialog.\nTip: Set margins to "None" or "Minimum" for best results.')) {
      window.print();
    }
  }, 600);
});
</script>
</body>
</html>
