<?php
require_once 'includes/init.php';
$pageTitle = 'My Cart';
$pageDesc  = 'Review your cart and send enquiry via WhatsApp.';
$waNumber  = getSetting('shop_whatsapp','919876543210');
?>
<?php include 'components/header.php'; ?>

<!-- Page Hero -->
<div class="page-hero">
  <div class="container">
    <h1><i class="bi bi-cart3"></i> My Cart</h1>
    <p>Review your items and place your order via WhatsApp</p>
  </div>
</div>

<!-- Breadcrumb -->
<div class="breadcrumb-section">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house"></i> Home</a></li>
        <li class="breadcrumb-item active">Cart</li>
      </ol>
    </nav>
  </div>
</div>

<section class="section cart-page">
  <div class="container">
    <div class="row g-4">
      <!-- Cart Items -->
      <div class="col-lg-8">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <h5 class="fw-bold mb-0">Cart Items</h5>
          <button onclick="Cart.clear(); renderCartPage();" class="btn btn-sm btn-outline-danger rounded-pill">
            <i class="bi bi-trash"></i> Clear Cart
          </button>
        </div>
        <div class="cart-items-container"></div>
      </div>

      <!-- Summary & WhatsApp Order -->
      <div class="col-lg-4">
        <div class="cart-summary">
          <h5 class="fw-bold mb-3">Order Summary</h5>
          <div class="cart-summary-values"></div>

          <!-- WhatsApp Order Form -->
          <div class="mt-4">
            <h6 class="fw-bold mb-3" style="color:var(--dark)">Your Details</h6>
            <div class="mb-3">
              <label class="form-label">Name <span class="text-danger">*</span></label>
              <input type="text" id="wa-name" class="form-control" placeholder="Your full name" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Phone <span class="text-danger">*</span></label>
              <input type="tel" id="wa-phone" class="form-control" placeholder="Your phone number" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Remarks / Customization</label>
              <textarea id="wa-remarks" class="form-control" rows="2" placeholder="Any special instructions, customization details..."></textarea>
            </div>
            <div class="alert" style="background:#F0FDF4;border:1px solid #BBF7D0;border-radius:var(--radius-sm);font-size:.8rem;color:#166534;padding:.6rem .9rem">
              <i class="bi bi-info-circle-fill me-1"></i> We don't offer delivery. Products must be <strong>collected from our store</strong>.
            </div>
            <button onclick="sendCartWhatsApp()" class="btn-wa w-100" style="border-radius:var(--radius-sm);padding:.75rem;font-size:.95rem;justify-content:center">
              <i class="bi bi-whatsapp"></i> Book via WhatsApp
            </button>
            <p class="text-center mt-2" style="font-size:.75rem;color:var(--muted)">You'll be redirected to WhatsApp to confirm your booking</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Continue Shopping -->
    <div class="text-center mt-4">
      <a href="products.php" class="btn-outline-pink"><i class="bi bi-arrow-left"></i> Continue Shopping</a>
    </div>
  </div>
</section>

<?php include 'components/footer.php'; ?>
