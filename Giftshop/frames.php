<?php require_once 'db.php'; ?>
<?php
session_start();
?>
<?php include 'components/header.php'; ?>

<?php
$stmt = $pdo->prepare("
    SELECT p.* 
    FROM products p 
    JOIN categories c ON p.category_id = c.id 
    WHERE c.name = 'Frames' 
    ORDER BY p.created_at DESC
");
$stmt->execute();
$frames = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Include standard sizes if none exist in DB
if (empty($frames)) {
    $frames = [
        ['id' => 'F1', 'title' => 'Customized A3 Frame (12x18)', 'price' => 799.00, 'image_url' => 'assets/img/product_frame.png'],
        ['id' => 'F2', 'title' => 'Customized A4 Frame (8.2x11.5)', 'price' => 499.00, 'image_url' => 'assets/img/product_frame.png'],
        ['id' => 'F3', 'title' => 'Customized A5 Frame (6x8)', 'price' => 299.00, 'image_url' => 'assets/img/product_frame.png'],
        ['id' => 'F4', 'title' => 'Customized Square Frame (4x4)', 'price' => 199.00, 'image_url' => 'assets/img/product_frame.png']
    ];
}
?>

<section class="section reveal">
    <h1 class="section-title">Customized Photo Frames</h1>
    <p style="text-align: center; margin-bottom: 3rem; color: #666;">Beautifully crafted frames in all dimensions to perfectly suit your space.</p>
    
    <div class="products-grid">
        <?php foreach($frames as $product): ?>
        <div class="product-card">
            <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['title']) ?>" class="product-img">
            <div class="product-info">
                <h3><?= htmlspecialchars($product['title']) ?></h3>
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
    </div>
</section>

<?php include 'components/footer.php'; ?>
