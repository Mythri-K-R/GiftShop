<?php
require_once 'db.php';
session_start();
include 'components/header.php';

// Fetch all categories for filter buttons
$cat_stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all products with category names
$prod_stmt = $pdo->query("
    SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    ORDER BY p.created_at DESC
");
$products = $prod_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Loading Indicator for PDF compilation -->
<div id="pdf-loader" class="pdf-loader-overlay">
    <div class="pdf-spinner"></div>
    <div class="pdf-loader-text">Compiling Custom A4 PDF Catalogue</div>
    <div class="pdf-loader-subtext">Optimizing images and generating layouts, please hold on...</div>
</div>

<!-- Print workspace (Hidden, styled for A4 pages inside style.css) -->
<div id="pdf-print-wrapper" style="display: none; background: white;"></div>

<section class="section reveal">
    <div style="display: flex; flex-direction: column; align-items: center; margin-bottom: 3rem; text-align: center;">
        <h1 class="section-title" style="margin-bottom: 1rem;">Official Catalogue</h1>
        <p style="color: #666; max-width: 600px; margin-bottom: 2rem;">Browse all our customized gift items. Filter by category, search by name, or download a printable PDF catalogue instantly.</p>
        <div style="display: flex; gap: 2rem; flex-wrap: wrap; justify-content: center; align-items: center;">
            <a href="download_catalogue.php" class="btn" style="text-decoration: none; display: inline-flex; align-items: center; padding: 1rem 2.5rem; font-size: 1.1rem; box-shadow: 0 5px 15px rgba(108, 99, 255, 0.4);"><i class="fas fa-file-pdf" style="margin-right: 8px;"></i> Download PDF Catalogue</a>
            
            <div style="display: flex; flex-direction: column; align-items: center; background: var(--glass-bg); padding: 1.2rem; border-radius: 15px; border: 1px solid var(--glass-border); box-shadow: var(--box-shadow);">
                <span style="font-size: 0.85rem; font-weight: bold; color: var(--text-color); margin-bottom: 0.5rem;"><i class="fas fa-qrcode" style="margin-right: 5px; color: var(--primary);"></i> Scan to View on Mobile</span>
                <?php 
                $pdf_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost:8000') . '/catalogues/catalogue.pdf';
                if (file_exists('qrcodes/catalogue_qr.png')): ?>
                    <img src="qrcodes/catalogue_qr.png" alt="Catalogue QR Code" style="width: 110px; height: 110px; border-radius: 8px; border: 1px solid #ddd; background: white; padding: 4px;">
                <?php else: ?>
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?= urlencode($pdf_link) ?>" alt="Catalogue QR Code" style="width: 110px; height: 110px; border-radius: 8px; border: 1px solid #ddd; background: white; padding: 4px;">
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Live Search & Filtering Controls -->
    <div style="background: var(--glass-bg); backdrop-filter: blur(15px); border: 1px solid var(--glass-border); padding: 2rem; border-radius: 20px; box-shadow: var(--box-shadow); margin-bottom: 3rem;">
        <div style="display: flex; gap: 1.5rem; flex-wrap: wrap; align-items: center; justify-content: space-between;">
            
            <!-- Category Filter Pills -->
            <div style="display: flex; gap: 0.8rem; flex-wrap: wrap; margin-bottom: 0;">
                <button class="filter-btn active cat-filter-btn" data-category="all">All Items</button>
                <?php foreach ($categories as $cat): ?>
                    <button class="filter-btn cat-filter-btn" data-category="<?= htmlspecialchars(strtolower($cat['name'])) ?>">
                        <?= htmlspecialchars($cat['name']) ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- Search Field -->
            <div style="position: relative; flex: 1; max-width: 400px; min-width: 250px;">
                <input type="text" id="catalogue-search" placeholder="Search by name, description, tags..." style="width: 100%; padding: 0.8rem 1.2rem 0.8rem 2.5rem; border: 1px solid var(--glass-border); border-radius: 30px; background: var(--glass-input); color: var(--text-color); outline: none; font-size: 0.95rem; transition: all 0.3s;">
                <i class="fas fa-search" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #666;"></i>
            </div>
            
        </div>
    </div>

    <!-- Responsive Card Grid -->
    <div class="products-grid" id="catalogue-grid">
        <?php if (empty($products)): ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 4rem; background: var(--glass-bg); border-radius: 15px; border: 1px solid var(--glass-border);">
                <p style="color: #666; font-size: 1.2rem;">No products found in the database.</p>
            </div>
        <?php else: ?>
            <?php foreach ($products as $p): 
                $cat_slug = strtolower($p['category_name'] ?? 'others');
                $rating = (int)($p['rating'] ?? 5);
            ?>
                <div class="product-card catalogue-card animate-fade-in" 
                     data-id="<?= htmlspecialchars($p['id']) ?>" 
                     data-category="<?= htmlspecialchars($cat_slug) ?>" 
                     data-title="<?= htmlspecialchars(strtolower($p['title'])) ?>"
                     data-tags="<?= htmlspecialchars(strtolower($p['tags'] ?? '')) ?>"
                     data-desc="<?= htmlspecialchars(strtolower($p['description'] ?? '')) ?>">
                     
                    <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="<?= htmlspecialchars($p['title']) ?>" class="product-img">
                    
                    <div class="product-info">
                        <span style="font-size: 0.75rem; font-weight: 700; color: var(--secondary); text-transform: uppercase; letter-spacing: 0.5px;">
                            <?= htmlspecialchars($p['category_name'] ?? 'Others') ?>
                        </span>
                        
                        <h3 style="margin: 0.4rem 0; font-size: 1.2rem;"><?= htmlspecialchars($p['title']) ?></h3>
                        
                        <!-- Rating Stars -->
                        <div class="stars-container">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <?php if ($i <= $rating): ?>
                                    <i class="fas fa-star"></i>
                                <?php else: ?>
                                    <i class="far fa-star"></i>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </div>

                        <!-- Price tag -->
                        <div class="product-price" style="font-size: 1.3rem; margin: 0.6rem 0;">₹<?= number_format($p['price'], 2) ?></div>
                        
                        <!-- Item actions -->
                        <div class="actions">
                            <button class="btn-icon" onclick="addToWishlist('<?= $p['id'] ?>', '<?= addslashes($p['title']) ?>', <?= $p['price'] ?>)" title="Add to Wishlist">
                                <i class="fas fa-heart"></i>
                            </button>
                            <button class="btn-icon" onclick="addToCart('<?= $p['id'] ?>', '<?= addslashes($p['title']) ?>', <?= $p['price'] ?>)" title="Add to Cart">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                            
                            <!-- WhatsApp Checkout Button directly on card -->
                            <button class="btn-icon" onclick="orderItemDirectly('<?= htmlspecialchars(addslashes($p['title'])) ?>', <?= $p['price'] ?>, '<?= htmlspecialchars(addslashes($p['category_name'])) ?>')" title="Order Instantly on WhatsApp" style="background: rgba(46, 204, 113, 0.15); color: #2ecc71;">
                                <i class="fab fa-whatsapp"></i>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<!-- Inject Products Array as Global Object for PDF Generation -->
<script>
window.catalogueProducts = <?= json_encode($products) ?>;
</script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('catalogue-search');
    const categoryButtons = document.querySelectorAll('.cat-filter-btn');
    const cards = document.querySelectorAll('.catalogue-card');

    let activeCategory = 'all';
    let searchQuery = '';

    // Filter Logic Function
    function applyFilters() {
        const filteredList = [];

        cards.forEach(card => {
            const matchesCat = (activeCategory === 'all' || card.getAttribute('data-category') === activeCategory);
            
            const titleText = card.getAttribute('data-title');
            const descText = card.getAttribute('data-desc');
            const tagsText = card.getAttribute('data-tags');
            
            const matchesSearch = (searchQuery === '' || 
                titleText.includes(searchQuery) || 
                descText.includes(searchQuery) || 
                tagsText.includes(searchQuery)
            );

            if (matchesCat && matchesSearch) {
                card.style.display = 'block';
                card.classList.add('animate-fade-in');
                
                // Lookup item details from global array to update compiler list
                const prodId = card.getAttribute('data-id');
                const matchedProdObj = window.catalogueProducts.find(p => p.id == prodId);
                if (matchedProdObj) {
                    filteredList.push(matchedProdObj);
                }
            } else {
                card.style.display = 'none';
            }
        });

        // Set global compiler list to match active filters
        window.activeFilteredProducts = filteredList;
    }

    // Default filtered products to all products initially
    window.activeFilteredProducts = [...window.catalogueProducts];

    // Category click handler
    categoryButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            categoryButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            activeCategory = btn.getAttribute('data-category');
            applyFilters();
        });
    });

    // Search input handler
    searchInput.addEventListener('input', (e) => {
        searchQuery = e.target.value.toLowerCase().trim();
        applyFilters();
    });

    // Override the general generate-pdf click to use activeFilteredProducts
    const pdfBtn = document.getElementById('generate-pdf');
    if (pdfBtn) {
        // Clone and replace event listeners
        const newPdfBtn = pdfBtn.cloneNode(true);
        pdfBtn.parentNode.replaceChild(newPdfBtn, pdfBtn);
        
        newPdfBtn.addEventListener('click', () => {
            if (window.activeFilteredProducts && window.activeFilteredProducts.length > 0) {
                window.generateCataloguePDF(window.activeFilteredProducts);
            } else {
                alert("No matching items found to download.");
            }
        });
    }
});

// WhatsApp Quick Order on Card click
<?php
$wa_stmt = $pdo->query("SELECT value FROM settings WHERE key = 'whatsapp_number'");
$waNumber = $wa_stmt->fetchColumn() ?: '911234567890';
$waNumberClean = preg_replace('/[^0-9]/', '', $waNumber);
?>
window.orderItemDirectly = function(title, price, category) {
    // Log enquiry details inside database dynamically
    const formData = new FormData();
    formData.append('product_name', title);
    formData.append('message', `Customer checkout request: ${title} under ${category} for ₹${price.toFixed(2)}.`);
    fetch('log_enquiry.php', {
        method: 'POST',
        body: formData
    });

    const siteUrl = window.location.href.split('?')[0];
    let message = `*Quick Order Request*%0A%0A`;
    message += `Hello! I would like to order this item directly:%0A`;
    message += `*Product:* ${title}%0A`;
    message += `*Category:* ${category}%0A`;
    message += `*Price:* ₹${price.toFixed(2)}%0A%0A`;
    message += `Please confirm availability.`;

    const waNumber = '<?= $waNumberClean ?>'; // Dynamic target phone
    const waLink = `https://wa.me/${waNumber}?text=${message}`;
    window.open(waLink, '_blank');
}
</script>

<?php include 'components/footer.php'; ?>
