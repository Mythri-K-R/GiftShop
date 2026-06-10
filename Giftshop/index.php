<?php require_once 'db.php'; ?>
<?php
session_start();
?>
<?php include 'components/header.php'; ?>

<!-- Automated Hero Slider -->
<div class="hero-slider">
<?php
$hero_banners = [];
try {
    $hero_banners = $pdo->query("SELECT * FROM banners WHERE is_active = 1 ORDER BY sort_order ASC, created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) { /* table not yet created */ }

if (!empty($hero_banners)):
    foreach ($hero_banners as $idx => $banner):
?>
    <div class="slide <?= $idx === 0 ? 'active' : '' ?>" style="background-image: url('<?= htmlspecialchars($banner['image_url']) ?>');">
        <div class="slide-content">
            <?php if (!empty($banner['badge_text'])): ?>
            <span style="display:inline-block; background:var(--secondary); color:#fff; font-size:0.8rem; font-weight:700; padding:4px 12px; border-radius:20px; margin-bottom:0.8rem; letter-spacing:0.5px;"><?= htmlspecialchars($banner['badge_text']) ?></span>
            <?php endif; ?>
            <h2><?= htmlspecialchars($banner['title']) ?></h2>
            <?php if (!empty($banner['subtitle'])): ?>
            <p><?= htmlspecialchars($banner['subtitle']) ?></p>
            <?php endif; ?>
            <?php if (!empty($banner['link_url'])): ?>
            <a href="<?= htmlspecialchars($banner['link_url']) ?>" class="btn">Shop Now</a>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; else: ?>
    <div class="slide active" style="background-image: url('assets/img/banner_mugs.png');">
        <div class="slide-content">
            <h2>Beautiful Customized Mugs</h2>
            <p>Start your day right with a personal touch. Perfect for gifting.</p>
            <a href="mugs.php" class="btn">Shop Mugs</a>
        </div>
    </div>
    <div class="slide" style="background-image: url('assets/img/banner_gifts.png');">
        <div class="slide-content">
            <h2>Personalized Gifts</h2>
            <p>Make every moment special with our custom frames and keychains.</p>
            <a href="categories.php" class="btn">Explore All</a>
        </div>
    </div>
<?php endif; ?>
</div>

<!-- Category Quick-Scroll Strip -->
<?php
$strip_cats = [];
try {
    $strip_cats = $pdo->query("SELECT * FROM categories ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {}
?>
<section class="cat-strip-section reveal">
    <div class="cat-strip-header">
        <h2 class="cat-strip-title">Shop by Category</h2>
        <div class="cat-strip-arrows">
            <button class="cat-arrow-btn" onclick="scrollCatStrip(-1)" aria-label="Scroll left">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="cat-arrow-btn" onclick="scrollCatStrip(1)" aria-label="Scroll right">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>
    <div class="cat-strip" id="catStrip">
        <?php
        $cat_icon_map = [
            'mugs'             => ['icon' => 'fa-mug-hot',    'bg' => '#ede9fe'],
            'frames'           => ['icon' => 'fa-image',      'bg' => '#fce7f3'],
            'school-suppliers' => ['icon' => 'fa-school',     'bg' => '#dbeafe'],
            't-shirts'         => ['icon' => 'fa-tshirt',     'bg' => '#fef3c7'],
            'name-labels'      => ['icon' => 'fa-tag',        'bg' => '#d1fae5'],
            'dolls'            => ['icon' => 'fa-child',      'bg' => '#ffe4e6'],
            'vases'            => ['icon' => 'fa-leaf',       'bg' => '#d1fae5'],
            'clocks'           => ['icon' => 'fa-clock',      'bg' => '#e0f2fe'],
            'key-chain'        => ['icon' => 'fa-key',        'bg' => '#fef9c3'],
        ];
        foreach ($strip_cats as $cat):
            $slug    = $cat['slug'];
            $iconCfg = $cat_icon_map[$slug] ?? ['icon' => 'fa-gift', 'bg' => '#f3e8ff'];
            $imgUrl  = $cat['image_url'] ?? '';
        ?>
        <a href="category.php?slug=<?= htmlspecialchars($slug) ?>" class="cat-chip">
            <div class="cat-chip-circle" style="background:<?= $iconCfg['bg'] ?>;">
                <?php if (!empty($imgUrl) && strpos($imgUrl, 'http') === 0): ?>
                    <img src="<?= htmlspecialchars($imgUrl) ?>" alt="<?= htmlspecialchars($cat['name']) ?>" class="cat-chip-img">
                <?php elseif (!empty($imgUrl)): ?>
                    <img src="<?= htmlspecialchars($imgUrl) ?>" alt="<?= htmlspecialchars($cat['name']) ?>" class="cat-chip-img">
                <?php else: ?>
                    <i class="fas <?= $iconCfg['icon'] ?>" style="font-size:1.8rem; color:var(--primary);"></i>
                <?php endif; ?>
            </div>
            <span class="cat-chip-name"><?= htmlspecialchars($cat['name']) ?></span>
        </a>
        <?php endforeach; ?>
        <a href="categories.php" class="cat-chip cat-chip-all">
            <div class="cat-chip-circle" style="background: linear-gradient(135deg, var(--primary), var(--secondary));">
                <i class="fas fa-arrow-right" style="font-size:1.6rem; color:#fff;"></i>
            </div>
            <span class="cat-chip-name">View All</span>
        </a>
    </div>
</section>

<!-- Featured Products / Gallery Teaser -->
<section class="section reveal">
    <h2 class="section-title">Our Popular Gifts</h2>
    <?php
    $featured = [];
    try {
        $featured = $pdo->query("SELECT p.*, c.name AS cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.is_hidden = 0 ORDER BY p.view_count DESC, p.created_at DESC LIMIT 6")->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {}
    ?>
    <?php if (!empty($featured)): ?>
    <div class="products-grid">
        <?php foreach ($featured as $fp): ?>
        <a href="category.php?id=<?= $fp['id'] ?>" class="product-card" style="text-decoration:none; color:inherit;">
            <img src="<?= htmlspecialchars($fp['image_url']) ?>" alt="<?= htmlspecialchars($fp['title']) ?>" style="width:100%;height:200px;object-fit:cover;border-radius:12px;margin-bottom:1rem;">
            <h3 style="font-size:1rem; font-weight:600; margin-bottom:0.3rem;"><?= htmlspecialchars($fp['title']) ?></h3>
            <p style="font-size:0.85rem; color:#666; margin-bottom:0.5rem;"><?= htmlspecialchars($fp['cat_name'] ?? '') ?></p>
            <div style="font-weight:700; color:var(--primary);">₹<?= number_format($fp['price'], 0) ?></div>
        </a>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</section>

<?php include 'components/footer.php'; ?>

<script>
// Hero slider auto-advance
let currentSlide = 0;
const slides = document.querySelectorAll('.slide');
function showSlide(n) {
    slides.forEach(s => s.classList.remove('active'));
    currentSlide = (n + slides.length) % slides.length;
    slides[currentSlide].classList.add('active');
}
if (slides.length > 1) setInterval(() => showSlide(currentSlide + 1), 4000);

// Category strip scroll
function scrollCatStrip(dir) {
    const strip = document.getElementById('catStrip');
    strip.scrollBy({ left: dir * 260, behavior: 'smooth' });
}
</script>
