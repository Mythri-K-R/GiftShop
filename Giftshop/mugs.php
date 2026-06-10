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
    WHERE c.name = 'Mugs' 
    ORDER BY p.created_at DESC
");
$stmt->execute();
$mugs = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($mugs)) {
    $mugs = [
        ['id' => 'M1', 'title' => 'Premium White Ceramic Mug', 'price' => 249.00, 'image_url' => 'assets/img/product_mug.png'],
        ['id' => 'M2', 'title' => 'Magic Color Changing Mug', 'price' => 399.00, 'image_url' => 'assets/img/product_mug.png']
    ];
}
?>

<section class="section reveal">
    <h1 class="section-title">Customized Ceramic Mugs</h1>
    <p style="text-align: center; margin-bottom: 3rem; color: #666;">High-quality, personalized mugs perfect for gifting or your morning brew.</p>
    
    <div class="products-grid">
        <?php foreach($mugs as $product): ?>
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
