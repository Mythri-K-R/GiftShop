<?php
require_once 'db.php';
session_start();
include 'components/header.php';

// Fetch all gallery items joined with product info
try {
    $stmt = $pdo->query("
        SELECT g.id, g.image_url, p.title, p.category, p.price
        FROM gallery_items g
        JOIN products p ON g.product_id = p.id
        ORDER BY g.created_at DESC
    ");
    $gallery_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $gallery_items = [];
}

// Fetch categories for filtering buttons
try {
    $categories = $pdo->query("SELECT name FROM categories ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $categories = ['Mugs', 'Frames', 'Others'];
}
?>

<section class="section reveal">
    <h1 class="section-title">Gift Shop Gallery</h1>
    <p style="text-align: center; margin-bottom: 2rem; color: #666;">Explore our latest creations, custom mugs, and beautifully designed photo frames.</p>

    <!-- Gallery Categories Filter Menu -->
    <div class="gallery-filters-container">
        <button class="gallery-filter-btn active" data-filter="all">All Items</button>
        <?php foreach ($categories as $cat): ?>
            <button class="gallery-filter-btn" data-filter="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></button>
        <?php endforeach; ?>
    </div>

    <!-- Gallery Grid -->
    <div class="gallery-grid" id="gallery-grid-container">
        <?php if (empty($gallery_items)): ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: #666; background: var(--glass-bg); border-radius: 15px; border: 1px solid var(--glass-border);">
                <i class="fas fa-images" style="font-size: 3rem; color: var(--primary); margin-bottom: 1rem;"></i>
                <p>No gallery items available. Upload products from the Admin Panel to populate this page!</p>
            </div>
        <?php else: ?>
            <?php foreach ($gallery_items as $item): ?>
                <?php
                // Check if external or local path
                $img_url = $item['image_url'];
                $img_src = (strpos($img_url, 'http://') === 0 || strpos($img_url, 'https://') === 0) ? $img_url : $img_url;
                ?>
                <div class="gallery-card-wrapper" data-category="<?= htmlspecialchars($item['category']) ?>">
                    <div class="gallery-card">
                        <div class="gallery-img-container">
                            <img src="<?= htmlspecialchars($img_src) ?>" alt="<?= htmlspecialchars($item['title']) ?>" class="gallery-img">
                            <div class="gallery-hover-overlay">
                                <span class="gallery-badge"><?= htmlspecialchars($item['category']) ?></span>
                                <h3 class="gallery-hover-title"><?= htmlspecialchars($item['title']) ?></h3>
                                <p class="gallery-hover-price">₹<?= number_format($item['price'], 2) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const filterButtons = document.querySelectorAll('.gallery-filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-card-wrapper');
    const container = document.getElementById('gallery-grid-container');

    filterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            // Toggle active styling
            filterButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const filterValue = btn.getAttribute('data-filter');

            // Filter items with a transition animation
            let visibleCount = 0;
            galleryItems.forEach(item => {
                const itemCategory = item.getAttribute('data-category');
                
                if (filterValue === 'all' || itemCategory === filterValue) {
                    item.style.display = 'block';
                    // Trigger reflow for animation
                    item.offsetHeight;
                    item.classList.add('animate-fade-in');
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                    item.classList.remove('animate-fade-in');
                }
            });
        });
    });
});
</script>

<?php include 'components/footer.php'; ?>
