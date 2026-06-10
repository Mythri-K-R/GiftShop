<?php
require_once 'includes/init.php';
$pageTitle = 'About Us';
$pageDesc  = 'Learn about Ratna Graphix — premium customized gift shop.';
$shopName  = getSetting('shop_name','Ratna Graphix');
$shopPhone = getSetting('shop_phone','');
$waNumber  = getSetting('shop_whatsapp','919876543210');
?>
<?php include 'components/header.php'; ?>

<div class="page-hero">
  <div class="container">
    <h1><i class="bi bi-info-circle"></i> About <?= e($shopName) ?></h1>
    <p>Your trusted destination for premium personalized gifts</p>
  </div>
</div>

<div class="breadcrumb-section">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house"></i> Home</a></li>
        <li class="breadcrumb-item active">About Us</li>
      </ol>
    </nav>
  </div>
</div>

<!-- Our Story -->
<section class="section">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <div style="border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow-lg)">
          <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=700&h=500&fit=crop" alt="About Ratna Graphix" style="width:100%;display:block">
        </div>
      </div>
      <div class="col-lg-6">
        <span class="section-tag">Our Story</span>
        <h2 class="section-title mt-2">We Create <span class="grad-text">Memorable Gifts</span></h2>
        <div class="divider-grad" style="margin-left:0"></div>
        <p style="color:var(--text);line-height:1.8;margin-top:1.25rem;font-size:.95rem">
          <?= e($shopName) ?> was founded with one simple belief — every gift should be personal, meaningful, and made with love.
          We started as a small photo printing shop and grew into a full-fledged personalized gift store serving thousands of happy customers across India.
        </p>
        <p style="color:var(--text);line-height:1.8;font-size:.95rem">
          Today, we offer an extensive range of customized products — from magic mugs and photo frames to LED lamps, t-shirts, corporate hampers, and much more.
          Every product is crafted with attention to detail and the highest quality materials.
        </p>
        <div class="row g-3 mt-3">
          <?php
          $stats = [['5000+','Happy Customers'],['150+','Products'],['15+','Categories'],['5★','Average Rating']];
          foreach ($stats as $s): ?>
          <div class="col-6">
            <div style="text-align:center;padding:1.25rem;background:var(--light-bg);border-radius:var(--radius);border:1px solid var(--border)">
              <div style="font-size:1.8rem;font-weight:900;background:var(--grad-pp);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text"><?= $s[0] ?></div>
              <div style="font-size:.82rem;color:var(--muted)"><?= $s[1] ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Mission & Vision -->
<section class="section" style="background:var(--light-bg)">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-6">
        <div style="background:#fff;border-radius:var(--radius);padding:2rem;border:1px solid var(--border);height:100%">
          <div style="width:56px;height:56px;border-radius:var(--radius);background:var(--grad-pp);display:flex;align-items:center;justify-content:center;font-size:1.4rem;color:#fff;margin-bottom:1.25rem">🎯</div>
          <h3 style="font-size:1.25rem;font-weight:800;color:var(--dark);margin-bottom:.75rem">Our Mission</h3>
          <p style="color:var(--text);line-height:1.8;font-size:.92rem">To make gift-giving more personal, meaningful, and memorable by offering high-quality customized products at affordable prices with exceptional service.</p>
        </div>
      </div>
      <div class="col-md-6">
        <div style="background:#fff;border-radius:var(--radius);padding:2rem;border:1px solid var(--border);height:100%">
          <div style="width:56px;height:56px;border-radius:var(--radius);background:var(--grad-pb);display:flex;align-items:center;justify-content:center;font-size:1.4rem;color:#fff;margin-bottom:1.25rem">🌟</div>
          <h3 style="font-size:1.25rem;font-weight:800;color:var(--dark);margin-bottom:.75rem">Our Vision</h3>
          <p style="color:var(--text);line-height:1.8;font-size:.92rem">To become India's most trusted personalized gift brand, known for creativity, quality, and the ability to turn ordinary moments into extraordinary memories.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Why Choose Us -->
<section class="section">
  <div class="container">
    <div class="section-header">
      <span class="section-tag">Why Choose Us</span>
      <h2 class="section-title">The <span class="grad-text"><?= e($shopName) ?></span> Promise</h2>
      <div class="divider-grad"></div>
    </div>
    <div class="row g-3">
      <?php
      $promises = [
        ['bi bi-palette-fill','#FF4DA6','100% Personalized','Every product is customized to your exact specifications — names, photos, messages, and colors.'],
        ['bi bi-gem','#7C3AED','Premium Materials','We use only the finest materials — food-safe inks, premium paper, quality fabrics, and durable metals.'],
        ['bi bi-lightning-charge-fill','#2563EB','Same Day Preparation','Order before 2 PM and your product will be ready the same day. We respect your time.'],
        ['bi bi-currency-rupee','#10B981','Honest Pricing','Competitive prices with no hidden costs. Quality products that won\'t break your budget.'],
        ['bi bi-boxes','#F59E0B','Bulk Orders','Special pricing for bulk and corporate orders. Discounts start from just 25 pieces.'],
        ['bi bi-shield-check','#EF4444','Quality Guarantee','100% satisfaction guaranteed. If you\'re not happy, we\'ll make it right — no questions asked.'],
      ];
      foreach ($promises as $p): ?>
      <div class="col-md-6 col-lg-4">
        <div class="highlight-card" style="text-align:left;display:flex;align-items:flex-start;gap:1rem">
          <div style="width:48px;height:48px;border-radius:var(--radius-sm);background:<?= $p[1] ?>20;display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0;color:<?= $p[1] ?>">
            <i class="bi <?= $p[0] ?>"></i>
          </div>
          <div>
            <div class="highlight-title"><?= $p[2] ?></div>
            <div class="highlight-text"><?= $p[3] ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section style="background:var(--grad-pp);padding:3rem 0">
  <div class="container text-center text-white">
    <h2 style="font-size:clamp(1.4rem,3vw,2rem);font-weight:800;margin-bottom:.75rem">Ready to Create Something Special?</h2>
    <p style="opacity:.85;margin-bottom:1.5rem">Browse our products or chat with us on WhatsApp for custom orders</p>
    <div class="d-flex justify-content-center gap-3 flex-wrap">
      <a href="products.php" class="btn" style="background:#fff;color:var(--purple);font-weight:700;border-radius:50px;padding:.65rem 1.75rem;border:none">
        <i class="bi bi-bag-heart"></i> Shop Products
      </a>
      <a href="https://wa.me/<?= e($waNumber) ?>" target="_blank" class="btn-wa">
        <i class="bi bi-whatsapp"></i> Chat with Us
      </a>
    </div>
  </div>
</section>

<?php include 'components/footer.php'; ?>
