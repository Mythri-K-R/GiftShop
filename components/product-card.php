<?php
// Usage: include this file with $product array in scope
// Optional: $showQuickView = true
if (!isset($product)) return;
$img = productImage($product);
$discount = (!empty($product['compare_price']) && $product['compare_price'] > $product['price'])
    ? round((($product['compare_price'] - $product['price']) / $product['compare_price']) * 100) : 0;
?>
<div class="product-card h-100">
  <!-- Image -->
  <div class="product-card-img">
    <a href="<?= SITE_URL ?>/product.php?slug=<?= e($product['slug']) ?>">
      <img src="<?= e($img) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
    </a>
    <!-- Badges -->
    <div class="product-badges">
      <?php if ($product['is_trending']): ?>
        <span class="badge-pill badge-trending"><i class="bi bi-fire"></i> Trending</span>
      <?php endif; ?>
      <?php if ($product['is_best_seller']): ?>
        <span class="badge-pill badge-bestseller"><i class="bi bi-star-fill"></i> Best Seller</span>
      <?php endif; ?>
      <?php if ($product['is_new_arrival']): ?>
        <span class="badge-pill badge-new">New</span>
      <?php endif; ?>
      <?php if ($discount >= 10): ?>
        <span class="badge-pill badge-discount"><?= $discount ?>% OFF</span>
      <?php endif; ?>
    </div>
    <!-- Hover Actions -->
    <div class="product-actions">
      <button class="product-action-btn"
              data-wishlist
              data-id="<?= $product['id'] ?>"
              data-slug="<?= e($product['slug']) ?>"
              data-name="<?= e($product['name']) ?>"
              data-price="<?= $product['price'] ?>"
              data-image="<?= e($img) ?>"
              data-code="<?= e($product['code']) ?>"
              title="Add to Wishlist">
        <i class="bi bi-heart"></i>
      </button>
      <a href="<?= SITE_URL ?>/product.php?slug=<?= e($product['slug']) ?>"
         class="product-action-btn" title="View Details">
        <i class="bi bi-eye"></i>
      </a>
      <a href="<?= whatsAppUrl("Hello! I'm interested in: {$product['name']} (Code: {$product['code']}) — Price: ₹{$product['price']}") ?>"
         target="_blank" class="product-action-btn" title="Enquire on WhatsApp">
        <i class="bi bi-whatsapp"></i>
      </a>
    </div>
  </div>

  <!-- Body -->
  <div class="product-card-body">
    <div class="product-category"><?= e($product['category_name'] ?? '') ?></div>
    <div class="product-name">
      <a href="<?= SITE_URL ?>/product.php?slug=<?= e($product['slug']) ?>" class="text-dark text-decoration-none">
        <?= e($product['name']) ?>
      </a>
    </div>
    <div class="product-code"># <?= e($product['code']) ?></div>
    <div class="product-price-row">
      <span class="product-price"><?= formatPrice($product['price']) ?></span>
      <?php if (!empty($product['compare_price']) && $product['compare_price'] > $product['price']): ?>
        <span class="product-compare-price"><?= formatPrice($product['compare_price']) ?></span>
        <?php if ($discount >= 5): ?>
          <span class="product-off"><?= $discount ?>% off</span>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>

  <!-- Footer -->
  <div class="product-card-footer">
    <button class="btn btn-add-cart"
            data-add-cart
            data-id="<?= $product['id'] ?>"
            data-slug="<?= e($product['slug']) ?>"
            data-name="<?= e($product['name']) ?>"
            data-price="<?= $product['price'] ?>"
            data-image="<?= e($img) ?>"
            data-code="<?= e($product['code']) ?>">
      <i class="bi bi-cart-plus"></i> Add to Cart
    </button>
    <a href="<?= SITE_URL ?>/product.php?slug=<?= e($product['slug']) ?>" class="btn btn-view">
      <i class="bi bi-eye"></i> View
    </a>
  </div>
</div>
