<?php
require_once 'includes/init.php';
$pageTitle = 'My Wishlist';
$pageDesc  = 'Your saved gift products.';
?>
<?php include 'components/header.php'; ?>

<div class="page-hero">
  <div class="container">
    <h1><i class="bi bi-heart-fill"></i> My Wishlist</h1>
    <p>Products you've saved for later</p>
  </div>
</div>

<div class="breadcrumb-section">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house"></i> Home</a></li>
        <li class="breadcrumb-item active">Wishlist</li>
      </ol>
    </nav>
  </div>
</div>

<section class="section wishlist-page">
  <div class="container">
    <div class="d-flex align-items-center justify-content-between mb-4">
      <h5 class="fw-bold mb-0">Saved Products</h5>
      <a href="products.php" class="btn-outline-pink btn-sm"><i class="bi bi-plus-circle"></i> Add More</a>
    </div>
    <div class="row g-3 wishlist-items-container"></div>
  </div>
</section>

<?php include 'components/footer.php'; ?>
