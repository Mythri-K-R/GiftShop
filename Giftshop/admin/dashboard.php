<?php
include 'header.php';

// Core stats
$prod_count     = $pdo->query("SELECT COUNT(*) FROM products WHERE is_hidden = 0")->fetchColumn();
$hidden_count   = $pdo->query("SELECT COUNT(*) FROM products WHERE is_hidden = 1")->fetchColumn();
$cat_count      = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$enq_count      = $pdo->query("SELECT COUNT(*) FROM enquiries")->fetchColumn();
$trending_count = $pdo->query("SELECT COUNT(*) FROM products WHERE is_trending = 1")->fetchColumn();
$favourites     = $pdo->query("SELECT COALESCE(SUM(saved_count),0) FROM products")->fetchColumn() ?: 0;
$new_arrivals   = $pdo->query("SELECT COUNT(*) FROM products WHERE is_new_arrival = 1")->fetchColumn();
$bestseller_count = $pdo->query("SELECT COUNT(*) FROM products WHERE is_best_seller = 1")->fetchColumn();

try {
    $banner_count = $pdo->query("SELECT COUNT(*) FROM banners WHERE is_active = 1")->fetchColumn();
} catch (PDOException $e) {
    $banner_count = 0;
}

// Most viewed product
$most_viewed = $pdo->query("SELECT title, view_count, image_url FROM products ORDER BY view_count DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);

// Most saved product
$best_seller = $pdo->query("SELECT title, saved_count FROM products ORDER BY saved_count DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);

// Recent 5 products
$recent_products = $pdo->query("
    SELECT p.title, p.price, p.created_at, c.name AS cat_name
    FROM products p LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY p.created_at DESC LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

// Recent 4 enquiries
$recent_enq = $pdo->query("
    SELECT product_name, customer_phone, created_at FROM enquiries ORDER BY created_at DESC LIMIT 4
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Stats Row -->
<div class="admin-stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
    <div class="admin-stat-card">
        <div class="admin-stat-info">
            <h3>Active Products</h3>
            <div class="num"><?= $prod_count ?></div>
            <?php if ($hidden_count > 0): ?>
            <div style="font-size:0.75rem; color:var(--admin-danger); margin-top:0.3rem;"><i class="fas fa-eye-slash"></i> <?= $hidden_count ?> hidden</div>
            <?php endif; ?>
        </div>
        <div class="admin-stat-icon"><i class="fas fa-boxes"></i></div>
    </div>

    <div class="admin-stat-card secondary">
        <div class="admin-stat-info">
            <h3>Categories</h3>
            <div class="num"><?= $cat_count ?></div>
        </div>
        <div class="admin-stat-icon"><i class="fas fa-tags"></i></div>
    </div>

    <div class="admin-stat-card warning">
        <div class="admin-stat-info">
            <h3>Trending</h3>
            <div class="num"><?= $trending_count ?></div>
        </div>
        <div class="admin-stat-icon"><i class="fas fa-fire"></i></div>
    </div>

    <div class="admin-stat-card success">
        <div class="admin-stat-info">
            <h3>Enquiries</h3>
            <div class="num"><?= $enq_count ?></div>
        </div>
        <div class="admin-stat-icon" style="color:var(--admin-success); background:rgba(46,204,113,0.1);"><i class="fab fa-whatsapp"></i></div>
    </div>

    <div class="admin-stat-card secondary">
        <div class="admin-stat-info">
            <h3>Total Favourites</h3>
            <div class="num"><?= number_format($favourites) ?></div>
        </div>
        <div class="admin-stat-icon"><i class="fas fa-heart"></i></div>
    </div>

    <div class="admin-stat-card">
        <div class="admin-stat-info">
            <h3>New Arrivals</h3>
            <div class="num"><?= $new_arrivals ?></div>
        </div>
        <div class="admin-stat-icon"><i class="fas fa-certificate"></i></div>
    </div>
</div>

<!-- Most Viewed + Quick Actions -->
<div style="display:grid; grid-template-columns:1fr 2fr; gap:2rem; margin-bottom:2rem; align-items:start;">

    <!-- Top Product Card -->
    <div class="admin-card" style="margin-bottom:0;">
        <div class="admin-card-header">
            <h2><i class="fas fa-chart-line"></i> Top Products</h2>
        </div>
        <?php if ($most_viewed): ?>
        <div style="display:flex; align-items:center; gap:1rem; padding:0.5rem 0; border-bottom:1px solid var(--admin-border); margin-bottom:1rem;">
            <img src="../<?= htmlspecialchars($most_viewed['image_url']) ?>" style="width:52px;height:52px;object-fit:cover;border-radius:10px;border:1px solid var(--admin-border); flex-shrink:0;">
            <div>
                <div style="font-size:0.7rem; text-transform:uppercase; letter-spacing:0.5px; color:var(--admin-primary); margin-bottom:2px;">Most Viewed</div>
                <div style="font-weight:600; font-size:0.9rem; line-height:1.3;"><?= htmlspecialchars($most_viewed['title']) ?></div>
                <div style="color:var(--admin-text-muted); font-size:0.78rem; margin-top:2px;"><i class="fas fa-eye"></i> <?= number_format($most_viewed['view_count']) ?> views</div>
            </div>
        </div>
        <?php endif; ?>
        <?php if ($best_seller): ?>
        <div style="display:flex; align-items:center; gap:1rem; padding:0.5rem 0;">
            <div style="width:52px;height:52px;border-radius:10px;background:rgba(255,101,132,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-heart" style="color:var(--admin-secondary);font-size:1.4rem;"></i>
            </div>
            <div>
                <div style="font-size:0.7rem; text-transform:uppercase; letter-spacing:0.5px; color:var(--admin-secondary); margin-bottom:2px;">Most Saved</div>
                <div style="font-weight:600; font-size:0.9rem; line-height:1.3;"><?= htmlspecialchars($best_seller['title']) ?></div>
                <div style="color:var(--admin-text-muted); font-size:0.78rem; margin-top:2px;"><i class="fas fa-heart"></i> <?= $best_seller['saved_count'] ?> saves</div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Mini Stats -->
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.8rem; margin-top:1.2rem; padding-top:1rem; border-top:1px solid var(--admin-border);">
            <div style="background:rgba(138,112,255,0.07); border-radius:10px; padding:0.7rem; text-align:center;">
                <div style="font-size:1.2rem; font-weight:700; color:var(--admin-primary);"><?= $bestseller_count ?></div>
                <div style="font-size:0.72rem; color:var(--admin-text-muted);">Best Sellers</div>
            </div>
            <div style="background:rgba(255,101,132,0.07); border-radius:10px; padding:0.7rem; text-align:center;">
                <div style="font-size:1.2rem; font-weight:700; color:var(--admin-secondary);"><?= $banner_count ?></div>
                <div style="font-size:0.72rem; color:var(--admin-text-muted);">Live Banners</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions Grid -->
    <div class="admin-card" style="margin-bottom:0;">
        <div class="admin-card-header">
            <h2><i class="fas fa-bolt"></i> Quick Actions</h2>
        </div>
        <div class="admin-quick-actions">
            <a href="add-product.php" class="admin-quick-action-btn">
                <i class="fas fa-plus-circle"></i>
                <span>Add Product</span>
            </a>
            <a href="products.php" class="admin-quick-action-btn">
                <i class="fas fa-boxes"></i>
                <span>All Products</span>
            </a>
            <a href="trending.php" class="admin-quick-action-btn">
                <i class="fas fa-fire"></i>
                <span>Trending Marks</span>
            </a>
            <a href="banners.php" class="admin-quick-action-btn secondary">
                <i class="fas fa-image"></i>
                <span>Banners</span>
            </a>
            <a href="categories.php" class="admin-quick-action-btn">
                <i class="fas fa-tags"></i>
                <span>Categories</span>
            </a>
            <a href="enquiries.php" class="admin-quick-action-btn secondary">
                <i class="fab fa-whatsapp"></i>
                <span>Enquiries</span>
            </a>
            <a href="users.php" class="admin-quick-action-btn">
                <i class="fas fa-users"></i>
                <span>Customers</span>
            </a>
            <a href="settings.php" class="admin-quick-action-btn secondary">
                <i class="fas fa-sliders-h"></i>
                <span>Settings</span>
            </a>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div style="display:grid; grid-template-columns:3fr 2fr; gap:2rem; margin-bottom:2rem;">
    <!-- Recently Added Products -->
    <div class="admin-card" style="margin-bottom:0;">
        <div class="admin-card-header">
            <h2><i class="fas fa-history"></i> Recently Added Products</h2>
            <a href="add-product.php" class="admin-btn" style="padding:0.4rem 1rem; font-size:0.82rem;"><i class="fas fa-plus"></i> Add New</a>
        </div>
        <?php if (empty($recent_products)): ?>
            <p style="color:var(--admin-text-muted); font-size:0.9rem;">No products yet.</p>
        <?php else: ?>
            <?php foreach ($recent_products as $rp): ?>
            <div class="admin-activity-item">
                <div class="admin-activity-dot"></div>
                <div style="flex:1; min-width:0;">
                    <div style="font-weight:600; font-size:0.9rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?= htmlspecialchars($rp['title']) ?></div>
                    <div style="font-size:0.78rem; color:var(--admin-text-muted);"><?= htmlspecialchars($rp['cat_name'] ?: 'Uncategorised') ?> &bull; ₹<?= number_format($rp['price'], 2) ?></div>
                </div>
                <div style="font-size:0.75rem; color:var(--admin-text-muted); flex-shrink:0;"><?= date('d M', strtotime($rp['created_at'])) ?></div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Recent Enquiries -->
    <div class="admin-card" style="margin-bottom:0;">
        <div class="admin-card-header">
            <h2><i class="fab fa-whatsapp"></i> Recent Enquiries</h2>
            <a href="enquiries.php" style="font-size:0.82rem; color:var(--admin-primary); text-decoration:none;">View All</a>
        </div>
        <?php if (empty($recent_enq)): ?>
            <p style="color:var(--admin-text-muted); font-size:0.9rem;">No enquiries yet.</p>
        <?php else: ?>
            <?php foreach ($recent_enq as $eq): ?>
            <div class="admin-activity-item">
                <div class="admin-activity-dot success"></div>
                <div style="flex:1; min-width:0;">
                    <div style="font-weight:600; font-size:0.88rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?= htmlspecialchars($eq['product_name']) ?></div>
                    <div style="font-size:0.75rem; color:var(--admin-text-muted);"><?= htmlspecialchars($eq['customer_phone']) ?></div>
                </div>
                <div style="font-size:0.72rem; color:var(--admin-text-muted); flex-shrink:0;"><?= date('d M', strtotime($eq['created_at'])) ?></div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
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
