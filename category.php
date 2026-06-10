<?php
require_once 'includes/init.php';

$slug = sanitizeInput($_GET['slug'] ?? '');
$id   = (int)($_GET['id'] ?? 0);

$cat = $slug ? getCategoryBySlug($slug) : ($id ? getCategory($id) : null);
if (!$cat) {
    http_response_code(404);
    $pageTitle = 'Category Not Found';
    include 'components/header.php';
    echo '<div class="container py-5 text-center"><h2>Category not found</h2><a href="categories.php" class="btn-grad mt-3">Back to Categories</a></div>';
    include 'components/footer.php';
    exit;
}

$page    = max(1, (int)($_GET['page'] ?? 1));
$sort    = sanitizeInput($_GET['sort'] ?? 'latest');
$q       = sanitizeInput($_GET['q'] ?? '');
$minPrice = (float)($_GET['min'] ?? 0);
$maxPrice = (float)($_GET['max'] ?? 0);

$filters = ['category_id' => $cat['id']];
if ($q)        $filters['q'] = $q;
if ($minPrice) $filters['min_price'] = $minPrice;
if ($maxPrice) $filters['max_price'] = $maxPrice;
$filters['sort'] = $sort;

$total    = countProducts($filters);
$products = getProducts($filters, PRODUCTS_PER_PAGE, ($page - 1) * PRODUCTS_PER_PAGE);
$pageUrl  = "category.php?slug=" . urlencode($cat['slug']) . "&sort=$sort&page=%d";

$pageTitle = e($cat['name']) . ' — Gifts';
$pageDesc  = $cat['description'] ?: 'Shop our collection of ' . $cat['name'] . ' gifts.';
?>
<?php include 'components/header.php'; ?>

<!-- Page Hero -->
<div class="page-hero" style="background:linear-gradient(135deg,<?= e($cat['color']??'#FF4DA6') ?>,#7C3AED)">
  <div class="container">
    <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap">
      <div style="width:60px;height:60px;border-radius:var(--radius);background:rgba(255,255,255,.2);backdrop-filter:blur(8px);display:flex;align-items:center;justify-content:center;font-size:1.5rem">
        <i class="bi <?= e($cat['icon']??'bi-gift') ?>"></i>
      </div>
      <div>
        <h1><?= e($cat['name']) ?></h1>
        <?php if ($cat['description']): ?>
        <p><?= e(mb_strimwidth($cat['description'],0,120,'…')) ?></p>
        <?php endif; ?>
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
        <li class="breadcrumb-item"><a href="categories.php">Categories</a></li>
        <li class="breadcrumb-item active"><?= e($cat['name']) ?></li>
      </ol>
    </nav>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="row g-4">
      <!-- Sidebar Filter -->
      <div class="col-lg-3 d-none d-lg-block">
        <div class="filter-sidebar">
          <h6 class="filter-title"><i class="bi bi-funnel"></i> Filter Products</h6>

          <form method="get" action="category.php" id="filter-form">
            <input type="hidden" name="slug" value="<?= e($cat['slug']) ?>">
            <input type="hidden" name="sort" value="<?= e($sort) ?>">

            <div class="filter-group">
              <div class="filter-title" style="font-size:.8rem">Search in <?= e($cat['name']) ?></div>
              <div class="input-group input-group-sm">
                <input type="text" name="q" class="form-control" placeholder="Search..." value="<?= e($q) ?>">
                <button class="btn" style="background:var(--pink);color:#fff;border:none" type="submit"><i class="bi bi-search"></i></button>
              </div>
            </div>

            <div class="filter-group">
              <div class="filter-title" style="font-size:.8rem"><i class="bi bi-tag"></i> Price Range</div>
              <div class="price-inputs">
                <input type="number" name="min" placeholder="Min ₹" value="<?= $minPrice ?: '' ?>" min="0">
                <span style="color:var(--muted)">—</span>
                <input type="number" name="max" placeholder="Max ₹" value="<?= $maxPrice ?: '' ?>" min="0">
              </div>
              <button type="submit" class="btn-grad mt-2 w-100" style="padding:.4rem;font-size:.83rem;border-radius:var(--radius-sm);justify-content:center">Apply</button>
            </div>

            <?php if ($q || $minPrice || $maxPrice): ?>
            <a href="category.php?slug=<?= e($cat['slug']) ?>" class="btn btn-outline-secondary btn-sm w-100 mt-1" style="border-radius:50px;font-size:.8rem">
              <i class="bi bi-x-circle"></i> Clear Filters
            </a>
            <?php endif; ?>
          </form>
        </div>
      </div>

      <!-- Products -->
      <div class="col-lg-9">
        <!-- Sort bar -->
        <div class="sort-bar">
          <span class="results-count"><strong><?= number_format($total) ?></strong> products in <?= e($cat['name']) ?></span>
          <div class="ms-auto d-flex align-items-center gap-2">
            <label style="font-size:.85rem;color:var(--muted)">Sort:</label>
            <select onchange="window.location.href=this.value" style="border:1.5px solid var(--border);border-radius:var(--radius-sm);padding:.35rem .75rem;font-size:.87rem;outline:none;background:var(--light-bg)">
              <?php
              $sorts = ['latest' => 'Latest First','oldest' => 'Oldest First','price_asc' => 'Price: Low → High','price_desc' => 'Price: High → Low','popular' => 'Most Popular'];
              foreach ($sorts as $k => $label):
                $url = "category.php?slug={$cat['slug']}&sort=$k&page=1" . ($q ? "&q=".urlencode($q) : '');
              ?>
              <option value="<?= e($url) ?>" <?= $sort===$k?'selected':'' ?>><?= e($label) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <?php if (empty($products)): ?>
        <div class="empty-state">
          <div class="empty-state-icon"><i class="bi bi-bag-x"></i></div>
          <h3>No products found</h3>
          <p>Try adjusting your search or filters.</p>
          <a href="category.php?slug=<?= e($cat['slug']) ?>" class="btn-grad mt-3">Clear Filters</a>
        </div>
        <?php else: ?>
        <div class="row g-3">
          <?php foreach ($products as $product): ?>
          <div class="col-6 col-md-4">
            <?php include 'components/product-card.php'; ?>
          </div>
          <?php endforeach; ?>
        </div>
        <!-- Pagination -->
        <?php if ($total > PRODUCTS_PER_PAGE): ?>
        <div class="mt-4">
          <?= paginate($total, PRODUCTS_PER_PAGE, $page, $pageUrl) ?>
        </div>
        <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php include 'components/footer.php'; ?>
