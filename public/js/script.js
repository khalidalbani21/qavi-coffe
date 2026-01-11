// Menu Tabs Functionality
document.addEventListener('DOMContentLoaded', function() {
    // Menu Tabs
    const tabBtns = document.querySelectorAll('.tab-btn');
    const boxContainers = document.querySelectorAll('.box-container');
    
    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Remove active class from all buttons
            tabBtns.forEach(b => b.classList.remove('active'));
            // Add active class to clicked button
            btn.classList.add('active');
            
            // Get category
            const category = btn.getAttribute('data-category');
            
            // Hide all box containers
            boxContainers.forEach(container => {
                container.style.display = 'none';
            });
            
            // Show selected category
            const selectedContainer = document.querySelector(`.box-container[data-category="${category}"]`);
            if (selectedContainer) {
                selectedContainer.style.display = 'block';
            }
        });
    });

    // Mobile Menu Toggle (scope to header & use data-bs-target)
    const menuBtn = document.getElementById('menu-btn');
    if (menuBtn) {
        const header = menuBtn.closest('.header');
        const navbar = header ? header.querySelector('.navbar-collapse') : document.querySelector('.navbar-collapse');
        menuBtn.addEventListener('click', () => {
            if (navbar) navbar.classList.toggle('active');
        });
    }

    // Support all navbar-toggler buttons (use data-bs-target when available)
    document.querySelectorAll('.navbar-toggler').forEach(btn => {
        btn.addEventListener('click', function () {
            const targetSelector = this.getAttribute('data-bs-target') || this.dataset.bsTarget || '#navbarNav';
            let nav = document.querySelector(targetSelector);
            if (!nav) {
                const header = this.closest('.header');
                nav = header ? header.querySelector('.navbar-collapse') : null;
            }
            if (nav) nav.classList.toggle('active');
        });
    });

    // --- START: Universal navbar toggler (Bootstrap + custom fallback) ---
    document.querySelectorAll('.navbar-toggler').forEach(btn => {
        btn.addEventListener('click', function (e) {
            // prefer data-bs-target (Bootstrap)
            const targetSelector = this.getAttribute('data-bs-target') || this.getAttribute('data-target') || ('#' + (this.getAttribute('aria-controls') || 'navbarNav'));
            const target = document.querySelector(targetSelector);
            if (!target) return;
            
            // If Bootstrap is present it will handle .show automatically; provide fallback toggle
            if (!target.classList.contains('show')) {
                target.classList.add('show', 'active');
                this.setAttribute('aria-expanded', 'true');
            } else {
                target.classList.remove('show', 'active');
                this.setAttribute('aria-expanded', 'false');
            }
        });
    });
    // --- END: Universal navbar toggler ---

    // Review Form Submission - HAPUS ALERT
    const reviewForm = document.getElementById('review-form');
    if (reviewForm) {
        reviewForm.addEventListener('submit', function(e) {
            // Biarkan form submit tanpa alert
            return true;
        });
    }

    // Load reviews on page load
    loadReviews();

    const showMoreBtn = document.getElementById('showMoreBtn');
    
    if (showMoreBtn) {
        showMoreBtn.addEventListener('click', function() {
            const hiddenReviews = document.querySelectorAll('.review-item.hidden-review');
            
            hiddenReviews.forEach(review => {
                review.classList.add('show');
            });
            
            showMoreBtn.classList.add('collapsed');
        });
    }

    // Auto-close alerts after 5 seconds
    const successAlert = document.getElementById('successAlert');
    const errorAlert = document.getElementById('errorAlert');

    if (successAlert) {
        setTimeout(function() {
            successAlert.style.display = 'none';
            // Bersihkan URL dari parameter success
            window.history.replaceState({}, document.title, window.location.pathname);
        }, 3000);
    }

    if (errorAlert) {
        setTimeout(function() {
            errorAlert.style.display = 'none';
            // Bersihkan URL dari parameter error
            window.history.replaceState({}, document.title, window.location.pathname);
        }, 5000);
    }

    // =========== RATING STARS FUNCTIONALITY ===========
    const ratingStars = document.querySelectorAll('.rating-stars label');
    const ratingInputs = document.querySelectorAll('.rating-stars input[type="radio"]');
    
    if (ratingStars.length > 0) {
        // Initialize stars - set default color
        ratingStars.forEach(star => {
            star.style.color = '#ccc';
        });
        
        // Check if there's a previously selected rating
        const checkedRating = document.querySelector('.rating-stars input[type="radio"]:checked');
        if (checkedRating) {
            highlightRatingStars(checkedRating.value);
        }
        
        // Add event listeners to stars
        ratingStars.forEach(star => {
            star.addEventListener('mouseenter', function() {
                const ratingValue = this.getAttribute('for').split('-')[1];
                highlightRatingStars(ratingValue);
            });
            
            star.addEventListener('mouseleave', function() {
                const checkedInput = document.querySelector('.rating-stars input[type="radio"]:checked');
                if (checkedInput) {
                    highlightRatingStars(checkedInput.value);
                } else {
                    resetRatingStars();
                }
            });
            
            star.addEventListener('click', function() {
                const ratingValue = this.getAttribute('for').split('-')[1];
                highlightRatingStars(ratingValue);
            });
        });
        
        // Add event listeners to radio inputs
        ratingInputs.forEach(input => {
            input.addEventListener('change', function() {
                highlightRatingStars(this.value);
            });
        });
    }
    
    // Function to highlight rating stars
    function highlightRatingStars(value) {
        ratingStars.forEach(star => {
            const starValue = star.getAttribute('for').split('-')[1];
            if (starValue <= value) {
                star.style.color = '#ffc107';
                star.querySelector('i').className = 'fas fa-star';
            } else {
                star.style.color = '#ccc';
                star.querySelector('i').className = 'fas fa-star';
            }
        });
    }
    
    // Function to reset rating stars
    function resetRatingStars() {
        ratingStars.forEach(star => {
            star.style.color = '#ccc';
            star.querySelector('i').className = 'fas fa-star';
        });
    }
    // =========== END RATING STARS FUNCTIONALITY ===========

    // =========== ADD TO CART FUNCTIONALITY ===========
    const cartCount = document.getElementById('cart-count');
    const addToCartButtons = document.querySelectorAll('.add-to-cart');

    // update displayed price when variant changes and attach variant data to button
    document.querySelectorAll('.variant-select').forEach(select => {
        select.addEventListener('change', function () {
            const opt = this.selectedOptions[0];
            const price = parseInt(opt.dataset.price) || 0;
            const variantName = opt.dataset.variantName || '';
            const box = this.closest('.box');
            if (box) {
                const priceEl = box.querySelector('.price-number');
                if (priceEl) priceEl.textContent = price.toLocaleString('id-ID');
                const btn = box.querySelector('.add-to-cart');
                if (btn) {
                    btn.dataset.price = price;
                    btn.dataset.variantId = this.value || '';
                    btn.dataset.variantName = variantName;
                }
            }
        });
    });

    // initialize selects so price/button are correct on page load
    document.querySelectorAll('.variant-select').forEach(select => select.dispatchEvent(new Event('change')));

    // format all existing price-number badges consistently
    document.querySelectorAll('.price-number').forEach(el => {
        const digits = el.textContent.replace(/[^\d]/g, '');
        const num = parseInt(digits, 10);
        if (!isNaN(num)) el.textContent = num.toLocaleString('id-ID');
    });

    addToCartButtons.forEach(button => {
        button.addEventListener('click', function () {
            const productId = this.dataset.productId || this.dataset.id;
            const name = this.dataset.name;
            let variantId = this.dataset.variantId || null;
            let variantName = this.dataset.variantName || '';
            let price = parseInt(this.dataset.price) || 0;
            const image = this.dataset.image || '';

            // fallback to select in same box
            const box = this.closest('.box');
            if (box) {
                const sel = box.querySelector('.variant-select');
                if (sel) {
                    const opt = sel.selectedOptions[0];
                    price = parseInt(opt?.dataset?.price) || price;
                    variantId = opt?.value || variantId;
                    variantName = opt?.dataset?.variantName || variantName;
                }
            }

            // Start fly-to-cart animation (if image exists)
            const img = box ? box.querySelector('img') : null;
            if (img) animateToCart(img);

            // UPDATE: Gunakan endpoint Laravel (satu handler saja)
            fetch('/cart/add', {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ 
                    product_id: productId, 
                    name: name, 
                    price: price, 
                    variant_id: variantId, 
                    variant_name: variantName,
                    image: image
                }),
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (cartCount) cartCount.textContent = data.cart_count;
                    console.log('Produk ditambahkan ke keranjang');
                } else {
                    console.warn('Add to cart failed');
                }
            })
            .catch(error => {
                console.error('Add to cart error:', error);
            });
        });
    });

    // Fly-to-cart helper
    function animateToCart(imageEl) {
        const cartIcon = document.querySelector('a[href="/cart"] .fa-shopping-cart') || document.querySelector('.fa-shopping-cart');
        if (!imageEl || !cartIcon) return;

        const imgRect = imageEl.getBoundingClientRect();
        const cartRect = cartIcon.getBoundingClientRect();

        const clone = imageEl.cloneNode(true);
        clone.classList.add('fly-image');
        clone.style.position = 'fixed';
        clone.style.left = `${imgRect.left}px`;
        clone.style.top = `${imgRect.top}px`;
        clone.style.width = `${imgRect.width}px`;
        clone.style.height = `${imgRect.height}px`;
        clone.style.zIndex = 9999;
        clone.style.pointerEvents = 'none';
        clone.setAttribute('aria-hidden', 'true');
        document.body.appendChild(clone);

        // trigger transition
        requestAnimationFrame(() => {
            const translateX = (cartRect.left + cartRect.width / 2) - (imgRect.left + imgRect.width / 2);
            const translateY = (cartRect.top + cartRect.height / 2) - (imgRect.top + imgRect.height / 2);
            clone.style.transform = `translate(${translateX}px, ${translateY}px) scale(0.18) rotate(15deg)`;
            clone.style.opacity = '0.35';
        });

        clone.addEventListener('transitionend', () => {
            clone.remove();
            // small cart icon pulse (visual feedback)
            cartIcon.classList.add('animate__animated', 'animate__tada');
            setTimeout(() => cartIcon.classList.remove('animate__animated', 'animate__tada'), 700);
        }, { once: true });
    }

    // =========== END ADD TO CART FUNCTIONALITY ===========

    const removeFromCartButtons = document.querySelectorAll('.remove-from-cart');

    removeFromCartButtons.forEach(button => {
        button.addEventListener('click', function () {
            // Skip generic handler on the cart page — cart page has its own handlers
            if (isCartPage()) return;

            const id = this.dataset.id;

            // UPDATE: Gunakan endpoint Laravel
            fetch('/cart/remove', {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ id }),
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update jumlah item di cart
                    cartCount.textContent = data.cart_count;

                    // Hapus baris produk dari tabel
                    this.closest('tr').remove();

                    // Tampilkan pesan jika keranjang kosong
                    if (data.cart_count === 0) {
                        document.querySelector('table').remove();
                        document.querySelector('.text-end').innerHTML = '<p class="text-center">Keranjang kosong.</p>';
                    }
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });
    });
    // =========== END ADD TO CART FUNCTIONALITY ===========
});

// Helper to detect cart page
function isCartPage() {
    return document.getElementById('total-price') !== null;
}

// Function to load reviews
function loadReviews() {
    // UPDATE: Gunakan endpoint Laravel
    fetch('/review/get')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayReviews(data.reviews);
            }
        })
        .catch(error => {
            console.error('Error loading reviews:', error);
        });
}

// Function to display reviews
function displayReviews(reviews) {
    const reviewContainer = document.getElementById('review-container');
    if (!reviewContainer) return;

    reviewContainer.innerHTML = '';

    reviews.forEach(review => {
        const reviewHTML = `
            <div class="col-md-4">
                <div class="box">
                    <p>"${review.review_text}"</p>
                    <h3>${review.user_name}</h3>
                    <div class="stars">
                        ${Array.from({ length: 5 }, (_, i) => 
                            i < review.rating 
                                ? '<i class="fas fa-star text-warning"></i>' 
                                : '<i class="far fa-star text-warning"></i>'
                        ).join('')}
                    </div>
                </div>
            </div>
        `;
        reviewContainer.innerHTML += reviewHTML;
    });
}

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Header scroll effect (guard jika header tidak ada)
window.addEventListener('scroll', function() {
    const header = document.querySelector('.header');
    if (!header) return; // <<-- tambahkan ini
    if (window.scrollY > 100) {
        header.style.background = 'rgba(255, 255, 255, 0.95)';
        header.style.backdropFilter = 'blur(10px)';
    } else {
        header.style.background = '#fff';
        header.style.backdropFilter = 'none';
    }
});

// avoid running generic remove handler on cart page
document.addEventListener('DOMContentLoaded', function () {
    const cartCount = document.getElementById('cart-count');
    const removeFromCartButtons = document.querySelectorAll('.remove-from-cart');

    removeFromCartButtons.forEach(button => {
        button.addEventListener('click', function () {
            if (isCartPage()) return;

            const id = this.dataset.id;

            // UPDATE: Gunakan endpoint Laravel
            fetch('/cart/remove', {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ id }),
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update jumlah item di cart
                        cartCount.textContent = data.cart_count;

                        // Hapus baris produk dari tabel
                        this.closest('tr').remove();

                        // Tampilkan pesan jika keranjang kosong
                        if (data.cart_count === 0) {
                            document.querySelector('table').remove();
                            document.querySelector('.text-end').innerHTML = '<p class="text-center">Keranjang kosong.</p>';
                        }
                    } else {
                        alert(data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        });
    });
});

// Cart page specific behavior
function initCartPage() {
    function formatRupiah(angka) {
        return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function updateTotal() {
        let total = 0;
        document.querySelectorAll('[id^="subtotal-"]').forEach(element => {
            const subtotalText = element.textContent.replace('Rp ', '').replace(/\./g, '');
            total += parseInt(subtotalText) || 0;
        });
        const totalEl = document.getElementById('total-price');
        if (totalEl) totalEl.textContent = 'Rp ' + formatRupiah(total);

        // Update cart count in session
        const cartInputs = document.querySelectorAll('.qty-input');
        let count = 0;
        cartInputs.forEach(input => { count += parseInt(input.value) || 0; });

        // UPDATE: Gunakan endpoint Laravel
        fetch('/cart/update-quantity', {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ count: count })
        }).catch(err => console.error('Update cart count failed', err));
    }

    function updateSubtotal(id, quantity, price) {
        // UPDATE: Gunakan endpoint Laravel
        fetch('/cart/update-quantity', {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ id: id, quantity: quantity })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const subtotalEl = document.getElementById('subtotal-' + id);
                if (subtotalEl) subtotalEl.textContent = 'Rp ' + formatRupiah(data.subtotal);

                const totalEl = document.getElementById('total-price');
                if (totalEl) totalEl.textContent = 'Rp ' + formatRupiah(data.cart_total);

                const cartCountEl = document.getElementById('cart-count');
                if (cartCountEl) cartCountEl.textContent = data.cart_count;
            } else {
                alert(data.message || 'Gagal memperbarui quantity');
            }
        })
        .catch(err => console.error('Update quantity failed', err));
    }

    // attach handlers (guard with data attribute to prevent duplicates)
    document.querySelectorAll('.remove-from-cart').forEach(button => {
        if (button.dataset.cartListener === 'true') return;
        button.dataset.cartListener = 'true';
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            if (!id) return;
            // langsung kirim request hapus tanpa konfirmasi
            // UPDATE: Gunakan endpoint Laravel
            fetch('/cart/remove', {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const row = document.getElementById('cart-item-' + id);
                    if (row) row.remove();
                    updateTotal();
                    if (document.querySelectorAll('tbody tr').length === 0) location.reload();
                } else {
                    console.warn('Gagal menghapus item:', data.message);
                }
            })
            .catch(error => { console.error('Error:', error); alert('Terjadi kesalahan saat menghapus item'); });
        });
    });

    document.querySelectorAll('.increase-qty').forEach(button => {
        if (button.dataset.cartListener === 'true') return;
        button.dataset.cartListener = 'true';
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            const price = parseInt(this.dataset.price) || 0;
            const input = document.querySelector(`.qty-input[data-id="${id}"]`);
            if (!input) return;
            let quantity = parseInt(input.value) + 1;
            input.value = quantity;
            updateSubtotal(id, quantity, price);
        });
    });

    document.querySelectorAll('.decrease-qty').forEach(button => {
        if (button.dataset.cartListener === 'true') return;
        button.dataset.cartListener = 'true';
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            const price = parseInt(this.dataset.price) || 0;
            const input = document.querySelector(`.qty-input[data-id="${id}"]`);
            if (!input) return;
            let quantity = parseInt(input.value) - 1;

            if (quantity < 1) {
                // langsung hapus item jika quantity < 1 (tanpa dialog)
                fetch('/cart/remove', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const row = document.getElementById('cart-item-' + id);
                        if (row) row.remove();
                        updateTotal();
                        if (document.querySelectorAll('tbody tr').length === 0) location.reload();
                    } else {
                        console.warn('Gagal menghapus item:', data.message);
                    }
                }).catch(err => { console.error(err); alert('Terjadi kesalahan saat menghapus item'); });
            } else {
                // fallback set 1 apabila server gagal (tetap tidak tampilkan konfirmasi)
                input.value = 1;
            }
        });
    });

    document.querySelectorAll('.qty-input').forEach(input => {
        if (input.dataset.cartListener === 'true') return;
        input.dataset.cartListener = 'true';
        input.addEventListener('change', function () {
            const id = this.dataset.id;
            const price = parseInt(this.dataset.price) || 0;
            let quantity = parseInt(this.value) || 1;
            if (quantity < 1) { this.value = 1; quantity = 1; }
            updateSubtotal(id, quantity, price);
        });
    });

    // initial total calc
    updateTotal();
}

document.addEventListener('DOMContentLoaded', function() {
    if (isCartPage()) initCartPage();
});