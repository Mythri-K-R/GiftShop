<?php
session_start();
?>
<?php include 'components/header.php'; ?>

<section class="section reveal" style="min-height: 70vh;">
    <h1 class="section-title">Your Wishlist</h1>
    <div style="max-width: 800px; margin: 0 auto; background: var(--glass-bg); backdrop-filter: blur(15px); border: 1px solid var(--glass-border); padding: 2rem; border-radius: 15px; box-shadow: var(--box-shadow);">
        <div id="wishlist-items-container">
            <!-- Injected via JS -->
        </div>
        <button class="btn" style="background: #ff4757; margin-top: 1rem; display: none;" id="clear-wishlist-btn" onclick="clearWishlist()">Clear Wishlist</button>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
    const container = document.getElementById('wishlist-items-container');
    const clearBtn = document.getElementById('clear-wishlist-btn');

    if (wishlist.length === 0) {
        container.innerHTML = '<p style="color: #666; text-align: center;">Your wishlist is empty.</p>';
    } else {
        let html = '<ul style="list-style: none; padding: 0;">';
        wishlist.forEach((item) => {
            html += `
                <li style="display: flex; justify-content: space-between; align-items: center; padding: 1rem 0; border-bottom: 1px solid #eee;">
                    <div style="flex: 2; font-weight: 500;">${item.title} <span style="color: #888;">(₹${parseFloat(item.price).toFixed(2)})</span></div>
                    <div style="flex: 1; text-align: right;">
                        <button type="button" onclick="removeFromWishlist('${item.productId}')" style="background: transparent; border: none; color: #ff4757; cursor: pointer; font-size: 1.2rem;"><i class="fas fa-trash"></i></button>
                    </div>
                </li>`;
        });
        html += '</ul>';
        container.innerHTML = html;
        clearBtn.style.display = 'inline-block';
    }
});

window.removeFromWishlist = function(productId) {
    let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
    wishlist = wishlist.filter(item => item.productId !== productId);
    localStorage.setItem('wishlist', JSON.stringify(wishlist));
    window.location.reload();
}

window.clearWishlist = function() {
    localStorage.removeItem('wishlist');
    window.location.reload();
}
</script>

<?php include 'components/footer.php'; ?>
