<?php
include 'header.php';

// Handle toggle actions
function redirect_trending() {
    $params = array_filter($_GET, fn($k) => in_array($k, ['search', 'category_id']), ARRAY_FILTER_USE_KEY);
    header("Location: trending.php" . ($params ? '?' . http_build_query($params) : ''));
    exit;
}

$toggleFields = [
    'toggle_trending'   => ['col' => 'is_trending',   'on' => 'Marked as Trending.',    'off' => 'Removed from Trending.'],
    'toggle_bestseller' => ['col' => 'is_best_seller', 'on' => 'Marked as Best Seller.', 'off' => 'Removed Best Seller.'],
    'toggle_new'        => ['col' => 'is_new_arrival', 'on' => 'Marked as New Arrival.', 'off' => 'Removed New Arrival.'],
    'toggle_featured'   => ['col' => 'is_featured',    'on' => 'Marked as Featured.',    'off' => 'Removed Featured.'],
];

foreach ($toggleFields as $param => $cfg) {
    if (isset($_GET[$param], $_GET['id'])) {
        $id = intval($_GET['id']);
        $s  = $pdo->prepare("SELECT {$cfg['col']} FROM products WHERE id = ?");
        $s->execute([$id]);
        $cur = (int)$s->fetchColumn();
        $pdo->prepare("UPDATE products SET {$cfg['col']} = ? WHERE id = ?")->execute([$cur ? 0 : 1, $id]);
        $_SESSION['success_msg'] = $cur ? $cfg['off'] : $cfg['on'];
        redirect_trending();
    }
}

// Filters
$search      = $_GET['search']      ?? '';
$category_id = $_GET['category_id'] ?? '';

$query  = "SELECT p.*, c.name AS cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.is_hidden = 0";
$params = [];
if ($search !== '') {
    $query .= " AND p.title LIKE ?";
    $params[] = "%$search%";
}
if ($category_id !== '') {
    $query .= " AND p.category_id = ?";
    $params[] = intval($category_id);
}
$query .= " ORDER BY p.title ASC";
$stmt  = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

// Build QS for toggle links (preserves filters)
$filter_qs = http_build_query(array_filter(['search' => $search, 'category_id' => $category_id]));

// Count marks
$t_counts = [
    'trending'   => $pdo->query("SELECT COUNT(*) FROM products WHERE is_trending   = 1")->fetchColumn(),
    'bestseller' => $pdo->query("SELECT COUNT(*) FROM products WHERE is_best_seller= 1")->fetchColumn(),
    'new'        => $pdo->query("SELECT COUNT(*) FROM products WHERE is_new_arrival = 1")->fetchColumn(),
    'featured'   => $pdo->query("SELECT COUNT(*) FROM products WHERE is_featured   = 1")->fetchColumn(),
];
?>

<!-- Mark Summary Row -->
<div class="admin-stats-grid" style="grid-template-columns:repeat(4,1fr); margin-bottom:1.5rem;">
    <div class="admin-stat-card warning" style="padding:1rem 1.2rem;">
        <div class="admin-stat-info"><h3>Trending</h3><div class="num" style="font-size:1.6rem;"><?= $t_counts['trending'] ?></div></div>
        <div class="admin-stat-icon" style="background:rgba(230,126,34,0.1); color:#e67e22;"><i class="fas fa-fire"></i></div>
    </div>
    <div class="admin-stat-card" style="padding:1rem 1.2rem;">
        <div class="admin-stat-info"><h3>Best Sellers</h3><div class="num" style="font-size:1.6rem;"><?= $t_counts['bestseller'] ?></div></div>
        <div class="admin-stat-icon" style="background:rgba(241,196,15,0.1); color:var(--admin-warning);"><i class="fas fa-star"></i></div>
    </div>
    <div class="admin-stat-card success" style="padding:1rem 1.2rem;">
        <div class="admin-stat-info"><h3>New Arrivals</h3><div class="num" style="font-size:1.6rem;"><?= $t_counts['new'] ?></div></div>
        <div class="admin-stat-icon"><i class="fas fa-certificate"></i></div>
    </div>
    <div class="admin-stat-card secondary" style="padding:1rem 1.2rem;">
        <div class="admin-stat-info"><h3>Featured</h3><div class="num" style="font-size:1.6rem;"><?= $t_counts['featured'] ?></div></div>
        <div class="admin-stat-icon"><i class="fas fa-gem"></i></div>
    </div>
</div>

<!-- Filter Bar -->
<div class="admin-card">
    <form method="GET" class="admin-control-row" style="margin-bottom:0;">
        <div class="admin-search-wrapper">
            <i class="fas fa-search"></i>
            <input type="text" name="search" placeholder="Search product name..." value="<?= htmlspecialchars($search) ?>">
        </div>
        <div style="display:flex; gap:0.8rem; align-items:center;">
            <div class="admin-input-group" style="margin-bottom:0; min-width:150px;">
                <select name="category_id" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $category_id == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <a href="trending.php" class="admin-btn admin-btn-secondary" style="padding:0.5rem 1rem;"><i class="fas fa-undo"></i> Reset</a>
        </div>
    </form>
</div>

<!-- Products Card Grid -->
<div class="admin-card">
    <div class="admin-card-header">
        <h2><i class="fas fa-fire"></i> Product Labels &amp; Marks</h2>
        <span style="font-size:0.85rem; color:var(--admin-text-muted);">Click a label to toggle it on / off</span>
    </div>

    <?php if (empty($products)): ?>
        <p style="color:var(--admin-text-muted);">No products found.</p>
    <?php else: ?>
    <div class="admin-product-grid">
        <?php foreach ($products as $p): ?>
        <div class="admin-product-card">
            <img src="../<?= htmlspecialchars($p['image_url']) ?>" alt="<?= htmlspecialchars($p['title']) ?>">
            <div class="admin-product-card-body">
                <div class="admin-product-card-title" title="<?= htmlspecialchars($p['title']) ?>"><?= htmlspecialchars($p['title']) ?></div>
                <div style="font-size:0.78rem; color:var(--admin-text-muted); margin-bottom:0.5rem;">
                    <?= htmlspecialchars($p['cat_name'] ?: 'Others') ?> &bull; ₹<?= number_format($p['price'], 2) ?>
                </div>
                <div class="admin-product-card-marks">
                    <a href="trending.php?toggle_trending=1&id=<?= $p['id'] ?><?= $filter_qs ? '&'.$filter_qs : '' ?>"
                       class="admin-mark-btn admin-mark-btn-trending <?= $p['is_trending'] ? 'active' : '' ?>">
                        <i class="fas fa-fire"></i> Trending
                    </a>
                    <a href="trending.php?toggle_bestseller=1&id=<?= $p['id'] ?><?= $filter_qs ? '&'.$filter_qs : '' ?>"
                       class="admin-mark-btn admin-mark-btn-bestseller <?= $p['is_best_seller'] ? 'active' : '' ?>">
                        <i class="fas fa-star"></i> Best Seller
                    </a>
                    <a href="trending.php?toggle_new=1&id=<?= $p['id'] ?><?= $filter_qs ? '&'.$filter_qs : '' ?>"
                       class="admin-mark-btn admin-mark-btn-new <?= $p['is_new_arrival'] ? 'active' : '' ?>">
                        <i class="fas fa-certificate"></i> New Arrival
                    </a>
                    <a href="trending.php?toggle_featured=1&id=<?= $p['id'] ?><?= $filter_qs ? '&'.$filter_qs : '' ?>"
                       class="admin-mark-btn admin-mark-btn-featured <?= ($p['is_featured'] ?? 0) ? 'active' : '' ?>">
                        <i class="fas fa-gem"></i> Featured
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const alertBanner = document.getElementById('admin-flash-alert');
    if (alertBanner) {
        setTimeout(() => {
            alertBanner.style.transition = 'opacity 0.6s ease';
            alertBanner.style.opacity = '0';
            setTimeout(() => alertBanner.remove(), 600);
        }, 4000);
    }
});
</script>
</body>
</html>
