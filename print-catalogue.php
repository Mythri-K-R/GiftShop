<?php
require_once 'includes/init.php';
$shopName     = getSetting('shop_name','Ratna Graphix');
$shopPhone    = getSetting('shop_phone','');
$shopWhatsapp = getSetting('shop_whatsapp','');
$shopAddress  = getSetting('shop_address','');
$shopEmail    = getSetting('shop_email','');

// Fetch all active products
$prods = dbRows("SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id=c.id WHERE p.is_active=1 ORDER BY c.display_order ASC, p.id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($shopName) ?> — Product Catalogue</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

/* ── Reset ──────────────────────────────────────────────── */
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Inter',Arial,sans-serif;background:#fff;color:#1F2937;font-size:12px}

/* ── Print page setup ───────────────────────────────────── */
@page{size:A4 portrait;margin:1cm 1cm 1.5cm 1cm}

/* ── Screen wrapper ─────────────────────────────────────── */
.page-wrapper{max-width:21cm;margin:0 auto;background:#fff;padding:1cm 1cm 1.5cm 1cm; position: relative;}

/* ── Toolbar (screen only) ──────────────────────────────── */
.toolbar{position:fixed;top:0;left:0;right:0;z-index:999;background:#1F2937;color:#fff;
  padding:.6rem 1.5rem;display:flex;align-items:center;justify-content:space-between;gap:.75rem}
.toolbar-title{font-weight:700;font-size:.9rem;opacity:.9}
.toolbar-btns{display:flex;gap:.5rem}
.btn-print{background:linear-gradient(135deg,#FF4DA6,#7C3AED);color:#fff;border:none;
  border-radius:50px;padding:.45rem 1.25rem;font-weight:700;cursor:pointer;font-size:.85rem}
.btn-back{background:transparent;color:rgba(255,255,255,.7);border:1.5px solid rgba(255,255,255,.3);
  border-radius:50px;padding:.45rem 1rem;font-weight:600;cursor:pointer;font-size:.85rem}

/* ── Letterhead ─────────────────────────────────────────── */
.letterhead{display:flex;flex-direction:column;justify-content:center;align-items:center;background:linear-gradient(135deg,#2d0a4e 0%,#1a1060 100%);color:#fff;padding:2.5rem 2rem;border-radius:12px;margin-bottom:2rem;box-shadow:0 8px 20px rgba(0,0,0,.15);position:relative;overflow:hidden}
.lh-deco{position:absolute;border-radius:50%;opacity:.15;pointer-events:none}
.lh-deco-1{width:200px;height:200px;background:#FF4DA6;top:-100px;left:-50px}
.lh-deco-2{width:150px;height:150px;background:#7C3AED;bottom:-50px;right:-30px}
.lh-content{position:relative;z-index:1;display:flex;justify-content:space-between;align-items:center;width:100%;gap:1rem}
.lh-brand{display:flex;align-items:center;gap:1.5rem}
.lh-name{font-size:3.2rem;font-weight:900;letter-spacing:-1px;background:linear-gradient(135deg,#fff,rgba(255,255,255,.8));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;line-height:1}
.lh-details{text-align:right;font-size:.85rem;color:rgba(255,255,255,.85);line-height:1.6;font-weight:500;display:flex;flex-direction:column;align-items:flex-end;gap:.25rem}

/* ── PRODUCT GRID ───────────────────────────────────────── */
.products-grid{display:flex;flex-wrap:wrap;gap:1.5rem 1rem}
.product-card{width:calc(25% - 0.75rem);text-align:center;break-inside:avoid;page-break-inside:avoid;margin-bottom:1rem}
.product-img{width:100%;aspect-ratio:1;object-fit:contain;background:#fff;display:block;margin-bottom:.5rem;border-radius:6px;border:1px solid #E5E7EB;padding:4px}
.product-name{font-size:.7rem;font-weight:600;color:#374151;margin-bottom:.2rem;line-height:1.3;
  display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.product-price{font-size:.9rem;font-weight:800;color:#C51A22}

/* ── Footer / Watermark ─────────────────────────────────── */
.watermark{position:fixed;bottom:0.2cm;left:0;right:0;text-align:center;font-size:.7rem;color:#9CA3AF;font-weight:600;text-transform:uppercase;letter-spacing:.1em;z-index:999}

/* ── PRINT OVERRIDES ────────────────────────────────────── */
@media print {
  .toolbar{display:none!important}
  .page-wrapper{margin:0;max-width:none;padding:0;box-shadow:none}
  body{background:#fff;padding-bottom:1cm}
  .watermark{position:fixed;bottom:0;}
}

/* ── SCREEN ─────────────────────────────────────────────── */
@media screen {
  body{background:#f0f0f0}
  .page-wrapper{margin-top:60px;margin-bottom:60px;box-shadow:0 10px 25px rgba(0,0,0,.1)}
  .watermark{position:absolute;bottom:0.5cm;}
}
</style>
</head>
<body>

<!-- Toolbar (screen only) -->
<div class="toolbar">
  <span class="toolbar-title">📄 <?= e($shopName) ?> — Product Catalogue</span>
  <div class="toolbar-btns">
    <button class="btn-back" onclick="history.back()">← Back</button>
    <button class="btn-print" onclick="window.print()">🖨 Print / Save as PDF</button>
  </div>
</div>

<div class="page-wrapper">

  <!-- Watermark on every page -->
  <div class="watermark">
    Created by Mitra Softwares
  </div>

  <!-- Letterhead -->
  <div class="letterhead">
    <div class="lh-deco lh-deco-1"></div>
    <div class="lh-deco lh-deco-2"></div>
    <div class="lh-content">
      <div class="lh-brand">
        <img src="assets/img/logo.svg" alt="Logo" height="65" style="filter: brightness(0) invert(1);" onerror="this.style.display='none'">
        <div class="lh-name"><?= e($shopName) ?></div>
      </div>
      <div class="lh-details">
        <?php if ($shopAddress): ?><div><i class="bi bi-geo-alt-fill"></i> <?= e($shopAddress) ?></div><?php endif; ?>
        <?php if ($shopPhone): ?><div>📞 <?= e($shopPhone) ?></div><?php endif; ?>
        <?php if ($shopWhatsapp): ?><div>💬 wa.me/<?= e($shopWhatsapp) ?></div><?php endif; ?>
        <?php if ($shopEmail): ?><div>✉ <?= e($shopEmail) ?></div><?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Products -->
  <div class="products-grid">
    <?php foreach ($prods as $p): ?>
    <div class="product-card">
      <?php 
        $imgSrc = $p['thumbnail'];
        if ($imgSrc && !str_starts_with($imgSrc, 'http') && !str_starts_with($imgSrc, '/')) {
            $imgSrc = $imgSrc; // already relative to site root
        }
        $imgSrc = $imgSrc ?: 'https://placehold.co/400x400/f3e8ff/7c3aed?text=P';
      ?>
      <img src="<?= e($imgSrc) ?>" alt="<?= e($p['name']) ?>" class="product-img" loading="lazy">
      <div class="product-name"><?= e($p['name']) ?></div>
      <div class="product-price">₹ <?= number_format($p['price']) ?></div>
    </div>
    <?php endforeach; ?>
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
