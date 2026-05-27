// restaurants.js - Restaurant page functionality
document.addEventListener('DOMContentLoaded', function() {
    // View Menu Button Functionality
    const viewMenuButtons = document.querySelectorAll('.view-menu-btn');
    const menuModal = document.createElement('div');
    menuModal.className = 'menu-modal';
    document.body.appendChild(menuModal);

    // Restaurant menus data - DYNAMIC FROM DATABASE
    let restaurantMenus = {};

    // Fetch restaurant menus from the page data
    function initializeRestaurantMenus() {
        const restaurantCards = document.querySelectorAll('.restaurant-card');
        
        restaurantCards.forEach(card => {
            const restaurantId = card.id;
            const restaurantName = card.querySelector('h3').textContent;
            
            // Get menu items from the preview section
            const previewItems = card.querySelectorAll('.preview-item');
            const menuItems = [];
            
            previewItems.forEach(item => {
                const name = item.querySelector('.item-name').textContent;
                const price = item.querySelector('.item-price').textContent;
                menuItems.push({ name, price });
            });
            
            restaurantMenus[restaurantId] = {
                name: restaurantName,
                items: menuItems
            };
        });
    }

    // View menu button click handler
    viewMenuButtons.forEach(button => {
        button.addEventListener('click', function() {
            const restaurantId = this.dataset.restaurant;
            const restaurantName = this.closest('.restaurant-card').querySelector('h3').textContent;
            
            // FIX: Redirect to menu page with restaurant filter
            window.location.href = `menu.php?restaurant=${restaurantId}&name=${encodeURIComponent(restaurantName)}`;
        });
    });

    // Show restaurant menu modal (keeping your existing modal code)
    function showRestaurantMenu(restaurantId) {
        const menu = restaurantMenus[restaurantId];
        if (!menu) {
            // Redirect to menu page if no modal data
            window.location.href = `menu.php?restaurant=${restaurantId}`;
            return;
        }

        let modalContent = `
            <div class="menu-modal-content">
                <button class="close-modal">&times;</button>
                <h3>${menu.name} - Popular Items</h3>
                <div class="menu-items-modal">
        `;

        menu.items.forEach(item => {
            modalContent += `
                <div class="menu-item-modal">
                    <div class="item-details">
                        <h5>${item.name}</h5>
                    </div>
                    <div class="item-actions">
                        <span class="item-price-modal">${item.price}</span>
                        <button class="add-to-cart-modal" 
                                data-item="${item.name}" 
                                data-price="${item.price}">
                            Add to Cart
                        </button>
                    </div>
                </div>
            `;
        });

        modalContent += `
                </div>
                <div class="modal-actions">
                    <a href="menu.php?restaurant=${restaurantId}" class="btn btn-primary">View Full Menu</a>
                </div>
            </div>
        `;
        
        menuModal.innerHTML = modalContent;
        menuModal.style.display = 'block';

        // Close modal handlers
        const closeModal = menuModal.querySelector('.close-modal');
        closeModal.addEventListener('click', closeMenuModal);

        // Add to cart functionality in modal
        const addToCartButtons = menuModal.querySelectorAll('.add-to-cart-modal');
        addToCartButtons.forEach(button => {
            button.addEventListener('click', function() {
                const itemName = this.dataset.item;
                const itemPrice = this.dataset.price;
                
                addToCart(itemName, itemPrice);
                showNotification(`${itemName} added to cart!`, 'success');
            });
        });
    }

    // Close menu modal
    function closeMenuModal() {
        menuModal.style.display = 'none';
    }

    // Close modal when clicking outside
    menuModal.addEventListener('click', function(e) {
        if (e.target === menuModal) {
            closeMenuModal();
        }
    });

    // Order Now Button Functionality - FIXED
    const orderButtons = document.querySelectorAll('.order-btn');
    orderButtons.forEach(button => {
        button.addEventListener('click', function() {
            const restaurantCard = this.closest('.restaurant-card');
            const restaurantId = restaurantCard.id;
            const restaurantName = restaurantCard.querySelector('h3').textContent;
            
            // Show loading state
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Ordering...';
            this.disabled = true;
            
            setTimeout(() => {
                showNotification(`Redirecting to ${restaurantName} menu!`, 'success');
                this.innerHTML = originalText;
                this.disabled = false;
                
                // FIX: Redirect to menu page with restaurant filter
                window.location.href = `menu.php?restaurant=${restaurantId}&name=${encodeURIComponent(restaurantName)}`;
            }, 1000);
        });
    });

    // Restaurant filtering by URL parameter
    const urlParams = new URLSearchParams(window.location.search);
    const restaurantParam = urlParams.get('restaurant');
    if (restaurantParam) {
        const targetRestaurant = document.getElementById(restaurantParam);
        if (targetRestaurant) {
            setTimeout(() => {
                targetRestaurant.scrollIntoView({ behavior: 'smooth' });
                // Highlight the restaurant
                targetRestaurant.style.boxShadow = '0 0 0 3px var(--primary)';
                setTimeout(() => {
                    targetRestaurant.style.boxShadow = '';
                }, 2000);
            }, 500);
        }
    }

    // Initialize the restaurant menus data
    initializeRestaurantMenus();

    console.log('Restaurants page loaded successfully');
});