<?php 
session_start(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart - Hara Delivery</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="Asset/Css/style.css">
    <style>
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background: white;
            border-radius: 8px;
            margin-bottom: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .item-info {
            flex: 1;
        }
        .item-info h4 {
            margin: 0 0 5px 0;
            color: #333;
        }
        .item-info p {
            margin: 0;
            color: #666;
        }
        .item-total {
            font-weight: bold;
            color: #E85D04;
            font-size: 1.1rem;
            margin: 0 20px;
        }
        .item-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .quantity-btn {
            width: 30px;
            height: 30px;
            border: 1px solid #ddd;
            background: white;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        .quantity-btn:hover {
            background: #E85D04;
            color: white;
        }
        .quantity-display {
            min-width: 30px;
            text-align: center;
            font-weight: bold;
        }
        .delete-btn {
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 8px 15px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .delete-btn:hover {
            background: #c82333;
        }
        .empty-cart {
            text-align: center;
            padding: 40px;
            background: white;
            border-radius: 8px;
            margin: 20px 0;
        }
        .empty-cart i {
            font-size: 4rem;
            color: #ddd;
            margin-bottom: 20px;
        }
        .cart-totals {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .total-line {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .grand-total {
            font-size: 1.2rem;
            font-weight: bold;
            color: #E85D04;
            border-top: 2px solid #E85D04;
            margin-top: 10px;
            padding-top: 15px;
        }
        .cart-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        .btn {
            padding: 12px 25px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
        }
        .btn-primary {
            background: #E85D04;
            color: white;
            border: none;
            cursor: pointer;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .clear-cart-btn {
            background: #dc3545;
            color: white;
            padding: 12px 25px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }
        .clear-cart-btn:hover {
            background: #c82333;
        }
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #28a745;
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            z-index: 1000;
            animation: slideIn 0.3s ease;
        }
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    </style>
</head>
<body>
    <?php include('Includes/header.php'); ?>
    
    <section class="cart-section">
        <div class="container">
            <h2>Your Shopping Cart</h2>
            
            <div id="cart-items">
                <!-- Cart items loaded via JavaScript -->
            </div>
            
            <div class="cart-totals">
                <div class="total-line">
                    <span>Subtotal:</span>
                    <span id="subtotal">$0.00</span>
                </div>
                <div class="total-line">
                    <span>Delivery Fee:</span>
                    <span id="delivery-fee">$2.99</span>
                </div>
                <div class="total-line grand-total">
                    <span>Total:</span>
                    <span id="grand-total">$0.00</span>
                </div>
            </div>
            
            <div class="cart-actions">
                <a href="menu.php" class="btn btn-secondary">Continue Shopping</a>
                
                <button onclick="clearCart()" class="clear-cart-btn">
                    <i class="fas fa-trash"></i> Clear Cart
                </button>
                
                <form method="POST" action="checkout.php" id="checkout-form" style="display: inline;">
                    <input type="hidden" name="cart_data" id="cart-data-submit">
                    <button type="submit" class="btn btn-primary" id="checkout-button">
                        <i class="fas fa-lock"></i> Proceed to Checkout
                    </button>
                </form>
            </div>
            
            <?php if (isset($_SESSION['login_message'])): ?>
                <div style="background: #d1ecf1; color: #0c5460; padding: 15px; border-radius: 5px; margin-top: 20px;">
                    <i class="fas fa-info-circle"></i> <?php echo $_SESSION['login_message']; ?>
                    <?php unset($_SESSION['login_message']); ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <script>
    // Cart functions
    function loadCart() {
        const cart = JSON.parse(localStorage.getItem('haraCart')) || [];
        const container = document.getElementById('cart-items');
        let subtotal = 0;
        
        if (cart.length === 0) {
            container.innerHTML = `
                <div class="empty-cart">
                    <i class="fas fa-shopping-cart"></i>
                    <h3>Your cart is empty</h3>
                    <p>Add some delicious items from our menu!</p>
                    <a href="menu.php" class="btn btn-primary" style="margin-top: 20px;">
                        <i class="fas fa-utensils"></i> Browse Menu
                    </a>
                </div>
            `;
            updateTotals(0);
            updateCheckoutButton();
            updateCartCount();
            return;
        }
        
        let html = '';
        cart.forEach((item, index) => {
            const price = parseFloat(item.price.replace('$', ''));
            const total = price * item.quantity;
            subtotal += total;
            
            html += `
                <div class="cart-item">
                    <div class="item-info">
                        <h4>${item.name}</h4>
                        <p>${item.price} each</p>
                    </div>
                    
                    <div class="item-actions">
                        <div class="quantity-controls">
                            <button class="quantity-btn" onclick="updateQuantity(${index}, -1)">
                                <i class="fas fa-minus"></i>
                            </button>
                            <span class="quantity-display">${item.quantity}</span>
                            <button class="quantity-btn" onclick="updateQuantity(${index}, 1)">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        
                        <div class="item-total">$${total.toFixed(2)}</div>
                        
                        <button class="delete-btn" onclick="removeFromCart(${index})">
                            <i class="fas fa-trash"></i> Remove
                        </button>
                    </div>
                </div>
            `;
        });
        
        container.innerHTML = html;
        updateTotals(subtotal);
        updateCheckoutButton();
        updateCartCount();
    }
    
    function updateTotals(subtotal) {
        const deliveryFee = subtotal >= 30 ? 0 : 2.99;
        const grandTotal = subtotal + deliveryFee;
        
        document.getElementById('subtotal').textContent = `$${subtotal.toFixed(2)}`;
        document.getElementById('delivery-fee').textContent = `$${deliveryFee.toFixed(2)}`;
        document.getElementById('grand-total').textContent = `$${grandTotal.toFixed(2)}`;
        
        // Update delivery fee message
        const deliveryElement = document.getElementById('delivery-fee');
        if (deliveryFee === 0) {
            deliveryElement.innerHTML = '<span style="color:#28a745;">FREE</span>';
        }
    }
    
    function removeFromCart(index) {
        const cart = JSON.parse(localStorage.getItem('haraCart')) || [];
        const itemName = cart[index].name;
        
        if (confirm(`Remove "${itemName}" from cart?`)) {
            cart.splice(index, 1);
            localStorage.setItem('haraCart', JSON.stringify(cart));
            showNotification(`"${itemName}" removed from cart`, 'info');
            loadCart();
        }
    }
    
    function updateQuantity(index, change) {
        const cart = JSON.parse(localStorage.getItem('haraCart')) || [];
        
        if (cart[index]) {
            const newQuantity = cart[index].quantity + change;
            
            if (newQuantity < 1) {
                removeFromCart(index);
                return;
            }
            
            cart[index].quantity = newQuantity;
            localStorage.setItem('haraCart', JSON.stringify(cart));
            loadCart();
        }
    }
    
    function clearCart() {
        const cart = JSON.parse(localStorage.getItem('haraCart')) || [];
        
        if (cart.length === 0) {
            showNotification('Cart is already empty', 'info');
            return;
        }
        
        if (confirm('Are you sure you want to clear your entire cart?')) {
            localStorage.removeItem('haraCart');
            showNotification('Cart cleared successfully', 'success');
            loadCart();
        }
    }
    
    function updateCheckoutButton() {
        const cart = JSON.parse(localStorage.getItem('haraCart')) || [];
        const checkoutButton = document.getElementById('checkout-button');
        const subtotal = calculateSubtotal();
        
        if (cart.length === 0) {
            checkoutButton.disabled = true;
            checkoutButton.innerHTML = '<i class="fas fa-lock"></i> Cart is Empty';
            checkoutButton.style.opacity = '0.6';
            checkoutButton.style.cursor = 'not-allowed';
        } else if (subtotal < 10) {
            checkoutButton.disabled = true;
            checkoutButton.innerHTML = `<i class="fas fa-lock"></i> Minimum $10.00 Required`;
            checkoutButton.style.opacity = '0.6';
            checkoutButton.style.cursor = 'not-allowed';
        } else {
            checkoutButton.disabled = false;
            checkoutButton.innerHTML = '<i class="fas fa-lock"></i> Proceed to Checkout';
            checkoutButton.style.opacity = '1';
            checkoutButton.style.cursor = 'pointer';
        }
    }
    
    function calculateSubtotal() {
        const cart = JSON.parse(localStorage.getItem('haraCart')) || [];
        let subtotal = 0;
        
        cart.forEach(item => {
            const price = parseFloat(item.price.replace('$', ''));
            subtotal += price * item.quantity;
        });
        
        return subtotal;
    }
    
    function updateCartCount() {
        const cart = JSON.parse(localStorage.getItem('haraCart')) || [];
        let totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        
        const cartCountElement = document.getElementById('cart-count');
        if (cartCountElement) {
            cartCountElement.textContent = totalItems;
        }
    }
    
    function showNotification(message, type = 'success') {
        // Remove existing notifications
        const existingNotifications = document.querySelectorAll('.notification');
        existingNotifications.forEach(notification => {
            notification.remove();
        });
        
        // Create notification element
        const notification = document.createElement('div');
        notification.className = 'notification';
        
        let icon = 'fa-check-circle';
        let bgColor = '#28a745';
        
        switch(type) {
            case 'info':
                icon = 'fa-info-circle';
                bgColor = '#17a2b8';
                break;
            case 'warning':
                icon = 'fa-exclamation-triangle';
                bgColor = '#ffc107';
                break;
            case 'error':
                icon = 'fa-times-circle';
                bgColor = '#dc3545';
                break;
        }
        
        notification.style.background = bgColor;
        notification.innerHTML = `
            <i class="fas ${icon}"></i>
            <span>${message}</span>
        `;
        
        document.body.appendChild(notification);
        
        // Remove after 3 seconds
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }
    
    // Setup checkout button
    document.addEventListener('DOMContentLoaded', function() {
        loadCart();
        
        const checkoutForm = document.getElementById('checkout-form');
        const cartDataField = document.getElementById('cart-data-submit');
        
        if (checkoutForm) {
            checkoutForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const cart = JSON.parse(localStorage.getItem('haraCart')) || [];
                const subtotal = calculateSubtotal();
                
                if (cart.length === 0) {
                    showNotification('Your cart is empty. Please add items first.', 'error');
                    return;
                }
                
                if (subtotal < 10) {
                    showNotification(`Minimum order is $10.00. You need $${(10 - subtotal).toFixed(2)} more.`, 'error');
                    return;
                }
                
                // Prepare cart data for submission
                const cartData = cart; // Simple array format for compatibility
                
                cartDataField.value = JSON.stringify(cartData);
                
                // Show loading state
                const checkoutButton = document.getElementById('checkout-button');
                const originalText = checkoutButton.innerHTML;
                checkoutButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                checkoutButton.disabled = true;
                
                // Submit form
                setTimeout(() => {
                    this.submit();
                }, 500);
            });
        }
    });
    </script>
</body>
</html>