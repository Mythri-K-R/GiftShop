document.addEventListener('DOMContentLoaded', () => {
    // Slider Logic
    const slides = document.querySelectorAll('.slide');
    if (slides.length > 0) {
        let currentSlide = 0;

        function nextSlide() {
            slides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
        }

        setInterval(nextSlide, 5000); // 5 seconds automated transition
    }

    // Cart Logic
    const cartCountElement = document.getElementById('cart-count');
    const wishlistCountElement = document.getElementById('wishlist-count');
    
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];

    function updateCounts() {
        if (cartCountElement) {
            const totalItems = cart.reduce((sum, item) => sum + (item.quantity || 1), 0);
            cartCountElement.innerText = totalItems;
        }
        if (wishlistCountElement) wishlistCountElement.innerText = wishlist.length;
    }

    updateCounts();

    window.addToCart = function(productId, title, price) {
        const existingItem = cart.find(item => item.productId === productId);
        if (existingItem) {
            existingItem.quantity = (existingItem.quantity || 1) + 1;
        } else {
            cart.push({ productId, title, price, quantity: 1 });
        }
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCounts();
        window.location.href = 'cart.php';
    }

    window.addToWishlist = function(productId, title, price) {
        const exists = wishlist.find(item => item.productId === productId);
        if (!exists) {
            wishlist.push({ productId, title, price });
            localStorage.setItem('wishlist', JSON.stringify(wishlist));
            updateCounts();
            alert(`${title} added to wishlist!`);
        } else {
            alert(`${title} is already in your wishlist!`);
        }
    }

    // Dynamic A4 PDF Catalogue Generator
    window.generateCataloguePDF = function(products) {
        if (!products || products.length === 0) {
            alert("No products available to generate catalogue.");
            return;
        }

        const loader = document.getElementById('pdf-loader');
        if (loader) loader.classList.add('active');

        // Target printing container workspace
        const printWrapper = document.getElementById('pdf-print-wrapper');
        if (!printWrapper) {
            alert("PDF print workspace is missing on page.");
            if (loader) loader.classList.remove('active');
            return;
        }
        printWrapper.innerHTML = ''; // reset container

        const itemsPerPage = 6;
        const totalPages = Math.ceil(products.length / itemsPerPage);
        const currentDate = new Date().toLocaleDateString('en-US', { 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });

        // Dynamically compile and render A4 blocks
        for (let pageNum = 1; pageNum <= totalPages; pageNum++) {
            const pageContainer = document.createElement('div');
            pageContainer.className = 'pdf-page-container';

            // Top branded header
            const header = document.createElement('div');
            header.className = 'pdf-header';
            header.innerHTML = `
                <div class="pdf-header-logo">RATNA GRAPHIX</div>
                <div class="pdf-header-tag">Official Product Catalogue</div>
            `;
            pageContainer.appendChild(header);

            // 2x3 Grid
            const grid = document.createElement('div');
            grid.className = 'pdf-grid';

            const startIdx = (pageNum - 1) * itemsPerPage;
            const endIdx = Math.min(startIdx + itemsPerPage, products.length);

            for (let i = startIdx; i < endIdx; i++) {
                const p = products[i];
                const card = document.createElement('div');
                card.className = 'pdf-card';

                // Unicode stars representation (guarantees perfect CORS rendering)
                const ratingNum = parseInt(p.rating || 5);
                const starChars = '★'.repeat(ratingNum) + '☆'.repeat(5 - ratingNum);
                
                const priceFormatted = new Intl.NumberFormat('en-IN', {
                    style: 'currency',
                    currency: 'INR',
                    maximumFractionDigits: 2
                }).format(p.price);

                card.innerHTML = `
                    <div class="pdf-card-top">
                        <img class="pdf-card-img" src="${p.image_url}" alt="${p.title}" />
                        <div class="pdf-card-meta">
                            <span class="pdf-card-category">${p.category || 'Product'}</span>
                            <h3 class="pdf-card-title">${p.title}</h3>
                            <div class="pdf-card-stars">${starChars}</div>
                        </div>
                    </div>
                    <div class="pdf-card-bottom">
                        <p class="pdf-card-desc">${p.description || 'No description available for this customized item.'}</p>
                        <div class="pdf-card-price">${priceFormatted}</div>
                    </div>
                `;
                grid.appendChild(card);
            }
            pageContainer.appendChild(grid);

            // Bottom timestamp and page numbering
            const footer = document.createElement('div');
            footer.className = 'pdf-footer';
            footer.innerHTML = `
                <div>Generated: ${currentDate}</div>
                <div>Page ${pageNum} of ${totalPages}</div>
            `;
            pageContainer.appendChild(footer);

            printWrapper.appendChild(pageContainer);
        }

        // Show print container during render so html2pdf can capture dimensions
        printWrapper.style.display = 'block';

        const opt = {
          margin:       0,
          filename:     'Ratna_Graphix_Catalogue.pdf',
          image:        { type: 'jpeg', quality: 0.98 },
          html2canvas:  { scale: 2, useCORS: true, logging: false },
          jsPDF:        { unit: 'px', format: [794, 1122], orientation: 'portrait' }
        };

        if (typeof html2pdf !== 'undefined') {
            html2pdf().set(opt).from(printWrapper).save().then(() => {
                printWrapper.style.display = 'none';
                if (loader) loader.classList.remove('active');
            }).catch(err => {
                console.error(err);
                alert("An error occurred while compiling PDF.");
                printWrapper.style.display = 'none';
                if (loader) loader.classList.remove('active');
            });
        } else {
            alert("html2pdf library is not loaded.");
            printWrapper.style.display = 'none';
            if (loader) loader.classList.remove('active');
        }
    };

    const generatePdfBtn = document.getElementById('generate-pdf');
    if (generatePdfBtn) {
        generatePdfBtn.addEventListener('click', () => {
            if (window.catalogueProducts) {
                window.generateCataloguePDF(window.catalogueProducts);
            } else {
                alert("Catalogue items are not loaded.");
            }
        });
    }
    // Glitter Effect on Mouse Move
    document.addEventListener('mousemove', function(e) {
        if (Math.random() > 0.4) return; // Optimize performance
        const glitter = document.createElement('div');
        glitter.className = 'glitter';
        glitter.style.left = e.clientX + 'px';
        glitter.style.top = e.clientY + 'px';
        
        // Random drift direction
        const tx = (Math.random() - 0.5) * 60 + 'px';
        const ty = (Math.random() - 0.5) * 60 + 'px';
        glitter.style.setProperty('--tx', tx);
        glitter.style.setProperty('--ty', ty);
        
        // Random vibrant color
        const colors = ['#6C63FF', '#FF6584', '#FFD700', '#00FFFF', '#FF00FF'];
        const color = colors[Math.floor(Math.random() * colors.length)];
        glitter.style.backgroundColor = color;
        glitter.style.boxShadow = `0 0 8px ${color}, 0 0 15px ${color}`;

        document.body.appendChild(glitter);
        
        setTimeout(() => {
            glitter.remove();
        }, 800);
    });
});
