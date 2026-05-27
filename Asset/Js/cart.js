// Asset/Js/cart.js - Clean Version
function loadCartItems() {
    const cart = JSON.parse(localStorage.getItem('haraCart')) || [];
    const cartContainer = document.getElementById('cart-items');
    
    if (cart.length === 0) {
        cartContainer.innerHTML = '<p class="empty-cart">Your cart is empty</p>';
        updateTotals(0, 0);
        return;
    }
    
    let cartHTML = '';
    let subtotal = 0;
    
    cart.forEach((item, index) => {
        const itemPrice = parseFloat(item.price.replace('$', ''));
        const itemTotal = itemPrice * item.quantity;
        subtotal += itemTotal;
        
        cartHTML += `
            <div class="cart-item">
                <div class="item-info">
                    <h4>${item.name}</h4>
                    <p>${item.price} each</p>
                </div>
                <div class="item-controls">
                    <button onclick="updateQuantity(${index}, -1)">-</button>
                    <span>${item.quantity}</span>
                    <button onclick="updateQuantity(${index}, 1)">+</button>
                </div>
                <div class="item-total">$${itemTotal.toFixed(2)}</div>
                <button class="remove-btn" onclick="removeFromCart(${index})">×</button>
            </div>
        `;
    });
    
    cartContainer.innerHTML = cartHTML;
    updateTotals(subtotal, 2.99);
}

function updateQuantity(index, change) {
    const cart = JSON.parse(localStorage.getItem('haraCart')) || [];
    cart[index].quantity += change;
    
    if (cart[index].quantity <= 0) {
        cart.splice(index, 1);
    }
    
    localStorage.setItem('haraCart', JSON.stringify(cart));
    loadCartItems();
    if (typeof updateCartBadge === 'function') {
        updateCartBadge();
    }
}

function removeFromCart(index) {
    const cart = JSON.parse(localStorage.getItem('haraCart')) || [];
    cart.splice(index, 1);
    localStorage.setItem('haraCart', JSON.stringify(cart));
    loadCartItems();
    if (typeof updateCartBadge === 'function') {
        updateCartBadge();
    }
}

function updateTotals(subtotal, deliveryFee) {
    const grandTotal = subtotal + deliveryFee;
    
    document.getElementById('subtotal').textContent = `$${subtotal.toFixed(2)}`;
    document.getElementById('delivery-fee').textContent = `$${deliveryFee.toFixed(2)}`;
    document.getElementById('grand-total').textContent = `$${grandTotal.toFixed(2)}`;
}

// Auto-load when page loads
document.addEventListener('DOMContentLoaded', loadCartItems);

// Make functions global
window.loadCartItems = loadCartItems;
window.updateQuantity = updateQuantity;
window.removeFromCart = removeFromCart;
window.updateTotals = updateTotals;
