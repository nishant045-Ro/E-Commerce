// E-COMMERCE MINI PROJECT - MAIN JAVASCRIPT

document.addEventListener('DOMContentLoaded', () => {
    initializeApp();
});

function initializeApp() {
    setupNavigation();
    setupCartListeners();
    setupFormValidation();
    setupSearchFunctionality();
    setupProductInteractions();
    setupMobileMenu();
}

// ===== NAVIGATION =====
function setupNavigation() {
    const searchIcon = document.querySelector('.search-icon');
    const searchBar = document.querySelector('.search-bar');
    const closeSearchBtn = document.querySelector('.close-search');
    
    if (searchIcon) {
        searchIcon.addEventListener('click', () => {
            searchBar?.classList.toggle('active');
        });
    }
    
    if (closeSearchBtn) {
        closeSearchBtn.addEventListener('click', () => {
            searchBar?.classList.remove('active');
        });
    }
    
    // Update cart count
    updateCartCount();
}

// ===== CART FUNCTIONALITY =====
function setupCartListeners() {
    const addToCartBtns = document.querySelectorAll('.add-to-cart-btn');
    addToCartBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const productId = btn.getAttribute('data-product-id');
            const quantity = document.querySelector(`input[name="quantity"]`)?.value || 1;
            addToCart(productId, quantity);
        });
    });
    
    const quickAddBtns = document.querySelectorAll('.quick-add-btn');
    quickAddBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const productId = btn.getAttribute('data-product-id');
            addToCart(productId, 1);
        });
    });
    
    // Cart operations
    setupCartQuantity();
    setupRemoveFromCart();
}

function addToCart(productId, quantity = 1) {
    fetch('backend/api/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: `action=add&product_id=${productId}&quantity=${quantity}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Product added to cart!', 'success');
            updateCartCount();
        } else {
            showNotification(data.message || 'Failed to add to cart', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred', 'danger');
    });
}

function updateCartCount() {
    fetch('backend/api/cart.php?action=count')
        .then(response => response.json())
        .then(data => {
            const cartBadge = document.querySelector('.cart-badge');
            if (cartBadge) {
                cartBadge.textContent = data.count || 0;
            }
        });
}

function setupCartQuantity() {
    const quantityControls = document.querySelectorAll('.quantity-control');
    quantityControls.forEach(control => {
        const decreaseBtn = control.querySelector('.decrease');
        const increaseBtn = control.querySelector('.increase');
        const input = control.querySelector('input');
        
        if (decreaseBtn) {
            decreaseBtn.addEventListener('click', () => {
                let value = parseInt(input.value);
                if (value > 1) {
                    input.value = value - 1;
                    updateCartItemQuantity(control);
                }
            });
        }
        
        if (increaseBtn) {
            increaseBtn.addEventListener('click', () => {
                let value = parseInt(input.value);
                input.value = value + 1;
                updateCartItemQuantity(control);
            });
        }
    });
}

function updateCartItemQuantity(control) {
    const input = control.querySelector('input');
    const productId = input.getAttribute('data-product-id');
    const quantity = input.value;
    
    fetch('backend/api/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: `action=update&product_id=${productId}&quantity=${quantity}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    });
}

function setupRemoveFromCart() {
    const removeButtons = document.querySelectorAll('.remove-from-cart');
    removeButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const productId = btn.getAttribute('data-product-id');
            
            if (confirm('Are you sure?')) {
                fetch('backend/api/cart.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: `action=remove&product_id=${productId}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('Item removed from cart', 'success');
                        setTimeout(() => location.reload(), 1000);
                    }
                });
            }
        });
    });
}

// ===== FORM VALIDATION =====
function setupFormValidation() {
    const forms = document.querySelectorAll('form[data-validate]');
    forms.forEach(form => {
        form.addEventListener('submit', (e) => {
            if (!validateForm(form)) {
                e.preventDefault();
            }
        });
    });
}

function validateForm(form) {
    let isValid = true;
    const inputs = form.querySelectorAll('input, textarea, select');
    
    inputs.forEach(input => {
        if (input.hasAttribute('required') && !input.value.trim()) {
            input.classList.add('error');
            isValid = false;
        } else if (input.type === 'email' && !isValidEmail(input.value)) {
            input.classList.add('error');
            isValid = false;
        } else {
            input.classList.remove('error');
        }
    });
    
    return isValid;
}

function isValidEmail(email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
}

// ===== SEARCH FUNCTIONALITY =====
function setupSearchFunctionality() {
    const searchInput = document.querySelector('.search-input');
    if (searchInput) {
        searchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                search(searchInput.value);
            }
        });
    }
    
    const searchResults = document.getElementById('search-results');
    if (searchResults) {
        displaySearchResults();
    }
}

function search(query) {
    if (query.length < 2) {
        alert('Please enter at least 2 characters');
        return;
    }
    window.location.href = `search.php?q=${encodeURIComponent(query)}`;
}

function displaySearchResults() {
    const params = new URLSearchParams(window.location.search);
    const query = params.get('q');
    
    if (query) {
        fetch(`backend/api/search.php?q=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(data => {
                const resultsContainer = document.getElementById('search-results');
                if (data.products.length > 0) {
                    resultsContainer.innerHTML = data.products.map(product => 
                        createProductCard(product)
                    ).join('');
                } else {
                    resultsContainer.innerHTML = '<p>No products found</p>';
                }
            });
    }
}

// ===== PRODUCT INTERACTIONS =====
function setupProductInteractions() {
    const addWishlistBtns = document.querySelectorAll('.add-wishlist-btn');
    addWishlistBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const productId = btn.getAttribute('data-product-id');
            toggleWishlist(productId, btn);
        });
    });
    
    // Product image gallery
    setupImageGallery();
    
    // Rating system
    setupRatingSystem();
}

function toggleWishlist(productId, btn) {
    fetch('backend/api/wishlist.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: `action=toggle&product_id=${productId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            btn.classList.toggle('added');
            if (btn.classList.contains('added')) {
                btn.innerHTML = '<i class="fas fa-heart"></i>';
                showNotification('Added to wishlist', 'success');
            } else {
                btn.innerHTML = '<i class="far fa-heart"></i>';
                showNotification('Removed from wishlist', 'success');
            }
        }
    });
}

function setupImageGallery() {
    const images = document.querySelectorAll('.gallery-image');
    const mainImage = document.querySelector('.main-image');
    
    images.forEach(image => {
        image.addEventListener('click', () => {
            const src = image.getAttribute('src');
            mainImage.src = src;
        });
    });
}

function setupRatingSystem() {
    const ratingStars = document.querySelectorAll('.rating-star');
    ratingStars.forEach((star, index) => {
        star.addEventListener('mouseenter', () => {
            for (let i = 0; i <= index; i++) {
                ratingStars[i].classList.add('hovered');
            }
        });
    });
    
    document.addEventListener('mouseleave', () => {
        ratingStars.forEach(star => star.classList.remove('hovered'));
    });
}

// ===== MODALS =====
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('active');
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
    }
}

function setupModals() {
    const modalClosers = document.querySelectorAll('[data-dismiss="modal"]');
    modalClosers.forEach(closer => {
        closer.addEventListener('click', () => {
            const modal = closer.closest('.modal');
            if (modal) {
                modal.classList.remove('active');
            }
        });
    });
    
    // Close modal on background click
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.classList.remove('active');
            }
        });
    });
}

// ===== NOTIFICATIONS =====
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type}`;
    notification.textContent = message;
    
    const container = document.body;
    container.insertBefore(notification, container.firstChild);
    
    setTimeout(() => {
        notification.style.animation = 'fadeOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// ===== MOBILE MENU =====
function setupMobileMenu() {
    const menuToggle = document.querySelector('.menu-toggle');
    const navMenu = document.querySelector('.nav-menu');
    
    if (menuToggle) {
        menuToggle.addEventListener('click', () => {
            navMenu?.classList.toggle('active');
        });
    }
}

// ===== UTILITY FUNCTIONS =====
function createProductCard(product) {
    const discount = product.discount_price ? 
        Math.round(((product.price - product.discount_price) / product.price) * 100) : 0;
    
    return `
        <div class="product-card">
            <div class="product-image">
                <img src="assets/images/${product.image}" alt="${product.name}">
                ${discount > 0 ? `<div class="product-badge">-${discount}%</div>` : ''}
            </div>
            <div class="product-info">
                <h3 class="product-name">${product.name}</h3>
                <div class="product-rating">
                    ${'<i class="fas fa-star"></i>'.repeat(Math.round(product.rating || 0))}
                    <span>(${product.reviews_count || 0})</span>
                </div>
                <div class="product-price">
                    <span class="price">$${product.discount_price || product.price}</span>
                    ${product.discount_price ? `<span class="original-price">$${product.price}</span>` : ''}
                </div>
                <div class="product-actions">
                    <button class="btn btn-small quick-add-btn" data-product-id="${product.id}">
                        Add to Cart
                    </button>
                </div>
            </div>
        </div>
    `;
}

function formatDate(dateString) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('en-US', options);
}

// Setup modals on page load
setupModals();

// Export functions for use in other scripts
window.ecommerce = {
    addToCart,
    toggleWishlist,
    openModal,
    closeModal,
    showNotification,
    search
};
