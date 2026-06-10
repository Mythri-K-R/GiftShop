<?php require_once 'db.php'; ?>
<?php
session_start();

$slug = $_GET['slug'] ?? '';
if (empty($slug)) {
    header("Location: categories.php");
    exit;
}

// Fetch Category info
$cat_stmt = $pdo->prepare("SELECT * FROM categories WHERE slug = ?");
$cat_stmt->execute([$slug]);
$category = $cat_stmt->fetch(PDO::FETCH_ASSOC);

if (!$category) {
    header("Location: categories.php");
    exit;
}

// Fetch Products under this category
$stmt = $pdo->prepare("
    SELECT p.* 
    FROM products p 
    WHERE p.category_id = ? 
    ORDER BY p.created_at DESC
");
$stmt->execute([$category['id']]);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include 'components/header.php'; ?>

<section class="section reveal">
    <h1 class="section-title"><?= htmlspecialchars($category['name']) ?></h1>
    <p style="text-align: center; margin-bottom: 3rem; color: #666;"><?= htmlspecialchars($category['tagline'] ?? 'Browse our selection.') ?></p>
    
    <div class="products-grid">
        <?php if (empty($products)): ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 4rem; background: var(--glass-bg); border-radius: 15px; border: 1px solid var(--glass-border);">
                <p style="color: #666; font-size: 1.2rem;">No products found in this category.</p>
            </div>
        <?php else: ?>
            <?php foreach($products as $product): 
                $rating = (int)($product['rating'] ?? 5);
            ?>
            <div class="product-card">
                <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['title']) ?>" class="product-img">
                <div class="product-info">
                    <h3><?= htmlspecialchars($product['title']) ?></h3>
                    
                    <!-- Rating Stars -->
                    <div class="stars-container" style="color: #f1c40f; margin-bottom: 0.5rem;">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <?php if ($i <= $rating): ?>
                                <i class="fas fa-star" style="font-size: 0.85rem;"></i>
                            <?php else: ?>
                                <i class="far fa-star" style="font-size: 0.85rem;"></i>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </div>

                    <div class="product-price">₹<?= number_format($product['price'], 2) ?></div>
                    <div class="actions">
                        <button class="btn-icon" onclick="addToWishlist('<?= $product['id'] ?>', '<?= addslashes($product['title']) ?>', <?= $product['price'] ?>)" title="Add to Wishlist">
                            <i class="fas fa-heart"></i>
                        </button>
                        <button class="btn-icon" onclick="addToCart('<?= $product['id'] ?>', '<?= addslashes($product['title']) ?>', <?= $product['price'] ?>)" title="Add to Cart">
                            <i class="fas fa-shopping-cart"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php include 'components/footer.php'; ?>
