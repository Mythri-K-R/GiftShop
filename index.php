<?php
require_once 'includes/init.php';
$pageTitle = getSetting('shop_name','Ratna Graphix') . ' — ' . getSetting('shop_tagline','Premium Gifts');
$pageDesc  = getSetting('meta_description','');

$banners      = getActiveBanners();
$categories   = dbRows("SELECT * FROM categories WHERE parent_id IS NOT NULL AND is_active = 1 ORDER BY display_order ASC");
$trending     = getProducts(['trending' => 1], 12);
$bestSellers  = getProducts(['best_seller' => 1], 12);
$newArrivals  = getProducts(['new_arrival' => 1], 8);
$featured     = getProducts(['featured' => 1], 8);
$reviews      = getReviews(12);
$shopPhone    = getSetting('shop_phone','');
$waNumber     = getSetting('shop_whatsapp','919876543210');
?>
<?php include 'components/header.php'; ?>

<!-- Hero Slider ─────────────────────────────────────────── -->
<section class="hero-slider">
  <div class="hero-slides-track">
    <?php if (empty($banners)): ?>
    <div class="hero-slide">
      <div style="width:100%;height:100%;background:linear-gradient(135deg,#FF4DA6,#7C3AED,#2563EB)"></div>
      <div class="hero-overlay">
        <div class="hero-content">
          <h1>Premium Personalized Gifts</h1>
          <p>Mugs, frames, keychains, LED lamps & more — customized with love</p>
          <a href="products.php" class="btn-grad me-2"><i class="bi bi-bag-heart"></i> Shop Now</a>
          <a href="catalogue.php" class="btn-wa"><i class="bi bi-book"></i> View Catalogue</a>
        </div>
      </div>
    </div>
    <?php else: ?>
    <?php foreach ($banners as $banner): ?>
    <div class="hero-slide">
      <img src="<?= e($banner['image']) ?>" alt="<?= e($banner['title']) ?>" loading="lazy">
      <div class="hero-overlay">
        <div class="hero-content" style="background: transparent; max-width: 800px; margin: 0 auto; padding: 2rem;">
          <h1 style="text-shadow: 0 4px 20px rgba(0,0,0,0.8), 0 1px 8px rgba(0,0,0,0.6); font-weight: 900; letter-spacing: 0.5px;"><?= e($banner['title']) ?></h1>
          <?php if ($banner['subtitle']): ?>
          <p style="text-shadow: 0 2px 10px rgba(0,0,0,0.8); font-weight: 600; font-size: clamp(1.1rem, 2.5vw, 1.4rem); margin-bottom: 2rem;"><?= e($banner['subtitle']) ?></p>
          <?php endif; ?>
          <div class="hero-btns" style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="<?= e($banner['button_link']) ?>" class="btn-grad me-2" style="font-size: 1.1rem; padding: 0.8rem 2rem; box-shadow: 0 8px 25px rgba(255, 77, 166, 0.4);">
              <?= e($banner['button_text']) ?> <i class="bi bi-arrow-right"></i>
            </a>
          <a href="https://wa.me/<?= e($waNumber) ?>" target="_blank" class="btn-wa">
            <i class="bi bi-whatsapp"></i> WhatsApp
          </a>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <button class="hero-nav-btn hero-prev" aria-label="Previous"><i class="bi bi-chevron-left"></i></button>
  <button class="hero-nav-btn hero-next" aria-label="Next"><i class="bi bi-chevron-right"></i></button>
  <div class="hero-dots"></div>
</section>

<!-- Shop Highlights Bar ─────────────────────────────────── -->
<div style="background:var(--grad-pp);padding:.6rem 0;overflow:hidden">
  <div class="container">
    <div class="d-flex gap-4 overflow-x-auto" style="scrollbar-width:none;white-space:nowrap">
      <?php
      $hls = [
        ['bi bi-lightning-charge-fill','Same Day Preparation'],
        ['bi bi-star-fill','Premium Quality'],
        ['bi bi-shop','Store Pickup'],
        ['bi bi-palette-fill','100% Customizable'],
        ['bi bi-gift-fill','Bulk Orders Available'],
        ['bi bi-telephone-fill','Dedicated Support'],
        ['bi bi-shield-check','Quality Guarantee'],
      ];
      foreach ($hls as $h):?>
      <div class="d-flex align-items-center gap-2 flex-shrink-0 text-white" style="font-size:.83rem;font-weight:600">
        <i class="<?= $h[0] ?>"></i><?= $h[1] ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- Featured Categories ──────────────────────────────────── -->
<section class="section">
  <div class="container">
    <div class="section-header">
      <span class="section-tag"><i class="bi bi-grid-3x3-gap"></i> Browse Categories</span>
      <h2 class="section-title">Shop by <span class="grad-text">Category</span></h2>
      <p class="section-subtitle">Explore our wide range of personalized gift categories</p>
      <div class="divider-grad"></div>
    </div>
    <div style="display:flex;gap:1rem;overflow-x:auto;padding-bottom:.5rem;padding-top:8px;scrollbar-width:none;-ms-overflow-style:none">
      <?php foreach ($categories as $cat): ?>
      <a href="category.php?slug=<?= e($cat['slug']) ?>" class="category-card d-block flex-shrink-0" style="width:160px;min-width:160px">
        <div class="category-card-img">
          <img src="<?= e(categoryImage($cat)) ?>" alt="<?= e($cat['name']) ?>" loading="lazy">
        </div>
        <div class="category-card-body text-center">
          <div class="category-card-name" style="font-size: .95rem; font-weight: 700; margin: 0; padding: .2rem 0;"><?= e($cat['name']) ?></div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <style>
      div[style*="overflow-x:auto"]::-webkit-scrollbar { display: none; }
    </style>
    <div class="text-center mt-4">
      <a href="categories.php" class="btn-outline-pink"><i class="bi bi-grid"></i> All Categories</a>
    </div>
  </div>
</section>

<!-- Trending Products ───────────────────────────────────── -->
<?php if (!empty($trending)): ?>
<section class="section" style="padding-top:0;background:var(--light-bg)">
  <div class="container">
    <div class="section-header">
      <span class="section-tag"><i class="bi bi-fire"></i> Hot Right Now</span>
      <h2 class="section-title"><span class="grad-text">Trending</span> Products</h2>
      <div class="divider-grad"></div>
    </div>
    <div class="products-slider-wrap">
      <button class="slider-nav-btn slider-prev" aria-label="Prev"><i class="bi bi-chevron-left"></i></button>
      <div class="products-slider">
        <?php foreach ($trending as $product): ?>
        <div class="product-card-wrap">
          <?php include 'components/product-card.php'; ?>
        </div>
        <?php endforeach; ?>
      </div>
      <button class="slider-nav-btn slider-next" aria-label="Next"><i class="bi bi-chevron-right"></i></button>
    </div>
    <div class="text-center mt-4">
      <a href="products.php?filter=trending" class="btn-grad"><i class="bi bi-fire"></i> View All Trending</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- Best Sellers ────────────────────────────────────────── -->
<?php if (!empty($bestSellers)): ?>
<section class="section" style="padding-top:0">
  <div class="container">
    <div class="section-header">
      <span class="section-tag"><i class="bi bi-trophy"></i> Customer Favorites</span>
      <h2 class="section-title">Best <span class="grad-text">Selling</span> Products</h2>
      <div class="divider-grad"></div>
    </div>
    <div class="products-slider-wrap">
      <button class="slider-nav-btn slider-prev" aria-label="Prev"><i class="bi bi-chevron-left"></i></button>
      <div class="products-slider">
        <?php foreach ($bestSellers as $product): ?>
        <div class="product-card-wrap">
          <?php include 'components/product-card.php'; ?>
        </div>
        <?php endforeach; ?>
      </div>
      <button class="slider-nav-btn slider-next" aria-label="Next"><i class="bi bi-chevron-right"></i></button>
    </div>
    <div class="text-center mt-4">
      <a href="products.php?filter=bestseller" class="btn-grad2"><i class="bi bi-star-fill"></i> View All Best Sellers</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- New Arrivals ────────────────────────────────────────── -->
<?php if (!empty($newArrivals)): ?>
<section class="section" style="padding-top:0;background:var(--light-bg)">
  <div class="container">
    <div class="section-header">
      <span class="section-tag"><i class="bi bi-stars"></i> Fresh In Store</span>
      <h2 class="section-title">New <span class="grad-text">Arrivals</span></h2>
      <div class="divider-grad"></div>
    </div>
    <div class="row g-3">
      <?php foreach ($newArrivals as $product): ?>
      <div class="col-6 col-md-4 col-lg-3">
        <?php include 'components/product-card.php'; ?>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
      <a href="products.php?filter=new" class="btn-outline-pink"><i class="bi bi-stars"></i> All New Arrivals</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- CTA Banner ──────────────────────────────────────────── -->
<section style="background:var(--grad-pp);padding:3rem 0;position:relative;overflow:hidden">
  <div style="position:absolute;top:-50%;right:-10%;width:500px;height:500px;border-radius:50%;background:rgba(255,255,255,.06);pointer-events:none"></div>
  <div style="position:absolute;bottom:-40%;left:-5%;width:400px;height:400px;border-radius:50%;background:rgba(255,255,255,.05);pointer-events:none"></div>
  <div class="container position-relative text-center text-white">
    <h2 style="font-size:clamp(1.6rem,4vw,2.5rem);font-weight:800;margin-bottom:.75rem">Download Our Product Catalogue</h2>
    <p style="opacity:.85;font-size:1rem;margin-bottom:1.75rem;max-width:500px;margin-left:auto;margin-right:auto">Browse all our products in a beautifully designed PDF catalogue. Perfect for bulk orders and reference.</p>
    <div class="d-flex justify-content-center gap-3 flex-wrap">
      <a href="catalogue.php" class="btn" style="background:#fff;color:var(--purple);font-weight:700;border-radius:50px;padding:.75rem 2rem;box-shadow:0 4px 20px rgba(0,0,0,.15)">
        <i class="bi bi-book-half"></i> View Catalogue
      </a>
      <a href="https://wa.me/<?= e($waNumber) ?>?text=<?= urlencode('Hello! I would like to get your product catalogue.') ?>"
         target="_blank" class="btn-wa">
        <i class="bi bi-whatsapp"></i> Request on WhatsApp
      </a>
    </div>
  </div>
</section>

<!-- Shop Highlights ─────────────────────────────────────── -->
<section class="section">
  <div class="container">
    <div class="section-header">
      <span class="section-tag">Why Ratna Graphix</span>
      <h2 class="section-title">The <span class="grad-text">Ratna Graphix</span> Difference</h2>
      <div class="divider-grad"></div>
    </div>
    <div class="highlights-grid">
      <?php
      $highlights = [
        ['bi bi-palette-fill','100% Customizable','Add your photos, names, and messages to any product'],
        ['bi bi-lightning-charge-fill','Same Day Preparation','Order before 2 PM for same day production'],
        ['bi bi-gem','Premium Materials','We use only the finest materials for lasting quality'],
        ['bi bi-currency-rupee','Affordable Pricing','Best quality at the most competitive prices'],
        ['bi bi-boxes','Bulk Orders','Special discounts for bulk and corporate orders'],
        ['bi bi-shop','Store Pickup','Collect your order directly from our store'],
        ['bi bi-telephone-fill','Dedicated Support','Available 7 days a week for your queries'],
        ['bi bi-shield-check','Quality Guarantee','100% satisfaction guaranteed on all products'],
        ['bi bi-gift-fill','Gift Packaging','Beautiful packaging for every order'],
        ['bi bi-whatsapp','Easy Ordering','Order conveniently via WhatsApp'],
      ];
      foreach ($highlights as $h): ?>
      <div class="highlight-card">
        <div class="highlight-icon"><i class="bi <?= $h[0] ?>"></i></div>
        <div class="highlight-title"><?= $h[1] ?></div>
        <div class="highlight-text"><?= $h[2] ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Reviews ─────────────────────────────────────────────── -->
<?php if (!empty($reviews)): ?>
<section class="section" style="background:var(--light-bg)">
  <div class="container">
    <div class="section-header">
      <span class="section-tag"><i class="bi bi-chat-quote"></i> What Customers Say</span>
      <h2 class="section-title">Happy <span class="grad-text">Customers</span></h2>
      <p class="section-subtitle">Join thousands of satisfied customers across India</p>
      <div class="divider-grad"></div>
    </div>
    <div class="row g-3">
      <?php foreach (array_slice($reviews, 0, 6) as $review): ?>
      <div class="col-md-6 col-lg-4">
        <div class="review-card">
          <div class="review-stars">
            <?= str_repeat('<i class="bi bi-star-fill"></i>', min(5,$review['rating'])) ?>
          </div>
          <p class="review-text">"<?= e(mb_strimwidth($review['review'],0,160,'…')) ?>"</p>
          <div class="review-author">
            <div class="review-avatar" style="background:var(--grad-pp)">
              <?= strtoupper(substr($review['name'],0,1)) ?>
            </div>
            <div>
              <div class="review-name"><?= e($review['name']) ?></div>
              <?php if ($review['product']): ?>
              <div class="review-location" style="font-size:.72rem;color:var(--pink)"><?= e($review['product']) ?></div>
              <?php endif; ?>
              <?php if ($review['location']): ?>
              <div class="review-location"><i class="bi bi-geo-alt" style="font-size:.7rem"></i> <?= e($review['location']) ?></div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- Instagram / Gallery Teaser ──────────────────────────── -->
<section class="section" style="padding-top:0">
  <div class="container">
    <div class="section-header">
      <span class="section-tag"><i class="bi bi-instagram"></i> @ratnagraphix</span>
      <h2 class="section-title">Our <span class="grad-text">Gallery</span></h2>
      <div class="divider-grad"></div>
    </div>
    <div class="row g-2">
      <?php
      $galleryImgs = [
        'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?w=300&h=300&fit=crop',
        'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?w=300&h=300&fit=crop',
        'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=300&h=300&fit=crop',
        'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=300&h=300&fit=crop',
        'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=300&h=300&fit=crop',
        'https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?w=300&h=300&fit=crop',
      ];
      foreach ($galleryImgs as $gimg): ?>
      <div class="col-4 col-md-2">
        <div style="padding-top:100%;position:relative;border-radius:var(--radius-sm);overflow:hidden">
          <img src="<?= $gimg ?>" alt="Gallery" loading="lazy"
               style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .4s ease"
               onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform=''">
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
      <a href="<?= e(getSetting('instagram_url','#')) ?>" target="_blank" class="btn-outline-pink">
        <i class="bi bi-instagram"></i> Follow on Instagram
      </a>
    </div>
  </div>
</section>

<!-- WhatsApp CTA ─────────────────────────────────────────── -->
<section style="background:linear-gradient(135deg,#075e54,#128C7E);padding:2.5rem 0">
  <div class="container text-center text-white">
    <h3 style="font-weight:800;font-size:clamp(1.2rem,3vw,1.8rem);margin-bottom:.6rem">
      <i class="bi bi-whatsapp"></i> Place Your Order on WhatsApp
    </h3>
    <p style="opacity:.85;font-size:.95rem;margin-bottom:1.5rem">
      Just drop a message — we'll help you customize and order the perfect gift!
    </p>
    <a href="https://wa.me/<?= e($waNumber) ?>?text=<?= urlencode("Hello! I'm interested in ordering customized gifts from Ratna Graphix. Can you help?") ?>"
       target="_blank" class="btn"
       style="background:#25D366;color:#fff;border-radius:50px;padding:.75rem 2.5rem;font-weight:700;font-size:1rem;box-shadow:0 4px 20px rgba(0,0,0,.2);border:none">
      <i class="bi bi-whatsapp"></i> Chat on WhatsApp — <?= e($shopPhone) ?>
    </a>
  </div>
</section>

<?php include 'components/footer.php'; ?>
