<?php
$shopName    = getSetting('shop_name', 'Ratna Graphix');
$shopPhone   = getSetting('shop_phone', '+91 98765 43210');
$shopEmail   = getSetting('shop_email', 'ratnagraphix@gmail.com');
$shopAddress = getSetting('shop_address', 'Bangalore, Karnataka');
$waNumber    = getSetting('shop_whatsapp', '919876543210');
$instagram   = getSetting('instagram_url', '#');
$facebook    = getSetting('facebook_url', '#');
$youtube     = getSetting('youtube_url', '#');
$categories  = getCategories();
?>

<!-- Floating WhatsApp -->
<div class="float-whatsapp">
  <a href="https://wa.me/<?= e($waNumber) ?>?text=<?= urlencode('Hello! I found your website and I am interested in your gift products. Can you help me?') ?>"
     target="_blank" rel="noopener" title="Chat on WhatsApp">
    <i class="bi bi-whatsapp"></i>
  </a>
</div>

<!-- Scroll to top -->
<button class="scroll-top-btn" title="Scroll to top"><i class="bi bi-arrow-up"></i></button>

<!-- Toast container -->
<div class="toast-wrap" id="toast-wrap"></div>

<!-- Mobile Bottom Nav -->
<nav class="mobile-nav">
  <div class="mobile-nav-items">
    <a href="index.php" class="mobile-nav-item <?= basename($_SERVER['PHP_SELF'])=='index.php'?'active':'' ?>">
      <i class="bi bi-house<?= basename($_SERVER['PHP_SELF'])=='index.php'?'-fill':'' ?>"></i>
      <span>Home</span>
    </a>
    <a href="categories.php" class="mobile-nav-item <?= basename($_SERVER['PHP_SELF'])=='categories.php'?'active':'' ?>">
      <i class="bi bi-grid<?= basename($_SERVER['PHP_SELF'])=='categories.php'?'-fill':'' ?>"></i>
      <span>Categories</span>
    </a>
    <a href="products.php" class="mobile-nav-item <?= basename($_SERVER['PHP_SELF'])=='products.php'?'active':'' ?>">
      <i class="bi bi-bag<?= basename($_SERVER['PHP_SELF'])=='products.php'?'-fill':'' ?>"></i>
      <span>Products</span>
    </a>
    <a href="catalogue.php" class="mobile-nav-item <?= basename($_SERVER['PHP_SELF'])=='catalogue.php'?'active':'' ?>">
      <i class="bi bi-book<?= basename($_SERVER['PHP_SELF'])=='catalogue.php'?'-half':'' ?>"></i>
      <span>Catalogue</span>
    </a>
    <a href="cart.php" class="mobile-nav-item <?= basename($_SERVER['PHP_SELF'])=='cart.php'?'active':'' ?>" style="position:relative">
      <i class="bi bi-cart<?= basename($_SERVER['PHP_SELF'])=='cart.php'?'-fill':'3' ?>"></i>
      <span class="badge-count cart-badge" style="display:none;position:absolute;top:0;right:8px"></span>
      <span>Cart</span>
    </a>
  </div>
</nav>

<!-- Footer -->
<footer class="site-footer">
  <div class="container">
    <div class="row g-4">
      <!-- Brand -->
      <div class="col-lg-4 col-md-6">
        <div class="footer-logo">
          <img src="assets/img/logo.svg" alt="<?= e($shopName) ?>" height="40" onerror="this.style.display='none'">
          <span class="footer-logo-text"><?= e($shopName) ?></span>
        </div>
        <p class="footer-tagline"><?= e(getSetting('shop_tagline','Your Premium Gift Destination')) ?></p>
        <div class="footer-social mb-3">
          <a href="<?= e($instagram) ?>" target="_blank" rel="noopener" title="Instagram"><i class="bi bi-instagram"></i></a>
          <a href="<?= e($facebook) ?>" target="_blank" rel="noopener" title="Facebook"><i class="bi bi-facebook"></i></a>
          <a href="<?= e($youtube) ?>" target="_blank" rel="noopener" title="YouTube"><i class="bi bi-youtube"></i></a>
          <a href="https://wa.me/<?= e($waNumber) ?>" target="_blank" rel="noopener" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
        </div>
        <!-- QR Code for Catalogue -->
        <div>
          <p style="font-size:.78rem;color:rgba(255,255,255,.4);margin-bottom:.4rem">Scan to view our catalogue:</p>
          <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=<?= urlencode(SITE_URL.'/catalogue.php') ?>"
               alt="Catalogue QR" width="80" style="border-radius:6px;background:#fff;padding:3px">
        </div>
      </div>

      <!-- Categories -->
      <div class="col-lg-2 col-md-6">
        <h6 class="footer-heading">Categories</h6>
        <ul class="footer-links">
          <?php foreach (array_slice($categories, 0, 8) as $cat): ?>
          <li><a href="category.php?slug=<?= e($cat['slug']) ?>"><i class="bi bi-chevron-right" style="font-size:.7rem"></i> <?= e($cat['name']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Quick Links -->
      <div class="col-lg-2 col-md-6">
        <h6 class="footer-heading">Quick Links</h6>
        <ul class="footer-links">
          <li><a href="index.php"><i class="bi bi-chevron-right" style="font-size:.7rem"></i> Home</a></li>
          <li><a href="products.php"><i class="bi bi-chevron-right" style="font-size:.7rem"></i> All Products</a></li>
          <li><a href="catalogue.php"><i class="bi bi-chevron-right" style="font-size:.7rem"></i> Download Catalogue</a></li>
          <li><a href="products.php?filter=trending"><i class="bi bi-chevron-right" style="font-size:.7rem"></i> Trending</a></li>
          <li><a href="products.php?filter=bestseller"><i class="bi bi-chevron-right" style="font-size:.7rem"></i> Best Sellers</a></li>
          <li><a href="products.php?filter=corporate"><i class="bi bi-chevron-right" style="font-size:.7rem"></i> Corporate Gifts</a></li>
          <li><a href="about.php"><i class="bi bi-chevron-right" style="font-size:.7rem"></i> About Us</a></li>
          <li><a href="contact.php"><i class="bi bi-chevron-right" style="font-size:.7rem"></i> Contact Us</a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div class="col-lg-4 col-md-6">
        <h6 class="footer-heading">Contact Us</h6>
        <div class="footer-contact">
          <p><i class="bi bi-geo-alt-fill"></i><span><?= e($shopAddress) ?></span></p>
          <p><i class="bi bi-telephone-fill"></i><a href="tel:<?= e($shopPhone) ?>" style="color:rgba(255,255,255,.6)"><?= e($shopPhone) ?></a></p>
          <p><i class="bi bi-envelope-fill"></i><a href="mailto:<?= e($shopEmail) ?>" style="color:rgba(255,255,255,.6)"><?= e($shopEmail) ?></a></p>
          <p><i class="bi bi-whatsapp"></i><a href="https://wa.me/<?= e($waNumber) ?>" target="_blank" style="color:rgba(255,255,255,.6)">WhatsApp Us</a></p>
        </div>
        <!-- Highlights -->
        <div class="d-flex flex-wrap gap-2 mt-2">
          <span style="background:rgba(255,255,255,.07);color:rgba(255,255,255,.6);padding:.3rem .7rem;border-radius:50px;font-size:.75rem"><i class="bi bi-lightning-charge text-warning"></i> Same Day Prep</span>
          <span style="background:rgba(255,255,255,.07);color:rgba(255,255,255,.6);padding:.3rem .7rem;border-radius:50px;font-size:.75rem"><i class="bi bi-star text-warning"></i> Premium Quality</span>
          <span style="background:rgba(255,255,255,.07);color:rgba(255,255,255,.6);padding:.3rem .7rem;border-radius:50px;font-size:.75rem"><i class="bi bi-shop text-info"></i> Store Pickup</span>
          <span style="background:rgba(255,255,255,.07);color:rgba(255,255,255,.6);padding:.3rem .7rem;border-radius:50px;font-size:.75rem"><i class="bi bi-boxes text-success"></i> Bulk Orders</span>
        </div>
      </div>
    </div>

    <!-- Footer bottom -->
    <div class="footer-bottom">
      <p class="mb-0">© <?= date('Y') ?> <strong style="color:rgba(255,255,255,.7)"><?= e($shopName) ?></strong>. All rights reserved. | Crafted with ❤️ for premium gifting</p>
      <p class="mb-0" style="font-size:.78rem;color:rgba(255,255,255,.35);margin-top:.3rem">Created by <a href="https://mitrasoftwares.in/" target="_blank" rel="noopener" style="color:rgba(255,255,255,.5);text-decoration:none;transition:color .2s" onmouseover="this.style.color='#FF4DA6'" onmouseout="this.style.color='rgba(255,255,255,.5)'">Mitra Softwares</a></p>
    </div>
  </div>
</footer>

<!-- Bootstrap JS -->
<script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js?v=2"></script>
<!-- Main JS -->
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
<?= isset($extraJs) ? $extraJs : '' ?>
</body>
</html>

