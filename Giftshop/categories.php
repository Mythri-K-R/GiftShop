<?php
require_once 'db.php';
session_start();
?>
<?php include 'components/header.php'; ?>

<section class="section reveal">
    <h1 class="section-title">All Categories</h1>
    <p style="text-align: center; margin-bottom: 3rem; color: #666;">Explore our range of unique, high-quality personalized items perfect for gifting or your own space.</p>
    
    <div class="categories-grid">
        <?php
        $stmt = $pdo->query("SELECT * FROM categories ORDER BY id ASC");
        $cats = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($cats as $cat):
            // Fallback values if image_url or tagline is null
            $img = !empty($cat['image_url']) ? htmlspecialchars($cat['image_url']) : 'assets/img/banner_gifts.png';
            $tagline = !empty($cat['tagline']) ? htmlspecialchars($cat['tagline']) : 'Explore customized gift items.';
        ?>
        <a href="category.php?slug=<?= htmlspecialchars($cat['slug']) ?>" class="category-card">
            <div class="category-img" style="background-image: url('<?= $img ?>');"></div>
            <div class="category-info">
                <h3><?= htmlspecialchars($cat['name']) ?></h3>
                <p style="color: #777; margin-top: 0.5rem;"><?= $tagline ?></p>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</section>

<?php include 'components/footer.php'; ?>
