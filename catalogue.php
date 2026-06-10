<?php
require_once 'includes/init.php';
$pageTitle = 'Product Catalogue';
$pageDesc  = 'Browse and download our complete gift product catalogue.';
$shopName  = getSetting('shop_name','Ratna Graphix');
$waNumber  = getSetting('shop_whatsapp','919876543210');

// Filters for catalogue viewer
$catFilter = sanitizeInput($_GET['category'] ?? '');
$q         = sanitizeInput($_GET['q'] ?? '');
$sort      = sanitizeInput($_GET['sort'] ?? 'latest');
$page      = max(1,(int)($_GET['page']??1));

$filters = ['sort' => $sort];
if ($catFilter) $filters['category_slug'] = $catFilter;
if ($q)         $filters['q'] = $q;

$total    = countProducts($filters);
$products = getProducts($filters, 24, ($page-1)*24);
$categories = getCategories();

$pageUrl = 'catalogue.php?category=' . urlencode($catFilter) . '&q=' . urlencode($q) . '&sort=' . urlencode($sort) . '&page=%d';
?>
<?php include 'components/header.php'; ?>

<!-- Catalogue Hero -->
<div style="background:var(--grad-pp);padding:3rem 0;position:relative;overflow:hidden">
  <div style="position:absolute;top:-30%;right:-5%;width:400px;height:400px;border-radius:50%;background:rgba(255,255,255,.07);pointer-events:none"></div>
  <div class="container position-relative">
    <div class="row align-items-center g-4">
      <div class="col-lg-7 text-white">
        <span style="background:rgba(255,255,255,.15);padding:.3rem .9rem;border-radius:50px;font-size:.78rem;font-weight:600;letter-spacing:.06em;text-transform:uppercase">
          <i class="bi bi-book-half"></i> Digital Catalogue
        </span>
        <h1 style="font-size:clamp(1.6rem,4vw,2.8rem);font-weight:900;margin:1rem 0 .75rem;line-height:1.2">
          <?= e($shopName) ?><br><span style="opacity:.8">Product Catalogue</span>
        </h1>
        <p style="opacity:.85;font-size:.98rem;margin-bottom:1.5rem;max-width:480px">
          Browse our complete collection of <?= number_format($total) ?>+ personalized gift products.
          Download or print the full catalogue for easy reference.
        </p>
        <div class="d-flex gap-3 flex-wrap">
          <button onclick="downloadCatalogue()" class="btn"
                  style="background:#fff;color:var(--purple);font-weight:700;border-radius:50px;padding:.65rem 1.75rem;border:none;box-shadow:0 4px 15px rgba(0,0,0,.2)">
            <i class="bi bi-file-earmark-pdf-fill"></i> Download PDF
          </button>
          <button onclick="printCatalogue()" class="btn-wa">
            <i class="bi bi-printer-fill"></i> Print Catalogue
          </button>
        </div>
      </div>
      <div class="col-lg-5 text-center text-white">
        <div style="background:rgba(255,255,255,.12);border-radius:var(--radius-lg);padding:2rem;backdrop-filter:blur(10px)">
          <div style="font-size:3rem;margin-bottom:.5rem">📖</div>
          <h3 style="font-weight:800;margin-bottom:.5rem"><?= number_format($total) ?>+ Products</h3>
          <p style="opacity:.8;font-size:.9rem;margin-bottom:1rem"><?= count($categories) ?> Categories | 2026 Edition</p>
          <div class="d-flex gap-2 justify-content-center flex-wrap" style="font-size:.8rem">
            <span style="background:rgba(255,255,255,.15);padding:.25rem .7rem;border-radius:50px"><i class="bi bi-palette-fill"></i> Customizable</span>
            <span style="background:rgba(255,255,255,.15);padding:.25rem .7rem;border-radius:50px"><i class="bi bi-lightning-charge-fill"></i> Same Day</span>
            <span style="background:rgba(255,255,255,.15);padding:.25rem .7rem;border-radius:50px"><i class="bi bi-boxes"></i> Bulk Orders</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Breadcrumb -->
<div class="breadcrumb-section">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house"></i> Home</a></li>
        <li class="breadcrumb-item active">Catalogue</li>
      </ol>
    </nav>
  </div>
</div>

<section class="section">
  <div class="container">
    <!-- Search & Filter Bar -->
    <div class="row g-3 mb-4">
      <div class="col-md-5">
        <form method="get" action="catalogue.php" class="d-flex gap-2">
          <input type="text" name="q" class="form-control" placeholder="Search products..." value="<?= e($q) ?>">
          <input type="hidden" name="category" value="<?= e($catFilter) ?>">
          <button type="submit" class="btn" style="background:var(--pink);color:#fff;border:none;border-radius:var(--radius-sm);padding:.5rem 1rem">
            <i class="bi bi-search"></i>
          </button>
        </form>
      </div>
      <div class="col-md-5">
        <div class="d-flex gap-2 overflow-x-auto" style="scrollbar-width:none">
          <a href="catalogue.php" class="badge rounded-pill" style="text-decoration:none;font-size:.8rem;padding:.4rem .9rem;white-space:nowrap;background:<?= !$catFilter?'var(--grad-pp)':'var(--light-bg)' ?>;color:<?= !$catFilter?'#fff':'var(--text)' ?>">All</a>
          <?php foreach ($categories as $c): ?>
          <a href="catalogue.php?category=<?= e($c['slug']) ?>" class="badge rounded-pill"
             style="text-decoration:none;font-size:.8rem;padding:.4rem .9rem;white-space:nowrap;background:<?= $catFilter===$c['slug']?'var(--grad-pp)':'var(--light-bg)' ?>;color:<?= $catFilter===$c['slug']?'#fff':'var(--text)' ?>">
            <?= e($c['name']) ?>
          </a>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="col-md-2 text-end">
        <span style="font-size:.87rem;color:var(--muted)"><?= number_format($total) ?> products</span>
      </div>
    </div>

    <!-- Products Grid -->
    <?php if (empty($products)): ?>
    <div class="empty-state">
      <div class="empty-state-icon"><i class="bi bi-book-x"></i></div>
      <h3>No products found</h3>
      <p><?= $q ? "No results for \"" . e($q) . "\"" : 'No products in this category yet.' ?></p>
      <a href="catalogue.php" class="btn-grad mt-3">View All Products</a>
    </div>
    <?php else: ?>
    <div class="row g-3">
      <?php foreach ($products as $product): ?>
      <div class="col-6 col-md-4 col-lg-3">
        <?php include 'components/product-card.php'; ?>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <?php if ($total > 24): ?>
    <div class="mt-4">
      <?= paginate($total, 24, $page, $pageUrl) ?>
    </div>
    <?php endif; ?>
    <?php endif; ?>

    <!-- Download CTA -->
    <div class="mt-5" style="background:linear-gradient(135deg,#FFF0F7,#F3E8FF);border:2px dashed var(--pink);border-radius:var(--radius-lg);padding:2.5rem;text-align:center">
      <div style="font-size:2.5rem;margin-bottom:1rem">📥</div>
      <h3 style="font-weight:800;color:var(--dark);margin-bottom:.5rem">Download Full Product Catalogue</h3>
      <p style="color:var(--muted);font-size:.92rem;margin-bottom:1.5rem;max-width:400px;margin-left:auto;margin-right:auto">
        Get a printable PDF with all our <?= number_format($total) ?> products organized by category with prices and details.
      </p>
      <div class="d-flex gap-3 justify-content-center flex-wrap">
        <button onclick="downloadCatalogue()" class="btn-grad">
          <i class="bi bi-file-earmark-pdf-fill"></i> Download PDF Catalogue
        </button>
        <a href="https://wa.me/<?= e($waNumber) ?>?text=<?= urlencode('Hello! I would like to receive your product catalogue. Please share it.') ?>"
           target="_blank" class="btn-wa">
          <i class="bi bi-whatsapp"></i> Get via WhatsApp
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Download Modal -->
<div class="modal fade" id="downloadModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="background:var(--grad-pp);color:#fff;border-radius:var(--radius) var(--radius) 0 0">
        <h5 class="modal-title"><i class="bi bi-file-earmark-pdf-fill"></i> Download Catalogue</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <p style="color:var(--muted);font-size:.9rem;margin-bottom:1.25rem">Enter your details to download the catalogue (optional):</p>
        <div class="mb-3">
          <label class="form-label">Your Name</label>
          <input type="text" id="dl-name" class="form-control" placeholder="Enter your name">
        </div>
        <div class="mb-3">
          <label class="form-label">Phone Number</label>
          <input type="tel" id="dl-phone" class="form-control" placeholder="Enter your phone number">
        </div>
        <p style="font-size:.78rem;color:var(--muted)">Your details help us serve you better. We respect your privacy.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn-grad" onclick="doPrintCatalogue()"><i class="bi bi-printer-fill"></i> Print / Save PDF</button>
      </div>
    </div>
  </div>
</div>

<script>
function downloadCatalogue() {
  const modal = new bootstrap.Modal(document.getElementById('downloadModal'));
  modal.show();
}
function printCatalogue() {
  window.open('print-catalogue.php', '_blank');
}
function doPrintCatalogue() {
  const name  = document.getElementById('dl-name').value.trim();
  const phone = document.getElementById('dl-phone').value.trim();
  // Log download to server
  fetch('api/catalogue.php', {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify({name, phone, action:'download'})
  }).catch(()=>{});
  bootstrap.Modal.getInstance(document.getElementById('downloadModal')).hide();
  setTimeout(() => window.open('print-catalogue.php', '_blank'), 300);
}
</script>

<?php include 'components/footer.php'; ?>
