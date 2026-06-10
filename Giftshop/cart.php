<?php
session_start();
?>
<?php include 'components/header.php'; ?>

<section class="section reveal" style="min-height: 70vh;">
    <h1 class="section-title">Your Cart</h1>
    <div style="display: flex; gap: 2rem; flex-wrap: wrap; max-width: 1000px; margin: 0 auto;">
        
        <div style="flex: 2; min-width: 300px; background: var(--glass-bg); backdrop-filter: blur(15px); border: 1px solid var(--glass-border); padding: 2rem; border-radius: 15px; box-shadow: var(--box-shadow);">
            <h3 style="margin-bottom: 1.5rem;">Cart Items</h3>
            <div id="cart-items-container">
                <!-- Injected via JS -->
            </div>
            <div style="margin-top: 1.5rem; text-align: right; font-size: 1.2rem; font-weight: bold;">
                Total: ₹<span id="cart-total">0.00</span>
            </div>
            <button class="btn" style="background: #ff4757; margin-top: 1rem;" onclick="clearCart()">Clear Cart</button>
        </div>

        <div style="flex: 1; min-width: 300px; background: var(--glass-bg); backdrop-filter: blur(15px); border: 1px solid var(--glass-border); padding: 2rem; border-radius: 15px; box-shadow: var(--box-shadow);">
            <h3 style="margin-bottom: 1.5rem;">Checkout</h3>
            <form id="checkout-form">
                <div class="input-group">
                    <label>Full Name</label>
                    <input type="text" id="cust-name" required style="border: 1px solid #ccc; color: #333;">
                </div>
                <div class="input-group">
                    <label>Phone Number</label>
                    <input type="tel" id="cust-phone" required style="border: 1px solid #ccc; color: #333;">
                </div>
                <div class="input-group">
                    <label>Delivery Address</label>
                    <textarea id="cust-address" rows="3" required style="border: 1px solid #ccc; color: #333;"></textarea>
                </div>
                <style>
                .payment-highlight {
                    background: rgba(255, 255, 255, 0.6);
                    border: 2px solid var(--primary);
                    border-radius: 15px;
                    padding: 1.5rem;
                    box-shadow: 0 0 20px rgba(108, 99, 255, 0.4);
                    margin: 1.5rem 0;
                    animation: pulseBorder 2s infinite;
                }
                @keyframes pulseBorder {
                    0% { box-shadow: 0 0 10px rgba(108, 99, 255, 0.2); }
                    50% { box-shadow: 0 0 25px rgba(108, 99, 255, 0.6); }
                    100% { box-shadow: 0 0 10px rgba(108, 99, 255, 0.2); }
                }
                .payment-tile {
                    cursor: pointer;
                    position: relative;
                    display: block;
                }
                .payment-tile input[type="radio"] {
                    position: absolute;
                    opacity: 0;
                }
                .payment-tile .tile-content {
                    background: white;
                    border: 2px solid transparent;
                    border-radius: 12px;
                    padding: 1rem;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                    gap: 0.5rem;
                    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
                    transition: all 0.3s ease;
                    text-align: center;
                    font-weight: 600;
                    color: #333;
                    height: 100%;
                }
                .payment-tile:hover .tile-content {
                    transform: translateY(-5px);
                    box-shadow: 0 8px 15px rgba(108, 99, 255, 0.2);
                }
                .payment-tile input[type="radio"]:checked + .tile-content {
                    border-color: var(--primary);
                    background: rgba(108, 99, 255, 0.1);
                    box-shadow: 0 0 20px rgba(108, 99, 255, 0.5);
                }
                </style>

                <div class="input-group payment-highlight">
                    <label style="font-size: 1.2rem; font-weight: 700; color: var(--dark); margin-bottom: 1rem; display: block; text-align: center;">Select Payment Mode <span style="color: red;">*</span></label>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        
                        <label class="payment-tile">
                            <input type="radio" name="payment-mode" value="PhonePe" required>
                            <div class="tile-content">
                                <img src="https://download.logo.wine/logo/PhonePe/PhonePe-Logo.wine.png" alt="PhonePe" style="width: 60px; height: 40px; object-fit: contain;">
                                <span>PhonePe</span>
                            </div>
                        </label>

                        <label class="payment-tile">
                            <input type="radio" name="payment-mode" value="Google Pay">
                            <div class="tile-content">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/f2/Google_Pay_Logo.svg/512px-Google_Pay_Logo.svg.png" alt="GPay" style="width: 60px; height: 40px; object-fit: contain;">
                                <span>Google Pay</span>
                            </div>
                        </label>

                        <label class="payment-tile">
                            <input type="radio" name="payment-mode" value="Paytm">
                            <div class="tile-content">
                                <img src="https://download.logo.wine/logo/Paytm/Paytm-Logo.wine.png" alt="Paytm" style="width: 60px; height: 40px; object-fit: contain;">
                                <span>Paytm</span>
                            </div>
                        </label>

                        <label class="payment-tile">
                            <input type="radio" name="payment-mode" value="Cash on Delivery">
                            <div class="tile-content">
                                <i class="fas fa-money-bill-wave" style="font-size: 2rem; color: #2ecc71; height: 40px; display: flex; align-items: center;"></i>
                                <span>Cash on Delivery</span>
                            </div>
                        </label>
                        
                    </div>
                </div>
                <button type="submit" class="btn" style="width: 100%;">Order via WhatsApp</button>
            </form>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const container = document.getElementById('cart-items-container');
    const totalEl = document.getElementById('cart-total');
    let total = 0;

    if (cart.length === 0) {
        container.innerHTML = '<p style="color: #666;">Your cart is empty.</p>';
    } else {
        let html = '<ul style="list-style: none; padding: 0;">';
        cart.forEach((item, index) => {
            const qty = item.quantity || 1;
            const itemTotal = parseFloat(item.price) * qty;
            total += itemTotal;
            html += `
                <li style="display: flex; justify-content: space-between; align-items: center; padding: 1rem 0; border-bottom: 1px solid #eee;">
                    <div style="flex: 2;">${item.title} <span style="color: #888;">(₹${parseFloat(item.price).toFixed(2)})</span></div>
                    <div style="flex: 1; display: flex; align-items: center; gap: 0.5rem; justify-content: center;">
                        <button type="button" onclick="updateQty('${item.productId}', -1)" style="width:28px; height:28px; border-radius:5px; border:1px solid var(--glass-border); background:var(--glass-bg); color:var(--dark); cursor:pointer; font-weight:bold;">-</button>
                        <span style="font-weight: 600; width: 20px; text-align: center;">${qty}</span>
                        <button type="button" onclick="updateQty('${item.productId}', 1)" style="width:28px; height:28px; border-radius:5px; border:1px solid var(--glass-border); background:var(--glass-bg); color:var(--dark); cursor:pointer; font-weight:bold;">+</button>
                    </div>
                    <div style="flex: 1; text-align: right; font-weight: 600;">₹${itemTotal.toFixed(2)}</div>
                </li>`;
        });
        html += '</ul>';
        container.innerHTML = html;
        totalEl.innerText = total.toFixed(2);
    }

    document.getElementById('checkout-form').addEventListener('submit', (e) => {
        e.preventDefault();
        if (cart.length === 0) {
            alert('Your cart is empty!');
            return;
        }

        const name = document.getElementById('cust-name').value;
        const phone = document.getElementById('cust-phone').value;
        const address = document.getElementById('cust-address').value;
        const paymentModeInput = document.querySelector('input[name="payment-mode"]:checked');
        const paymentMode = paymentModeInput ? paymentModeInput.value : 'Not selected';
        
        // Construct WhatsApp Message
        let message = `*New Order from ${name}*%0A%0A`;
        message += `*Items:*%0A`;
        cart.forEach(item => {
            const qty = item.quantity || 1;
            const itemTotal = parseFloat(item.price) * qty;
            message += `- ${qty}x ${item.title} (₹${itemTotal.toFixed(2)})%0A`;
        });
        message += `%0A*Total:* ₹${total.toFixed(2)}%0A`;
        message += `%0A*Payment Mode:* ${paymentMode}%0A`;
        message += `%0A*Delivery Details:*%0APhone: ${phone}%0AAddress: ${address}`;

        // Assigned WhatsApp Number (Replace with the real number)
        const waNumber = '12345678900';
        const waLink = `https://wa.me/${waNumber}?text=${message}`;
        
        // Clear cart and redirect
        localStorage.removeItem('cart');
        window.open(waLink, '_blank');
        window.location.href = 'index.php';
    });
});

window.updateQty = function(productId, change) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const itemIndex = cart.findIndex(item => item.productId === productId);
    if (itemIndex > -1) {
        cart[itemIndex].quantity = (cart[itemIndex].quantity || 1) + change;
        if (cart[itemIndex].quantity <= 0) {
            cart.splice(itemIndex, 1);
        }
        localStorage.setItem('cart', JSON.stringify(cart));
        window.location.reload();
    }
}

function clearCart() {
    localStorage.removeItem('cart');
    window.location.reload();
}
</script>

<?php include 'components/footer.php'; ?>
