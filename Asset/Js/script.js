// script.js - Main JavaScript functionality for Hara Delivery
document.addEventListener('DOMContentLoaded', function() {
    // ===== MENU FILTERING FUNCTIONALITY =====
    const categoryBtns = document.querySelectorAll('.category-btn');
    const menuItems = document.querySelectorAll('.menu-item');

    // Only run if we're on the menu page
    if (categoryBtns.length > 0 && menuItems.length > 0) {
        categoryBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Remove active class from all buttons
                categoryBtns.forEach(b => b.classList.remove('active'));
                
                // Add active class to clicked button
                btn.classList.add('active');

                // Filter menu items
                const category = btn.dataset.category;
                
                menuItems.forEach(item => {
                    if (category === 'all' || item.dataset.category === category) {
                        item.style.display = 'block';
                        setTimeout(() => {
                            item.style.opacity = '1';
                            item.style.transform = 'scale(1)';
                        }, 50);
                    } else {
                        item.style.opacity = '0';
                        item.style.transform = 'scale(0.8)';
                        setTimeout(() => {
                            item.style.display = 'none';
                        }, 300);
                    }
                });
            });
        });

        // Add to cart functionality for menu items
        const addToCartButtons = document.querySelectorAll('.add-to-cart');
        addToCartButtons.forEach(button => {
            button.addEventListener('click', function() {
                const item = this.closest('.menu-item');
                const itemName = item.querySelector('h3').textContent;
                const itemPrice = item.querySelector('.item-price').textContent;
                
                // Show loading state
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
                this.disabled = true;
                
                setTimeout(() => {
                    // Add to cart storage
                    addToCartStorage(itemName, itemPrice);
                    
                    // Show success message
                    showNotification(`${itemName} added to cart!`, 'success');
                    
                    // Reset button
                    this.innerHTML = originalText;
                    this.disabled = false;
                }, 1000);
            });
        });
    }

    // ===== MOBILE MENU FUNCTIONALITY =====
    const dropdowns = document.querySelectorAll('.dropdown > a');
    
    if (window.innerWidth <= 768) {
        dropdowns.forEach(dropdown => {
            dropdown.addEventListener('click', function(e) {
                e.preventDefault();
                const parent = this.parentElement;
                
                // Close other open dropdowns
                document.querySelectorAll('.dropdown.active').forEach(active => {
                    if (active !== parent) {
                        active.classList.remove('active');
                    }
                });
                
                // Toggle current dropdown
                parent.classList.toggle('active');
            });
        });
        
        // Close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown.active').forEach(dropdown => {
                    dropdown.classList.remove('active');
                });
            }
        });
    }

    // ===== SMOOTH SCROLLING =====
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

    // ===== CART FUNCTIONALITY =====
    function addToCartStorage(itemName, itemPrice) {
        let cart = JSON.parse(localStorage.getItem('haraCart')) || [];
        
        // Check if item already exists in cart
        const existingItem = cart.find(item => item.name === itemName);
        
        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            cart.push({
                name: itemName,
                price: itemPrice,
                quantity: 1
            });
        }
        
        localStorage.setItem('haraCart', JSON.stringify(cart));
        updateCartBadge();
    }

    // Update cart badge
    function updateCartBadge() {
        const cart = JSON.parse(localStorage.getItem('haraCart')) || [];
        const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        
        let badge = document.querySelector('.cart-badge');
        if (!badge) {
            const cartLink = document.querySelector('a[href="cart.php"]');
            if (cartLink) {
                badge = document.createElement('span');
                badge.className = 'cart-badge';
                cartLink.appendChild(badge);
            }
        }
        
        if (badge) {
            badge.textContent = totalItems;
            badge.style.display = totalItems > 0 ? 'flex' : 'none';
        }
    }

    // ===== NOTIFICATION SYSTEM =====
    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check' : 'exclamation'}-circle"></i>
            ${message}
        `;
        
        document.body.appendChild(notification);
        
        // Remove notification after 3 seconds
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }

    // ===== HERO ANIMATIONS =====
    const heroContent = document.querySelector('.hero-content');
    if (heroContent) {
        // Add intersection observer for hero animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animationPlayState = 'running';
                }
            });
        });

        observer.observe(heroContent);
    }

    // ===== FORM ENHANCEMENTS =====
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                submitBtn.disabled = true;
                
                // Re-enable button after 3 seconds (in case of error)
                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }, 3000);
            }
        });
    });

    // ===== LAZY LOADING IMAGES =====
    const lazyImages = document.querySelectorAll('img[data-src]');
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });

        lazyImages.forEach(img => imageObserver.observe(img));
    }

    // ===== INITIALIZE FUNCTIONS =====
    updateCartBadge();

    // Check if we're on restaurants page and log
    if (window.location.pathname.includes('restaurants.php')) {
        console.log('Restaurants page loaded - restaurants.js will handle specific functionality');
    }

    // Check if we're on menu page and log
    if (window.location.pathname.includes('menu.php')) {
        console.log('Menu page loaded with filtering functionality');
    }

    console.log('Hara Delivery - Script loaded successfully');
});

// ===== GLOBAL FUNCTIONS =====
// Add to cart function that can be called from anywhere
function addToCart(itemName, itemPrice) {
    let cart = JSON.parse(localStorage.getItem('haraCart')) || [];
    
    const existingItem = cart.find(item => item.name === itemName);
    
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({
            name: itemName,
            price: itemPrice,
            quantity: 1
        });
    }
    
    localStorage.setItem('haraCart', JSON.stringify(cart));
    updateCartBadge();
    
    // Show notification
    const notification = document.createElement('div');
    notification.className = 'notification success';
    notification.innerHTML = `
        <i class="fas fa-check-circle"></i>
        ${itemName} added to cart!
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Update cart badge globally
function updateCartBadge() {
    const cart = JSON.parse(localStorage.getItem('haraCart')) || [];
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    
    let badge = document.querySelector('.cart-badge');
    if (!badge) {
        const cartLink = document.querySelector('a[href="cart.php"]');
        if (cartLink) {
            badge = document.createElement('span');
            badge.className = 'cart-badge';
            cartLink.appendChild(badge);
        }
    }
    
    if (badge) {
        badge.textContent = totalItems;
        badge.style.display = totalItems > 0 ? 'flex' : 'none';
    }
}

// Show notification globally
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check' : 'exclamation'}-circle"></i>
        ${message}
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// ===== WINDOW RESIZE HANDLER =====
window.addEventListener('resize', function() {
    // Re-initialize mobile dropdowns if needed
    if (window.innerWidth <= 768) {
        const dropdowns = document.querySelectorAll('.dropdown > a');
        dropdowns.forEach(dropdown => {
            if (!dropdown.hasListener) {
                dropdown.addEventListener('click', function(e) {
                    e.preventDefault();
                    const parent = this.parentElement;
                    
                    document.querySelectorAll('.dropdown.active').forEach(active => {
                        if (active !== parent) {
                            active.classList.remove('active');
                        }
                    });
                    
                    parent.classList.toggle('active');
                });
                dropdown.hasListener = true;
            }
        });
    }
});