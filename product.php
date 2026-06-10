<?php
require_once 'includes/init.php';

$slug = sanitizeInput($_GET['slug'] ?? '');
$id   = (int)($_GET['id'] ?? 0);

$product = $slug ? getProductBySlug($slug) : ($id ? getProduct($id) : null);
if (!$product) {
    http_response_code(404);
    $pageTitle = 'Product Not Found';
    include 'components/header.php';
    echo '<div class="container py-5 text-center"><h2>Product not found</h2><a href="products.php" class="btn-grad mt-3">Browse Products</a></div>';
    include 'components/footer.php';
    exit;
}

// Track view
incrementProductView($product['id']);

$images     = getProductImages($product['id']);
$mainImg    = !empty($images) ? $images[0]['image_url'] : productImage($product);
$allImages  = !empty($images) ? $images : [['image_url' => productImage($product), 'alt_text' => $product['name']]];
$related    = getProducts(['category_id' => $product['category_id']], 8);
$related    = array_filter($related, fn($p) => $p['id'] !== $product['id']);
$discount   = (!empty($product['compare_price']) && $product['compare_price'] > $product['price'])
              ? round((($product['compare_price'] - $product['price']) / $product['compare_price']) * 100) : 0;

$features = array_filter(array_map('trim', explode('|', $product['features'] ?? '')));
$colors   = array_filter(array_map('trim', explode(',', $product['colors'] ?? '')));
$sizes    = array_filter(array_map('trim', explode(',', $product['sizes'] ?? '')));

$waMessage = "Hello Ratna Graphix! 🎁\n\nI'm interested in booking:\n\n"
           . "*Product:* {$product['name']}\n"
           . "*Code:* {$product['code']}\n"
           . "*Price:* ₹{$product['price']}\n"
           . "*Category:* {$product['category_name']}\n\n"
           . "I will collect from your store. Please confirm availability and customization options. Thank you!";

$waPreBook = "Hello Ratna Graphix! 🎁\n\nI'd like to *pre-book* the following product:\n\n"
           . "*Product:* {$product['name']}\n"
           . "*Code:* {$product['code']}\n"
           . "*Price:* ₹{$product['price']}\n"
           . "*Category:* {$product['category_name']}\n\n"
           . "Please let me know when it will be ready for collection. Thank you!";

$pageTitle = $product['name'];
$pageDesc  = $product['meta_desc'] ?: strip_tags($product['description'] ?? 'Custom gift — ' . $product['name']);
?>
<?php include 'components/header.php'; ?>

<!-- Breadcrumb -->
<div class="breadcrumb-section">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house"></i> Home</a></li>
        <li class="breadcrumb-item"><a href="categories.php">Categories</a></li>
        <li class="breadcrumb-item"><a href="category.php?slug=<?= e($product['category_slug']) ?>"><?= e($product['category_name']) ?></a></li>
        <li class="breadcrumb-item active"><?= e(mb_strimwidth($product['name'],0,40,'…')) ?></li>
      </ol>
    </nav>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="row g-4">
      <!-- Gallery -->
      <div class="col-lg-5">
        <div class="product-gallery-wrap">
          <div class="product-main-img" id="main-img-wrap">
            <img src="<?= e($mainImg) ?>" alt="<?= e($product['name']) ?>" id="main-product-img" loading="lazy">
          </div>
          <?php if (count($allImages) > 1): ?>
          <div class="product-thumbs">
            <?php foreach ($allImages as $i => $img): ?>
            <div class="product-thumb <?= $i===0?'active':'' ?>" onclick="switchImage('<?= e($img['image_url']) ?>', this)">
              <img src="<?= e($img['image_url']) ?>" alt="<?= e($img['alt_text'] ?? $product['name']) ?>" loading="lazy">
            </div>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>

          <!-- Share buttons -->
          <div class="d-flex gap-2 mt-3 flex-wrap">
            <button onclick="navigator.share && navigator.share({title:'<?= addslashes(e($product['name'])) ?>',url:location.href})" class="btn btn-sm btn-outline-secondary rounded-pill">
              <i class="bi bi-share"></i> Share
            </button>
            <button data-wishlist
                    data-id="<?= $product['id'] ?>"
                    data-slug="<?= e($product['slug']) ?>"
                    data-name="<?= e($product['name']) ?>"
                    data-price="<?= $product['price'] ?>"
                    data-image="<?= e($mainImg) ?>"
                    data-code="<?= e($product['code']) ?>"
                    class="btn btn-sm btn-outline-danger rounded-pill">
              <i class="bi bi-heart"></i> Wishlist
            </button>
            <button onclick="copyProductLink()" class="btn btn-sm btn-outline-secondary rounded-pill">
              <i class="bi bi-link-45deg"></i> Copy Link
            </button>
          </div>
        </div>
      </div>

      <!-- Product Info -->
      <div class="col-lg-7">
        <div class="product-info">
          <!-- Category tag -->
          <a href="category.php?slug=<?= e($product['category_slug']) ?>"
             class="d-inline-block mb-2" style="font-size:.78rem;font-weight:700;color:var(--purple);text-transform:uppercase;letter-spacing:.05em">
            <i class="bi <?= e($product['category_icon']??'bi-tag') ?>"></i> <?= e($product['category_name']) ?>
          </a>

          <!-- Title -->
          <h1 class="product-title"><?= e($product['name']) ?></h1>

          <!-- Code & Views -->
          <div class="d-flex align-items-center gap-3 mb-3 flex-wrap">
            <span style="font-size:.82rem;color:var(--muted);font-family:monospace">Code: <strong><?= e($product['code']) ?></strong></span>
            <span style="font-size:.82rem;color:var(--muted)"><i class="bi bi-eye"></i> <?= number_format($product['view_count']) ?> views</span>
            <?php if ($product['stock_qty'] > 0): ?>
            <span class="badge bg-success rounded-pill" style="font-size:.75rem"><i class="bi bi-check-circle"></i> In Stock</span>
            <?php else: ?>
            <span class="badge bg-danger rounded-pill" style="font-size:.75rem">Out of Stock</span>
            <?php endif; ?>
          </div>

          <!-- Price -->
          <div class="d-flex align-items-baseline gap-3 mb-3 flex-wrap">
            <span class="product-detail-price"><?= formatPrice($product['price']) ?></span>
            <?php if (!empty($product['compare_price']) && $product['compare_price'] > $product['price']): ?>
            <span style="font-size:1rem;text-decoration:line-through;color:var(--muted)"><?= formatPrice($product['compare_price']) ?></span>
            <span class="badge bg-success rounded-pill"><?= $discount ?>% OFF</span>
            <?php endif; ?>
          </div>

          <!-- Badges -->
          <div class="d-flex gap-2 flex-wrap mb-3">
            <?php if ($product['is_trending']): ?><span class="badge-pill badge-trending"><i class="bi bi-fire"></i> Trending</span><?php endif; ?>
            <?php if ($product['is_best_seller']): ?><span class="badge-pill badge-bestseller"><i class="bi bi-star-fill"></i> Best Seller</span><?php endif; ?>
            <?php if ($product['is_new_arrival']): ?><span class="badge-pill badge-new">New Arrival</span><?php endif; ?>
            <?php if ($product['is_customizable']): ?><span class="badge-pill" style="background:linear-gradient(135deg,#10B981,#0EA5E9);color:#fff"><i class="bi bi-palette"></i> Customizable</span><?php endif; ?>
          </div>

          <!-- Description -->
          <?php if ($product['description']): ?>
          <p class="product-desc"><?= nl2br(e($product['description'])) ?></p>
          <?php endif; ?>

          <!-- Features -->
          <?php if (!empty($features)): ?>
          <ul class="product-features">
            <?php foreach ($features as $feat): ?>
            <li><?= e($feat) ?></li>
            <?php endforeach; ?>
          </ul>
          <?php endif; ?>

          <!-- Meta info table -->
          <div class="table-responsive mb-3">
            <table class="table table-sm" style="font-size:.87rem">
              <?php if ($product['material']): ?><tr><td class="text-muted fw-semibold" style="width:110px">Material</td><td><?= e($product['material']) ?></td></tr><?php endif; ?>
              <?php if ($product['dimensions']): ?><tr><td class="text-muted fw-semibold">Dimensions</td><td><?= e($product['dimensions']) ?></td></tr><?php endif; ?>
              <?php if ($product['weight']): ?><tr><td class="text-muted fw-semibold">Weight</td><td><?= e($product['weight']) ?></td></tr><?php endif; ?>
            </table>
          </div>

          <!-- Colors -->
          <?php if (!empty($colors)): ?>
          <div class="mb-3">
            <span style="font-size:.85rem;font-weight:600;color:var(--dark)">Available Colors:</span>
            <div class="d-flex gap-2 flex-wrap mt-1">
              <?php foreach ($colors as $color): ?>
              <span class="badge rounded-pill" style="background:var(--light-bg);color:var(--text);border:1px solid var(--border);font-size:.8rem"><?= e($color) ?></span>
              <?php endforeach; ?>
            </div>
          </div>
          <?php endif; ?>

          <!-- Sizes -->
          <?php if (!empty($sizes)): ?>
          <div class="mb-3">
            <span style="font-size:.85rem;font-weight:600;color:var(--dark)">Available Sizes:</span>
            <div class="d-flex gap-2 flex-wrap mt-1">
              <?php foreach ($sizes as $size): ?>
              <span class="badge rounded-pill" style="background:var(--light-bg);color:var(--text);border:1px solid var(--border);font-size:.8rem;padding:.3rem .75rem"><?= e($size) ?></span>
              <?php endforeach; ?>
            </div>
          </div>
          <?php endif; ?>

          <!-- Action Buttons -->
          <div class="product-action-btns mt-4">
            <?php if ($product['stock_qty'] > 0): ?>
            <button class="btn btn-add-cart btn-lg"
                    data-add-cart
                    data-id="<?= $product['id'] ?>"
                    data-slug="<?= e($product['slug']) ?>"
                    data-name="<?= e($product['name']) ?>"
                    data-price="<?= $product['price'] ?>"
                    data-image="<?= e($mainImg) ?>"
                    data-code="<?= e($product['code']) ?>"
                    style="flex:1;min-width:160px;padding:.75rem 1.5rem;border-radius:50px;font-size:.95rem">
              <i class="bi bi-cart-plus"></i> Add to Cart
            </button>
            <a href="<?= e(whatsAppUrl($waMessage)) ?>" target="_blank" rel="noopener"
               class="btn btn-wa btn-lg" style="flex:1;min-width:160px;padding:.75rem 1.5rem;border-radius:50px;font-size:.95rem">
              <i class="bi bi-whatsapp"></i> Book on WhatsApp
            </a>
            <?php else: ?>
            <a href="<?= e(whatsAppUrl($waPreBook)) ?>" target="_blank" rel="noopener"
               class="btn btn-wa btn-lg w-100" style="padding:.75rem 1.5rem;border-radius:50px;font-size:.95rem;background:linear-gradient(135deg,#7C3AED,#2563EB)">
              <i class="bi bi-clock-history"></i> Pre-book via WhatsApp
            </a>
            <p class="text-center mt-1 mb-0" style="font-size:.78rem;color:var(--muted)">Currently unavailable — pre-book to be notified when ready</p>
            <?php endif; ?>
          </div>

          <!-- Highlights row -->
          <div class="d-flex gap-3 mt-3 flex-wrap" style="font-size:.8rem;color:var(--muted)">
            <span><i class="bi bi-lightning-charge-fill text-warning"></i> Same Day Prep</span>
            <span><i class="bi bi-shop text-success"></i> Store Pickup</span>
            <span><i class="bi bi-palette-fill" style="color:var(--pink)"></i> 100% Custom</span>
            <span><i class="bi bi-shield-check text-primary"></i> Quality Assured</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Related Products -->
    <?php if (!empty($related)): ?>
    <div class="mt-5">
      <div class="section-header text-start mb-3">
        <h3 class="section-title" style="font-size:1.4rem">More from <span class="grad-text"><?= e($product['category_name']) ?></span></h3>
      </div>
      <div class="products-slider-wrap">
        <button class="slider-nav-btn slider-prev"><i class="bi bi-chevron-left"></i></button>
        <div class="products-slider">
          <?php foreach ($related as $product): ?>
          <div class="product-card-wrap">
            <?php include 'components/product-card.php'; ?>
          </div>
          <?php endforeach; ?>
        </div>
        <button class="slider-nav-btn slider-next"><i class="bi bi-chevron-right"></i></button>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>

<script>
function switchImage(src, thumb) {
  document.getElementById('main-product-img').src = src;
  document.querySelectorAll('.product-thumb').forEach(t => t.classList.remove('active'));
  thumb.classList.add('active');
}
function copyProductLink() {
  navigator.clipboard.writeText(location.href).then(() => toast('Link copied!', 'success', 'bi-check-circle'));
}
</script>

<?php include 'components/footer.php'; ?>
