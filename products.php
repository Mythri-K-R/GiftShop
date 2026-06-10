<?php
require_once 'includes/init.php';
$pageTitle = 'All Products';
$pageDesc  = 'Browse our complete collection of personalized gifts, photo products, and more.';

// Filters
$q         = sanitizeInput($_GET['q'] ?? '');
$catSlug   = sanitizeInput($_GET['category'] ?? '');
$catId     = (int)($_GET['cat'] ?? 0);
$sort      = sanitizeInput($_GET['sort'] ?? 'latest');
$page      = max(1, (int)($_GET['page'] ?? 1));
$minPrice  = (float)($_GET['min'] ?? 0);
$maxPrice  = (float)($_GET['max'] ?? 0);
$filter    = sanitizeInput($_GET['filter'] ?? '');

$filters = ['sort' => $sort];
if ($q)        $filters['q'] = $q;
if ($catSlug)  $filters['category_slug'] = $catSlug;
if ($catId)    $filters['category_id'] = $catId;
if ($minPrice) $filters['min_price'] = $minPrice;
if ($maxPrice) $filters['max_price'] = $maxPrice;
// Quick filter shortcuts
if ($filter === 'trending')   $filters['trending'] = 1;
if ($filter === 'bestseller') $filters['best_seller'] = 1;
if ($filter === 'new')        $filters['new_arrival'] = 1;
if ($filter === 'featured')   $filters['featured'] = 1;
if ($filter === 'corporate')  $filters['corporate'] = 1;
if ($filter === 'festival')   $filters['festival'] = 1;
if (isset($_GET['trending']))   $filters['trending'] = 1;
if (isset($_GET['bestseller'])) $filters['best_seller'] = 1;
if (isset($_GET['new']))        $filters['new_arrival'] = 1;
if (isset($_GET['corporate']))  $filters['corporate'] = 1;
if (isset($_GET['festival']))   $filters['festival'] = 1;
if (isset($_GET['custom']))     $filters['customizable'] = 1;
if (isset($_GET['instock']))    $filters['in_stock'] = 1;

$total    = countProducts($filters);
$products = getProducts($filters, PRODUCTS_PER_PAGE, ($page - 1) * PRODUCTS_PER_PAGE);
$categories = getCategories();

// Build page url for pagination
$queryStr = http_build_query(array_filter([
    'q'        => $q,
    'category' => $catSlug,
    'sort'     => $sort,
    'filter'   => $filter,
    'min'      => $minPrice ?: '',
    'max'      => $maxPrice ?: '',
]));
$pageUrl = 'products.php?' . $queryStr . '&page=%d';

$filterLabels = [
    'trending'   => '🔥 Trending',
    'bestseller' => '⭐ Best Sellers',
    'new'        => '✨ New Arrivals',
    'featured'   => '💎 Featured',
    'corporate'  => '💼 Corporate Gifts',
    'festival'   => '🎉 Festival Gifts',
];
$pageTitle = (!empty($filterLabels[$filter]) ? $filterLabels[$filter] . ' — ' : '')
           . ($q ? '"'.$q.'" — Search — ' : '')
           . 'Products';
?>
<?php include 'components/header.php'; ?>

<!-- Mobile Filter Offcanvas -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileFilterOffcanvas" style="width:min(320px,90vw)">
  <div class="offcanvas-header" style="background:var(--grad-pp);color:#fff;padding:.85rem 1.25rem">
    <h6 class="offcanvas-title mb-0 fw-700"><i class="bi bi-funnel-fill"></i> Filters</h6>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body p-0" style="overflow-y:auto">
    <form method="get" action="products.php" style="padding:1rem">

      <?php if (!empty(array_filter(['q'=>$q,'category'=>$catSlug,'filter'=>$filter,'min'=>$minPrice,'max'=>$maxPrice]))): ?>
      <a href="products.php" class="d-block mb-3 text-center btn btn-sm btn-outline-danger rounded-pill"><i class="bi bi-x-circle"></i> Clear All Filters</a>
      <?php endif; ?>

      <!-- Search -->
      <div class="mb-3">
        <div class="fw-600 mb-1" style="font-size:.8rem;color:var(--dark)"><i class="bi bi-search"></i> Search</div>
        <div class="input-group input-group-sm">
          <input type="text" name="q" class="form-control" placeholder="Name, code..." value="<?= e($q) ?>">
          <button class="btn" style="background:var(--pink);color:#fff;border:none"><i class="bi bi-search"></i></button>
        </div>
      </div>

      <!-- Category -->
      <div class="mb-3">
        <div class="fw-600 mb-2" style="font-size:.8rem;color:var(--dark)"><i class="bi bi-grid"></i> Category</div>
        <div style="display:flex;flex-direction:column;gap:.35rem">
          <label class="filter-checkbox">
            <input type="radio" name="category" value="" <?= !$catSlug?'checked':'' ?> onchange="this.form.submit()"> All Categories
          </label>
          <?php foreach ($categories as $c): ?>
          <label class="filter-checkbox">
            <input type="radio" name="category" value="<?= e($c['slug']) ?>" <?= $catSlug===$c['slug']?'checked':'' ?> onchange="this.form.submit()">
            <?= e($c['name']) ?>
          </label>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Price Range -->
      <div class="mb-3">
        <div class="fw-600 mb-2" style="font-size:.8rem;color:var(--dark)"><i class="bi bi-tag"></i> Price Range</div>
        <div class="d-flex align-items-center gap-2 mb-2">
          <input type="number" name="min" class="form-control form-control-sm" placeholder="Min ₹" value="<?= $minPrice ?: '' ?>" min="0">
          <span style="color:var(--muted)">—</span>
          <input type="number" name="max" class="form-control form-control-sm" placeholder="Max ₹" value="<?= $maxPrice ?: '' ?>" min="0">
        </div>
        <div style="display:flex;flex-wrap:wrap;gap:.4rem">
          <?php foreach ([['0','500','< ₹500'],['500','1000','₹500–1k'],['1000','2000','₹1k–2k'],['2000','','₹2k+']] as $pr): ?>
          <a href="products.php?min=<?= $pr[0] ?>&max=<?= $pr[1] ?><?= $catSlug?"&category=$catSlug":'' ?>"
             class="badge rounded-pill"
             style="text-decoration:none;font-size:.72rem;padding:.3rem .65rem;background:<?= ($minPrice==(float)$pr[0]&&$maxPrice==(float)$pr[1])? 'var(--grad-pp)':'var(--light-bg)' ?>;color:<?= ($minPrice==(float)$pr[0]&&$maxPrice==(float)$pr[1])? '#fff':'var(--text)' ?>">
            <?= $pr[2] ?>
          </a>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Product Type -->
      <div class="mb-3">
        <div class="fw-600 mb-2" style="font-size:.8rem;color:var(--dark)"><i class="bi bi-sliders"></i> Product Type</div>
        <div style="display:flex;flex-direction:column;gap:.35rem">
          <?php foreach ($typeFilters as $k => $tf): ?>
          <label class="filter-checkbox">
            <input type="checkbox" name="<?= $k ?>" value="1" <?= isset($_GET[$k]) || $filter===$k ? 'checked':'' ?> onchange="this.form.submit()">
            <i class="bi <?= $tf[0] ?>" style="color:var(--pink)"></i> <?= $tf[1] ?>
          </label>
          <?php endforeach; ?>
        </div>
      </div>

      <input type="hidden" name="sort" value="<?= e($sort) ?>">
      <button type="submit" class="btn-grad w-100 mt-1"><i class="bi bi-funnel-fill"></i> Apply Filters</button>
    </form>
  </div>
</div>

<!-- Page Hero -->
<div class="page-hero">
  <div class="container">
    <h1>
      <?= !empty($filterLabels[$filter]) ? e($filterLabels[$filter]) : '<i class="bi bi-bag-heart"></i> All Products' ?>
    </h1>
    <p>
      <?php if ($q): ?>Search results for "<strong><?= e($q) ?></strong>"
      <?elseif (!empty($filterLabels[$filter])): ?>Showing our collection of <?= e(strtolower(strip_tags($filterLabels[$filter]))) ?>
      <?else: ?>Browse <?= number_format($total) ?>+ personalized gift products<?php endif; ?>
    </p>
  </div>
</div>

<!-- Breadcrumb -->
<div class="breadcrumb-section">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house"></i> Home</a></li>
        <li class="breadcrumb-item active">Products</li>
        <?php if ($filter && isset($filterLabels[$filter])): ?>
        <li class="breadcrumb-item active"><?= strip_tags($filterLabels[$filter]) ?></li>
        <?php endif; ?>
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
          <div class="d-flex align-items-center justify-content-between mb-3">
            <h6 class="filter-title mb-0"><i class="bi bi-funnel"></i> Filters</h6>
            <?php if (!empty(array_filter($filters))): ?>
            <a href="products.php" class="text-danger" style="font-size:.78rem"><i class="bi bi-x-circle"></i> Clear</a>
            <?php endif; ?>
          </div>

          <form id="filter-form" method="get" action="products.php">
            <!-- Search -->
            <div class="filter-group">
              <div class="filter-title" style="font-size:.8rem">Search Products</div>
              <div class="input-group input-group-sm">
                <input type="text" name="q" class="form-control" placeholder="Product name, code..." value="<?= e($q) ?>">
                <button class="btn" style="background:var(--pink);color:#fff;border:none"><i class="bi bi-search"></i></button>
              </div>
            </div>

            <!-- Category -->
            <div class="filter-group">
              <div class="filter-title" style="font-size:.8rem"><i class="bi bi-grid"></i> Category</div>
              <?php foreach ($categories as $c): ?>
              <label class="filter-checkbox">
                <input type="radio" name="category" value="<?= e($c['slug']) ?>" <?= $catSlug===$c['slug']?'checked':'' ?> onchange="this.form.submit()">
                <?= e($c['name']) ?>
              </label>
              <?php endforeach; ?>
              <?php if ($catSlug): ?>
              <label class="filter-checkbox">
                <input type="radio" name="category" value="" <?= !$catSlug?'checked':'' ?> onchange="this.form.submit()"> All Categories
              </label>
              <?php endif; ?>
            </div>

            <!-- Price -->
            <div class="filter-group">
              <div class="filter-title" style="font-size:.8rem"><i class="bi bi-tag"></i> Price Range</div>
              <div class="price-inputs mb-2">
                <input type="number" name="min" placeholder="Min ₹" value="<?= $minPrice ?: '' ?>" min="0">
                <span style="color:var(--muted)">—</span>
                <input type="number" name="max" placeholder="Max ₹" value="<?= $maxPrice ?: '' ?>" min="0">
              </div>
              <!-- Quick price buttons -->
              <?php $priceRanges = [['0','500','Under ₹500'],['500','1000','₹500–₹1000'],['1000','2000','₹1000–₹2000'],['2000','','₹2000+']]; ?>
              <?php foreach ($priceRanges as $pr): ?>
              <a href="products.php?min=<?= $pr[0] ?>&max=<?= $pr[1] ?><?= $catSlug?"&category=$catSlug":'' ?>"
                 class="d-block" style="font-size:.8rem;color:var(--muted);padding:.2rem 0;text-decoration:none">
                <i class="bi bi-chevron-right" style="font-size:.65rem"></i> <?= $pr[2] ?>
              </a>
              <?php endforeach; ?>
            </div>

            <!-- Type Filters -->
            <div class="filter-group">
              <div class="filter-title" style="font-size:.8rem"><i class="bi bi-sliders"></i> Product Type</div>
              <?php
              $typeFilters = [
                'trending'   => ['bi bi-fire', 'Trending'],
                'bestseller' => ['bi bi-star-fill', 'Best Sellers'],
                'new'        => ['bi bi-stars', 'New Arrivals'],
                'corporate'  => ['bi bi-briefcase', 'Corporate Gifts'],
                'festival'   => ['bi bi-balloon', 'Festival Gifts'],
                'custom'     => ['bi bi-palette', 'Customizable'],
                'instock'    => ['bi bi-check-circle', 'In Stock'],
              ];
              foreach ($typeFilters as $k => $tf): ?>
              <label class="filter-checkbox">
                <input type="checkbox" name="<?= $k ?>" value="1"
                       <?= isset($_GET[$k]) || $filter===$k ? 'checked':'' ?>
                       onchange="this.form.submit()">
                <i class="bi <?= $tf[0] ?>" style="color:var(--pink)"></i> <?= $tf[1] ?>
              </label>
              <?php endforeach; ?>
            </div>

            <input type="hidden" name="sort" value="<?= e($sort) ?>">
          </form>
        </div>
      </div>

      <!-- Product Area -->
      <div class="col-lg-9">
        <!-- Sort & Filter bar -->
        <div class="sort-bar">
          <!-- Mobile: Filter button + quick chips -->
          <div class="d-flex align-items-center gap-2 flex-1 min-w-0">
            <button class="d-lg-none btn btn-sm d-flex align-items-center gap-1 flex-shrink-0"
                    style="background:var(--grad-pp);color:#fff;border:none;border-radius:50px;padding:.35rem .9rem;font-size:.78rem;font-weight:700"
                    data-bs-toggle="offcanvas" data-bs-target="#mobileFilterOffcanvas">
              <i class="bi bi-funnel-fill"></i> Filter
              <?php $activeCount = (int)($catSlug?1:0)+(int)($filter?1:0)+(int)($minPrice?1:0)+(int)($q?1:0); ?>
              <?php if ($activeCount): ?><span style="background:rgba(255,255,255,.3);border-radius:50px;padding:0 .35rem"><?= $activeCount ?></span><?php endif; ?>
            </button>
            <!-- Quick filter chips -->
            <div class="d-flex gap-2 overflow-x-auto flex-1" style="scrollbar-width:none;-webkit-overflow-scrolling:touch">
              <?php foreach ($filterLabels as $fk => $fl): ?>
              <a href="products.php?filter=<?= $fk ?>"
                 style="text-decoration:none;font-size:.75rem;font-weight:600;padding:.3rem .7rem;white-space:nowrap;border-radius:50px;flex-shrink:0;background:<?= $filter===$fk?'var(--grad-pp)':'var(--light-bg)' ?>;color:<?= $filter===$fk?'#fff':'var(--text)' ?>">
                <?= $fl ?>
              </a>
              <?php endforeach; ?>
            </div>
          </div>
          <!-- Sort dropdown -->
          <div class="d-flex align-items-center gap-2 flex-shrink-0 ms-2">
            <span class="results-count d-none d-md-block"><strong><?= number_format($total) ?></strong></span>
            <select onchange="window.location.href=this.value" class="form-select form-select-sm" style="width:auto">
              <?php
              $sorts = ['latest' => 'Latest','oldest' => 'Oldest','price_asc' => 'Price ↑','price_desc' => 'Price ↓','popular' => 'Popular'];
              foreach ($sorts as $k => $label):
                $base = http_build_query(array_filter(['q'=>$q,'category'=>$catSlug,'filter'=>$filter,'min'=>$minPrice?:'',' max'=>$maxPrice?:'']));
              ?>
              <option value="products.php?<?= $base ?>&sort=<?= $k ?>&page=1" <?= $sort===$k?'selected':'' ?>><?= $label ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <!-- AJAX Results Wrapper -->
        <div id="products-grid">
          <?php if (empty($products)): ?>
          <div class="empty-state">
            <div class="empty-state-icon"><i class="bi bi-bag-x"></i></div>
            <h3>No products found</h3>
            <p><?= $q ? "No results for \"" . e($q) . "\"" : 'Try adjusting your filters.' ?></p>
            <a href="products.php" class="btn-grad mt-3"><i class="bi bi-x-circle"></i> Clear All Filters</a>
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
          <p class="text-center" style="font-size:.82rem;color:var(--muted)">
            Showing <?= (($page-1)*PRODUCTS_PER_PAGE)+1 ?>–<?= min($page*PRODUCTS_PER_PAGE,$total) ?> of <?= number_format($total) ?> products
          </p>
          <?php endif; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'components/footer.php'; ?>
