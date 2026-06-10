<?php
include 'header.php';

// ── Quick-toggle actions ──────────────────────────────────────────────────────
function redirect_products() {
    $keep   = ['search', 'category_id', 'stock_status', 'trending', 'show_hidden'];
    $params = array_filter($_GET, fn($k) => in_array($k, $keep), ARRAY_FILTER_USE_KEY);
    header("Location: products.php" . ($params ? '?' . http_build_query($params) : ''));
    exit;
}

// Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $img_stmt = $pdo->prepare("SELECT image_url FROM products WHERE id = ?");
    $img_stmt->execute([$id]);
    $image_url = $img_stmt->fetchColumn();
    if ($image_url && strpos($image_url, 'assets/img/uploads/') === 0) {
        $file = __DIR__ . '/../' . $image_url;
        if (file_exists($file)) @unlink($file);
    }
    try {
        $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
        $_SESSION['success_msg'] = "Product deleted successfully.";
    } catch (PDOException $e) {
        $_SESSION['error_msg'] = "Delete failed: " . $e->getMessage();
    }
    redirect_products();
}

// Toggle hidden
if (isset($_GET['toggle_hidden'], $_GET['id'])) {
    $id  = intval($_GET['id']);
    $cur = (int)$pdo->prepare("SELECT is_hidden FROM products WHERE id = ?")->execute([$id]) && ($s = $pdo->prepare("SELECT is_hidden FROM products WHERE id = ?")) && $s->execute([$id]) ? $s->fetchColumn() : 0;
    $s   = $pdo->prepare("SELECT is_hidden FROM products WHERE id = ?");
    $s->execute([$id]);
    $cur = (int)$s->fetchColumn();
    $pdo->prepare("UPDATE products SET is_hidden = ? WHERE id = ?")->execute([$cur ? 0 : 1, $id]);
    $_SESSION['success_msg'] = $cur ? "Product is now visible." : "Product is now hidden.";
    redirect_products();
}

// Toggle trending
if (isset($_GET['toggle_trending'], $_GET['id'])) {
    $id = intval($_GET['id']);
    $s  = $pdo->prepare("SELECT is_trending FROM products WHERE id = ?");
    $s->execute([$id]);
    $cur = (int)$s->fetchColumn();
    $pdo->prepare("UPDATE products SET is_trending = ? WHERE id = ?")->execute([$cur ? 0 : 1, $id]);
    $_SESSION['success_msg'] = $cur ? "Removed from trending." : "Marked as trending.";
    redirect_products();
}

// Toggle stock
if (isset($_GET['toggle_stock'], $_GET['id'])) {
    $id = intval($_GET['id']);
    $s  = $pdo->prepare("SELECT stock_status FROM products WHERE id = ?");
    $s->execute([$id]);
    $cur    = $s->fetchColumn();
    $newSt  = ($cur === 'In Stock') ? 'Out of Stock' : 'In Stock';
    $pdo->prepare("UPDATE products SET stock_status = ? WHERE id = ?")->execute([$newSt, $id]);
    $_SESSION['success_msg'] = "Stock status set to $newSt.";
    redirect_products();
}

// Toggle best seller
if (isset($_GET['toggle_bestseller'], $_GET['id'])) {
    $id = intval($_GET['id']);
    $s  = $pdo->prepare("SELECT is_best_seller FROM products WHERE id = ?");
    $s->execute([$id]);
    $cur = (int)$s->fetchColumn();
    $pdo->prepare("UPDATE products SET is_best_seller = ? WHERE id = ?")->execute([$cur ? 0 : 1, $id]);
    $_SESSION['success_msg'] = $cur ? "Removed best seller mark." : "Marked as best seller.";
    redirect_products();
}

// ── Filters ───────────────────────────────────────────────────────────────────
$search      = $_GET['search']      ?? '';
$category_id = $_GET['category_id'] ?? '';
$stock_status= $_GET['stock_status']?? '';
$trending    = $_GET['trending']    ?? '';
$show_hidden = isset($_GET['show_hidden']) ? 1 : 0;

$query  = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE 1=1";
$params = [];

if (!$show_hidden) {
    $query .= " AND p.is_hidden = 0";
}
if ($search !== '') {
    $query .= " AND (p.title LIKE ? OR p.description LIKE ? OR p.tags LIKE ?)";
    $params[] = "%$search%"; $params[] = "%$search%"; $params[] = "%$search%";
}
if ($category_id !== '') {
    $query .= " AND p.category_id = ?";
    $params[] = intval($category_id);
}
if ($stock_status !== '') {
    $query .= " AND p.stock_status = ?";
    $params[] = $stock_status;
}
if ($trending !== '') {
    $query .= " AND p.is_trending = ?";
    $params[] = intval($trending);
}

$query .= " ORDER BY p.created_at DESC";
$stmt  = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$cat_stmt  = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories= $cat_stmt->fetchAll(PDO::FETCH_ASSOC);

// Build current filter query string for toggle links (preserves filters)
$filter_qs = http_build_query(array_filter([
    'search'      => $search,
    'category_id' => $category_id,
    'stock_status'=> $stock_status,
    'trending'    => $trending,
    'show_hidden' => $show_hidden ? '1' : '',
]));
?>

<!-- Filter Bar -->
<div class="admin-card">
    <form method="GET" class="admin-control-row">
        <div class="admin-search-wrapper">
            <i class="fas fa-search"></i>
            <input type="text" name="search" placeholder="Search title, description or tags..." value="<?= htmlspecialchars($search) ?>">
        </div>
        <div style="display:flex; gap:0.8rem; flex-wrap:wrap; align-items:center;">
            <div class="admin-input-group" style="margin-bottom:0; min-width:140px;">
                <select name="category_id" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $category_id == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="admin-input-group" style="margin-bottom:0; min-width:140px;">
                <select name="stock_status" onchange="this.form.submit()">
                    <option value="">All Stock</option>
                    <option value="In Stock"     <?= $stock_status === 'In Stock'     ? 'selected' : '' ?>>In Stock</option>
                    <option value="Out of Stock" <?= $stock_status === 'Out of Stock' ? 'selected' : '' ?>>Out of Stock</option>
                </select>
            </div>
            <div class="admin-input-group" style="margin-bottom:0; min-width:130px;">
                <select name="trending" onchange="this.form.submit()">
                    <option value="">All Products</option>
                    <option value="1" <?= $trending === '1' ? 'selected' : '' ?>>Trending Only</option>
                    <option value="0" <?= $trending === '0' ? 'selected' : '' ?>>Non-Trending</option>
                </select>
            </div>
            <label style="display:flex; align-items:center; gap:6px; font-size:0.85rem; color:var(--admin-text-muted); cursor:pointer; white-space:nowrap;">
                <input type="checkbox" name="show_hidden" value="1" <?= $show_hidden ? 'checked' : '' ?> onchange="this.form.submit()" style="accent-color:var(--admin-danger);">
                Show Hidden
            </label>
            <a href="products.php" class="admin-btn admin-btn-secondary" style="padding:0.5rem 1rem;"><i class="fas fa-undo"></i> Reset</a>
            <a href="add-product.php" class="admin-btn" style="padding:0.5rem 1rem;"><i class="fas fa-plus-circle"></i> Add Product</a>
        </div>
    </form>
</div>

<!-- Products Table -->
<div class="admin-card">
    <div class="admin-card-header">
        <h2><i class="fas fa-boxes"></i> Products <span style="font-size:0.85rem; font-weight:400; color:var(--admin-text-muted); margin-left:0.5rem;">(<?= count($products) ?> shown)</span></h2>
        <a href="trending.php" class="admin-btn admin-btn-secondary" style="padding:0.45rem 1rem; font-size:0.83rem;"><i class="fas fa-fire"></i> Trending Marks</a>
    </div>
    <div class="admin-table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:55px;">Img</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Labels</th>
                    <th style="text-align:center; width:180px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr><td colspan="7" style="text-align:center; color:var(--admin-text-muted); padding:3rem;">No products found.</td></tr>
                <?php else: ?>
                    <?php foreach ($products as $p): ?>
                    <tr style="<?= $p['is_hidden'] ? 'opacity:0.5;' : '' ?>">
                        <td>
                            <img src="../<?= htmlspecialchars($p['image_url']) ?>" alt="" class="admin-img-thumb">
                        </td>
                        <td>
                            <div style="font-weight:600; color:#fff;"><?= htmlspecialchars($p['title']) ?></div>
                            <?php if (!empty($p['emotional_tagline'])): ?>
                            <div style="font-size:0.75rem; color:var(--admin-text-muted);"><?= htmlspecialchars($p['emotional_tagline']) ?></div>
                            <?php endif; ?>
                            <?php if ($p['is_hidden']): ?>
                            <span class="admin-label-badge admin-label-hidden"><i class="fas fa-eye-slash"></i> Hidden</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="admin-badge admin-badge-info"><?= htmlspecialchars($p['category_name'] ?: 'Others') ?></span>
                        </td>
                        <td style="font-weight:700; color:#fff;">₹<?= number_format($p['price'], 2) ?></td>
                        <td>
                            <?php if ($p['stock_status'] === 'In Stock'): ?>
                                <span class="admin-badge admin-badge-success">In Stock</span>
                                <div style="font-size:0.72rem; color:var(--admin-text-muted); margin-top:2px;">qty: <?= $p['stock_quantity'] ?></div>
                            <?php else: ?>
                                <span class="admin-badge admin-badge-danger">Out of Stock</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="display:flex; flex-wrap:wrap; gap:3px;">
                                <?php if ($p['is_trending']): ?><span class="admin-label-badge admin-label-trending"><i class="fas fa-fire"></i> Trending</span><?php endif; ?>
                                <?php if ($p['is_best_seller']): ?><span class="admin-label-badge admin-label-bestseller"><i class="fas fa-star"></i> Best Seller</span><?php endif; ?>
                                <?php if ($p['is_featured'] ?? 0): ?><span class="admin-label-badge admin-label-featured"><i class="fas fa-gem"></i> Featured</span><?php endif; ?>
                                <?php if ($p['is_new_arrival']): ?><span class="admin-label-badge admin-label-new"><i class="fas fa-certificate"></i> New</span><?php endif; ?>
                                <?php if (!$p['is_trending'] && !($p['is_best_seller'] ?? 0) && !($p['is_featured'] ?? 0) && !$p['is_new_arrival']): ?>
                                <span style="color:var(--admin-text-muted); font-size:0.78rem;">—</span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <div class="admin-action-row">
                                <!-- Edit -->
                                <a href="edit-product.php?id=<?= $p['id'] ?>" class="admin-icon-btn admin-icon-btn-edit" title="Edit Product">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <!-- Hide/Show -->
                                <a href="products.php?toggle_hidden=1&id=<?= $p['id'] ?><?= $filter_qs ? '&'.$filter_qs : '' ?>"
                                   class="admin-icon-btn admin-icon-btn-toggle <?= $p['is_hidden'] ? 'active' : '' ?>"
                                   title="<?= $p['is_hidden'] ? 'Show Product' : 'Hide Product' ?>">
                                    <i class="fas fa-<?= $p['is_hidden'] ? 'eye' : 'eye-slash' ?>"></i>
                                </a>
                                <!-- Trending toggle -->
                                <a href="products.php?toggle_trending=1&id=<?= $p['id'] ?><?= $filter_qs ? '&'.$filter_qs : '' ?>"
                                   class="admin-icon-btn admin-icon-btn-fire <?= $p['is_trending'] ? 'active' : '' ?>"
                                   title="<?= $p['is_trending'] ? 'Remove Trending' : 'Mark Trending' ?>">
                                    <i class="fas fa-fire"></i>
                                </a>
                                <!-- Stock toggle -->
                                <a href="products.php?toggle_stock=1&id=<?= $p['id'] ?><?= $filter_qs ? '&'.$filter_qs : '' ?>"
                                   class="admin-icon-btn admin-icon-btn-stock <?= $p['stock_status'] === 'Out of Stock' ? 'active' : '' ?>"
                                   title="Toggle Stock Status">
                                    <i class="fas fa-box<?= $p['stock_status'] === 'Out of Stock' ? '-open' : '' ?>"></i>
                                </a>
                                <!-- Delete -->
                                <a href="products.php?delete=<?= $p['id'] ?><?= $filter_qs ? '&'.$filter_qs : '' ?>"
                                   class="admin-icon-btn admin-icon-btn-delete"
                                   title="Delete Product"
                                   onclick="return confirm('Delete \'<?= addslashes(htmlspecialchars($p['title'])) ?>\'? This cannot be undone.');">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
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
