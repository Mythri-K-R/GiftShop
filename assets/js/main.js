/* ============================================================
   Ratna Graphix Gift Shop — Main JavaScript
   ============================================================ */
'use strict';

// ── Utilities ──────────────────────────────────────────────
const $ = id => document.getElementById(id);
const $$ = sel => document.querySelectorAll(sel);
const on = (el, ev, fn, opts) => el && el.addEventListener(ev, fn, opts);
const off = (el, ev, fn) => el && el.removeEventListener(ev, fn);

// ── Cart (localStorage) ────────────────────────────────────
const Cart = {
  key: 'rg_cart',
  get() { try { return JSON.parse(localStorage.getItem(this.key) || '[]'); } catch { return []; } },
  save(items) { localStorage.setItem(this.key, JSON.stringify(items)); this.updateBadge(); },
  add(product) {
    const items = this.get();
    const idx = items.findIndex(i => i.id === product.id);
    if (idx >= 0) items[idx].qty = (items[idx].qty || 1) + 1;
    else items.push({ ...product, qty: 1 });
    this.save(items);
    toast('Added to cart!', 'success', 'bi-cart-check');
    animateBadge('cart-badge');
  },
  remove(id) {
    this.save(this.get().filter(i => i.id !== id));
  },
  update(id, qty) {
    const items = this.get();
    const idx = items.findIndex(i => i.id === id);
    if (idx >= 0) { if (qty <= 0) items.splice(idx, 1); else items[idx].qty = qty; }
    this.save(items);
  },
  clear() { localStorage.removeItem(this.key); this.updateBadge(); },
  count() { return this.get().reduce((s, i) => s + (i.qty || 1), 0); },
  total() { return this.get().reduce((s, i) => s + ((i.price || 0) * (i.qty || 1)), 0); },
  updateBadge() {
    $$('.cart-badge').forEach(el => {
      const c = this.count();
      el.textContent = c > 0 ? (c > 99 ? '99+' : c) : '';
      el.style.display = c > 0 ? 'flex' : 'none';
    });
  }
};

// ── Wishlist (localStorage) ────────────────────────────────
const Wishlist = {
  key: 'rg_wishlist',
  get() { try { return JSON.parse(localStorage.getItem(this.key) || '[]'); } catch { return []; } },
  save(items) { localStorage.setItem(this.key, JSON.stringify(items)); this.updateBadge(); },
  toggle(product) {
    const items = this.get();
    const idx = items.findIndex(i => i.id === product.id);
    if (idx >= 0) {
      items.splice(idx, 1);
      toast('Removed from wishlist', 'info', 'bi-heart');
    } else {
      items.push(product);
      toast('Added to wishlist!', 'success', 'bi-heart-fill');
    }
    this.save(items);
    return idx < 0;
  },
  has(id) { return this.get().some(i => i.id === id); },
  count() { return this.get().length; },
  updateBadge() {
    $$('.wishlist-badge').forEach(el => {
      const c = this.count();
      el.textContent = c > 0 ? c : '';
      el.style.display = c > 0 ? 'flex' : 'none';
    });
  }
};

// ── Toast notifications ────────────────────────────────────
function toast(msg, type = 'info', icon = 'bi-info-circle', duration = 2800) {
  let wrap = document.querySelector('.toast-wrap');
  if (!wrap) { wrap = document.createElement('div'); wrap.className = 'toast-wrap'; document.body.appendChild(wrap); }
  const el = document.createElement('div');
  el.className = `toast-msg ${type}`;
  el.innerHTML = `<i class="bi ${icon}"></i><span>${msg}</span>`;
  wrap.prepend(el);
  setTimeout(() => { el.style.opacity = '0'; el.style.transform = 'translateY(-8px)'; el.style.transition = 'all .3s ease'; setTimeout(() => el.remove(), 300); }, duration);
}

function animateBadge(cls) {
  $$('.' + cls).forEach(el => {
    el.style.transform = 'scale(1.5)';
    setTimeout(() => el.style.transform = '', 250);
  });
}

// ── Header scroll effect ───────────────────────────────────
function initHeaderScroll() {
  const header = document.querySelector('.site-header');
  if (!header) return;
  const onScroll = () => header.classList.toggle('scrolled', window.scrollY > 50);
  on(window, 'scroll', onScroll, { passive: true });
  onScroll();
}

// ── Hero Slider ────────────────────────────────────────────
function initHeroSlider() {
  const slider = document.querySelector('.hero-slider');
  if (!slider) return;
  const track  = slider.querySelector('.hero-slides-track');
  const slides = slider.querySelectorAll('.hero-slide');
  const dotsWrap = slider.querySelector('.hero-dots');
  if (!slides.length) return;

  let current = 0;
  let timer;
  const total = slides.length;

  // Create dots
  if (dotsWrap) {
    slides.forEach((_, i) => {
      const d = document.createElement('button');
      d.className = 'hero-dot' + (i === 0 ? ' active' : '');
      d.setAttribute('aria-label', `Slide ${i+1}`);
      on(d, 'click', () => goTo(i));
      dotsWrap.appendChild(d);
    });
  }

  function goTo(idx) {
    current = ((idx % total) + total) % total;
    if (track) track.style.transform = `translateX(-${current * 100}%)`;
    slides.forEach((s, i) => s.classList.toggle('active', i === current));
    dotsWrap && dotsWrap.querySelectorAll('.hero-dot').forEach((d, i) => d.classList.toggle('active', i === current));
    resetTimer();
  }

  goTo(0);

  function nextSlide() { goTo(current + 1); }

  function resetTimer() { clearInterval(timer); timer = setInterval(nextSlide, 5000); }

  const prevBtn = slider.querySelector('.hero-prev');
  const nextBtn = slider.querySelector('.hero-next');
  on(prevBtn, 'click', () => goTo(current - 1));
  on(nextBtn, 'click', () => { goTo(current + 1); });

  // Touch/swipe
  let touchStart = 0;
  on(slider, 'touchstart', e => { touchStart = e.touches[0].clientX; }, { passive: true });
  on(slider, 'touchend', e => {
    const diff = touchStart - e.changedTouches[0].clientX;
    if (Math.abs(diff) > 50) diff > 0 ? goTo(current + 1) : goTo(current - 1);
  }, { passive: true });

  resetTimer();
}

// ── Horizontal product slider ──────────────────────────────
function initProductSliders() {
  $$('.products-slider-wrap').forEach(wrap => {
    const slider = wrap.querySelector('.products-slider');
    const prevBtn = wrap.querySelector('.slider-prev');
    const nextBtn = wrap.querySelector('.slider-next');
    if (!slider) return;
    const scrollBy = 240;
    on(prevBtn, 'click', () => slider.scrollBy({ left: -scrollBy * 2, behavior: 'smooth' }));
    on(nextBtn, 'click', () => slider.scrollBy({ left:  scrollBy * 2, behavior: 'smooth' }));
  });
}

// ── AJAX Search ───────────────────────────────────────────
function initSearch() {
  const searchInputs = $$('.search-input');
  searchInputs.forEach(input => {
    const dropdown = input.closest('.header-search')?.querySelector('.search-dropdown');
    if (!dropdown) return;
    let timeout;
    on(input, 'input', () => {
      clearTimeout(timeout);
      const q = input.value.trim();
      if (q.length < 2) { dropdown.classList.remove('show'); return; }
      timeout = setTimeout(() => doSearch(q, dropdown), 300);
    });
    on(document, 'click', e => {
      if (!input.closest('.header-search').contains(e.target)) dropdown.classList.remove('show');
    });
    on(input, 'keydown', e => {
      if (e.key === 'Enter' && input.value.trim()) {
        window.location.href = `products.php?q=${encodeURIComponent(input.value.trim())}`;
      }
    });
  });
}

async function doSearch(q, dropdown) {
  try {
    const res = await fetch(`api/search.php?q=${encodeURIComponent(q)}`);
    const data = await res.json();
    renderSearchResults(data, dropdown, q);
  } catch { dropdown.classList.remove('show'); }
}

function renderSearchResults(products, dropdown, q) {
  if (!products.length) {
    dropdown.innerHTML = `<div class="p-3 text-center text-muted" style="font-size:.88rem">No products found for "<strong>${q}</strong>"</div>`;
    dropdown.classList.add('show');
    return;
  }
  dropdown.innerHTML = products.slice(0, 6).map(p =>
    `<a href="product.php?slug=${p.slug}" class="search-result-item">
      <img src="${p.thumbnail || ''}" alt="${p.name}" loading="lazy">
      <div>
        <div style="font-size:.88rem;font-weight:600;color:#1F2937">${p.name}</div>
        <div style="font-size:.78rem;color:#6B7280">${p.category_name} · ${p.code}</div>
        <div style="font-size:.82rem;font-weight:700;color:#7C3AED">₹${Number(p.price).toLocaleString()}</div>
      </div>
    </a>`
  ).join('') +
  (products.length > 0 ? `<a href="products.php?q=${encodeURIComponent(q)}" class="d-block text-center py-2" style="font-size:.83rem;color:#7C3AED;border-top:1px solid #E5E7EB">View all results →</a>` : '');
  dropdown.classList.add('show');
}

// ── Add to Cart (from product card buttons) ────────────────
function initAddToCart() {
  on(document, 'click', e => {
    const btn = e.target.closest('[data-add-cart]');
    if (!btn) return;
    e.preventDefault();
    const product = {
      id:    parseInt(btn.dataset.id),
      slug:  btn.dataset.slug || '',
      name:  btn.dataset.name || '',
      price: parseFloat(btn.dataset.price) || 0,
      image: btn.dataset.image || '',
      code:  btn.dataset.code || '',
    };
    Cart.add(product);
    btn.classList.add('btn-success');
    btn.innerHTML = '<i class="bi bi-check-lg"></i> Added';
    setTimeout(() => {
      btn.classList.remove('btn-success');
      btn.innerHTML = '<i class="bi bi-cart-plus"></i> Add to Cart';
    }, 1800);
  });
}

// ── Wishlist toggle ────────────────────────────────────────
function initWishlist() {
  on(document, 'click', e => {
    const btn = e.target.closest('[data-wishlist]');
    if (!btn) return;
    e.preventDefault();
    const product = {
      id:    parseInt(btn.dataset.id),
      slug:  btn.dataset.slug || '',
      name:  btn.dataset.name || '',
      price: parseFloat(btn.dataset.price) || 0,
      image: btn.dataset.image || '',
      code:  btn.dataset.code || '',
    };
    const added = Wishlist.toggle(product);
    const icon = btn.querySelector('i') || btn;
    icon.className = added ? 'bi bi-heart-fill' : 'bi bi-heart';
    btn.classList.toggle('wishlisted', added);
    btn.classList.add('heartbeat');
    setTimeout(() => btn.classList.remove('heartbeat'), 600);
  });

  // Mark already wishlisted products
  const items = Wishlist.get();
  $$('[data-wishlist]').forEach(btn => {
    const id = parseInt(btn.dataset.id);
    if (items.some(i => i.id === id)) {
      btn.classList.add('wishlisted');
      const icon = btn.querySelector('i') || btn;
      if (icon.className.includes('bi-heart')) icon.className = icon.className.replace('bi-heart', 'bi-heart-fill');
    }
  });
}

// ── Scroll to top ──────────────────────────────────────────
function initScrollTop() {
  const btn = document.querySelector('.scroll-top-btn');
  if (!btn) return;
  on(window, 'scroll', () => btn.classList.toggle('show', window.scrollY > 300), { passive: true });
  on(btn, 'click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
}

// ── Lazy load images ───────────────────────────────────────
function initLazyLoad() {
  if ('IntersectionObserver' in window) {
    const obs = new IntersectionObserver((entries, o) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const img = entry.target;
          if (img.dataset.src) { img.src = img.dataset.src; img.classList.add('loaded'); }
          o.unobserve(img);
        }
      });
    }, { rootMargin: '200px' });
    $$('img.lazy').forEach(img => obs.observe(img));
  } else {
    $$('img.lazy').forEach(img => { if (img.dataset.src) { img.src = img.dataset.src; img.classList.add('loaded'); } });
  }
}

// ── Cart page ──────────────────────────────────────────────
function initCartPage() {
  if (!document.querySelector('.cart-page')) return;
  renderCartPage();
}

function renderCartPage() {
  const container = document.querySelector('.cart-items-container');
  const summaryEl = document.querySelector('.cart-summary-values');
  if (!container) return;
  const items = Cart.get();
  if (!items.length) {
    container.innerHTML = `<div class="empty-state"><div class="empty-state-icon"><i class="bi bi-cart-x"></i></div><h3>Your cart is empty</h3><p>Browse products and add items to your cart.</p><a href="products.php" class="btn-grad mt-3">Shop Now</a></div>`;
    return;
  }
  container.innerHTML = items.map(item =>
    `<div class="cart-item" data-cart-id="${item.id}">
      <img src="${item.image || 'https://placehold.co/80x80/f3e8ff/7c3aed?text=Gift'}" alt="${item.name}" class="cart-item-img">
      <div class="flex-fill">
        <div class="fw-bold" style="font-size:.95rem">${item.name}</div>
        <div style="font-size:.78rem;color:#6B7280;font-family:monospace">${item.code}</div>
        <div style="font-size:1rem;font-weight:700;color:#7C3AED;margin:.4rem 0">₹${Number(item.price).toLocaleString()}</div>
        <div class="d-flex align-items-center gap-2 mt-2">
          <div class="cart-qty-control">
            <button onclick="Cart.update(${item.id}, ${(item.qty||1)-1}); renderCartPage()">−</button>
            <input type="number" value="${item.qty||1}" min="1" max="99" onchange="Cart.update(${item.id},+this.value);renderCartPage()">
            <button onclick="Cart.update(${item.id}, ${(item.qty||1)+1}); renderCartPage()">+</button>
          </div>
          <button class="btn btn-sm text-danger" onclick="Cart.remove(${item.id});renderCartPage()"><i class="bi bi-trash"></i></button>
        </div>
      </div>
      <div class="fw-bold text-end" style="min-width:70px;color:#1F2937">₹${(item.price*(item.qty||1)).toLocaleString()}</div>
    </div>`
  ).join('');

  const subtotal = Cart.total();
  if (summaryEl) summaryEl.innerHTML = `
    <div class="d-flex justify-content-between mb-2"><span>Subtotal (${Cart.count()} items)</span><strong>₹${subtotal.toLocaleString()}</strong></div>
    <div class="d-flex justify-content-between mb-2 text-success"><span>Shipping</span><span>Free</span></div>
    <hr><div class="d-flex justify-content-between"><strong>Total</strong><strong style="font-size:1.2rem;color:#7C3AED">₹${subtotal.toLocaleString()}</strong></div>`;
}

// ── Wishlist page ──────────────────────────────────────────
function initWishlistPage() {
  if (!document.querySelector('.wishlist-page')) return;
  const container = document.querySelector('.wishlist-items-container');
  if (!container) return;
  const items = Wishlist.get();
  if (!items.length) {
    container.innerHTML = `<div class="col-12"><div class="empty-state"><div class="empty-state-icon"><i class="bi bi-heart"></i></div><h3>Your wishlist is empty</h3><p>Save products you love for later.</p><a href="products.php" class="btn-grad mt-3">Explore Products</a></div></div>`;
    return;
  }
  container.innerHTML = items.map(item =>
    `<div class="col-6 col-md-4 col-lg-3">
      <div class="product-card">
        <div class="product-card-img"><a href="product.php?slug=${item.slug}"><img src="${item.image||'https://placehold.co/400x300/f3e8ff/7c3aed?text=Gift'}" alt="${item.name}" loading="lazy"></a></div>
        <div class="product-card-body">
          <div class="product-name"><a href="product.php?slug=${item.slug}" class="text-dark text-decoration-none">${item.name}</a></div>
          <div class="product-price-row mt-auto"><span class="product-price">₹${Number(item.price).toLocaleString()}</span></div>
        </div>
        <div class="product-card-footer">
          <button class="btn btn-add-cart" data-add-cart data-id="${item.id}" data-slug="${item.slug}" data-name="${item.name}" data-price="${item.price}" data-image="${item.image}" data-code="${item.code||''}"><i class="bi bi-cart-plus"></i> Cart</button>
          <button class="btn btn-view text-danger" onclick="Wishlist.toggle({id:${item.id}});initWishlistPage()"><i class="bi bi-trash"></i></button>
        </div>
      </div>
    </div>`
  ).join('');
}

// ── WhatsApp cart send ─────────────────────────────────────
function sendCartWhatsApp() {
  const name    = (document.getElementById('wa-name')?.value || '').trim();
  const phone   = (document.getElementById('wa-phone')?.value || '').trim();
  const remarks = (document.getElementById('wa-remarks')?.value || '').trim();
  const items   = Cart.get();
  if (!items.length) { toast('Your cart is empty!', 'error', 'bi-exclamation-circle'); return; }
  if (!name)  { toast('Please enter your name', 'error', 'bi-exclamation-circle'); return; }
  if (!phone) { toast('Please enter your phone number', 'error', 'bi-exclamation-circle'); return; }

  const productLines = items.map(i =>
    `• ${i.name} (${i.code||'N/A'}) × ${i.qty||1} = ₹${((i.price||0)*(i.qty||1)).toLocaleString()}`
  ).join('\n');

  const message =
`Hello Ratna Graphix! 🎁

I would like to book the following:

👤 *Customer Details*
Name: ${name}
Phone: ${phone}

🛒 *Booked Items*
${productLines}

💰 *Total: ₹${Cart.total().toLocaleString()}*

📝 Remarks: ${remarks || 'None'}

I will collect from your store. Please confirm my booking. Thank you!`;

  const waNum = document.querySelector('meta[name="wa-number"]')?.content || '919876543210';
  window.open(`https://wa.me/${waNum}?text=${encodeURIComponent(message)}`, '_blank');

  // Log to server
  fetch('api/cart.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ name, phone, remarks, items })
  }).catch(() => {});
}

// ── Product detail page gallery ────────────────────────────
function initProductGallery() {
  const thumbs = $$('.product-thumb');
  const mainImg = document.querySelector('.product-main-img img');
  if (!thumbs.length || !mainImg) return;
  thumbs.forEach(thumb => {
    on(thumb, 'click', () => {
      thumbs.forEach(t => t.classList.remove('active'));
      thumb.classList.add('active');
      mainImg.src = thumb.querySelector('img')?.src || mainImg.src;
    });
  });
}

// ── Init all ───────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  Cart.updateBadge();
  Wishlist.updateBadge();
  initHeaderScroll();
  initHeroSlider();
  initProductSliders();
  initSearch();
  initAddToCart();
  initWishlist();
  initScrollTop();
  initLazyLoad();
  initCartPage();
  initWishlistPage();
  initProductGallery();
});

// Expose for inline handlers
window.Cart = Cart;
window.Wishlist = Wishlist;
window.toast = toast;
window.renderCartPage = renderCartPage;
window.sendCartWhatsApp = sendCartWhatsApp;
