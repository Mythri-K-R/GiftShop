<?php
require_once 'db.php';
session_start();
include 'components/header.php';

// Fetch all categories for filter buttons
$cat_stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all products (which serve as our main gallery items)
$prod_stmt = $pdo->query("
    SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    ORDER BY p.created_at DESC
");
$products = $prod_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="section reveal">
    <h1 class="section-title">Design Gallery</h1>
    <p style="text-align: center; margin-bottom: 3rem; color: #666;">Explore our beautiful collection of customized mugs, photo frames, and keychains.</p>

    <!-- Category Filter Controls -->
    <div class="filter-container">
        <button class="filter-btn active" data-filter="all">All Designs</button>
        <?php foreach ($categories as $cat): ?>
            <button class="filter-btn" data-filter="<?= htmlspecialchars(strtolower($cat['name'])) ?>">
                <?= htmlspecialchars($cat['name']) ?>
            </button>
        <?php endforeach; ?>
    </div>

    <!-- Gallery Responsive Grid -->
    <div class="products-grid" id="gallery-grid">
        <?php if (empty($products)): ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; background: var(--glass-bg); border-radius: 15px; border: 1px solid var(--glass-border);">
                <p style="color: #666; font-size: 1.2rem;">No gallery items available at the moment.</p>
            </div>
        <?php else: ?>
            <?php foreach ($products as $prod): 
                $cat_slug = strtolower($prod['category_name'] ?? 'others');
            ?>
                <div class="product-card gallery-card animate-fade-in" data-category="<?= htmlspecialchars($cat_slug) ?>" style="position: relative; overflow: hidden;">
                    <img src="<?= htmlspecialchars($prod['image_url']) ?>" alt="<?= htmlspecialchars($prod['title']) ?>" class="product-img">
                    <div class="product-info">
                        <h3><?= htmlspecialchars($prod['title']) ?></h3>
                        <span style="display: inline-block; background: var(--light); padding: 0.3rem 0.8rem; border-radius: 12px; font-size: 0.75rem; font-weight: 600; color: var(--secondary); margin-top: 0.5rem; text-transform: uppercase;">
                            <?= htmlspecialchars($prod['category_name'] ?? 'Others') ?>
                        </span>
                        
                        <!-- Quick actions -->
                        <div class="actions" style="margin-top: 1rem;">
                            <button class="btn-icon" onclick="addToWishlist('<?= $prod['id'] ?>', '<?= addslashes($prod['title']) ?>', <?= $prod['price'] ?>)" title="Add to Wishlist">
                                <i class="fas fa-heart"></i>
                            </button>
                            <button class="btn-icon" onclick="addToCart('<?= $prod['id'] ?>', '<?= addslashes($prod['title']) ?>', <?= $prod['price'] ?>)" title="Add to Cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<!-- Filter Script -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-card');

    filterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            // Remove active classes
            filterButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const filterValue = btn.getAttribute('data-filter');

            galleryItems.forEach(item => {
                const itemCategory = item.getAttribute('data-category');
                if (filterValue === 'all' || itemCategory === filterValue) {
                    item.style.display = 'block';
                    // Retrigger animation
                    item.style.animation = 'none';
                    item.offsetHeight; // Trigger reflow
                    item.style.animation = 'fadeIn 0.6s ease forwards';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
});
</script>

<?php include 'components/footer.php'; ?>
