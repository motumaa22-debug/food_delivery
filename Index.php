<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hara Delivery | Jimma's Food Delivery</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <link rel="stylesheet" href="Asset/Css/style.css">
  <meta http-equiv="Content-Security-Policy" content="script-src 'self' 'unsafe-inline' 'wasm-unsafe-eval' https://cdnjs.cloudflare.com/ajax/libs/">
</head>
<body>

  <?php 
  // FIXED: Add session start check
  if (session_status() === PHP_SESSION_NONE) {
      session_start();
  }
  include('Includes/header.php'); 
  
  // Display success/error messages from feedback
  if (isset($_SESSION['feedback_success'])) {
      echo '<div class="alert alert-success">' . $_SESSION['feedback_success'] . '</div>';
      unset($_SESSION['feedback_success']);
  }
  if (isset($_SESSION['feedback_errors'])) {
      echo '<div class="alert alert-error"><ul>';
      foreach ($_SESSION['feedback_errors'] as $error) {
          echo '<li>' . $error . '</li>';
      }
      echo '</ul></div>';
      unset($_SESSION['feedback_errors']);
  }
  ?>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <h1>Get your favorite meals delivered anywhere in Jimma</h1>
      <p>Order from top restaurants and enjoy fast, fresh delivery to your home or office.</p>
      <a href="menu.php" class="btn">Order Now</a>
    </div>
  </section>

  <!-- Features Section -->
  <section class="features">
    <div class="container">
      <h2 class="section-title">Why Choose Hara Delivery?</h2>
      <div class="features-grid">
        <div class="feature-card">
          <i class="fas fa-bolt"></i>
          <h3>Fast Delivery</h3>
          <p>Get your food delivered in under 30 minutes</p>
        </div>
        <div class="feature-card">
          <i class="fas fa-utensils"></i>
          <h3>Fresh Food</h3>
          <p>All meals prepared fresh daily</p>
        </div>
        <div class="feature-card">
          <i class="fas fa-tag"></i>
          <h3>Best Prices</h3>
          <p>Affordable prices with great quality</p>
        </div>
        <div class="feature-card">
          <i class="fas fa-headset"></i>
          <h3>24/7 Support</h3>
          <p>We're here to help anytime</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Menu Preview Section -->
  <section class="menu-preview">
    <div class="container">
      <h2 class="section-title">Try Our Most Loved Dishes</h2>
      <p class="section-subtitle">Discover our wide range of delicious options</p>
      
      <div class="menu-highlight">
        <div class="highlight-card">
          <div class="highlight-image">
            <img src="Asset/Images/Pizza.jpg" alt="Special Pizza">
            <span class="highlight-badge">🔥 Popular</span>
          </div>
          <div class="highlight-content">
            <h3>Special Margherita Pizza</h3>
            <p>Fresh tomato sauce, mozzarella, basil, and our secret seasoning</p>
            <div class="highlight-price">$12.99</div>
            <button class="add-to-cart" onclick="addToCart('Special Margherita Pizza', 12.99)">Add to Cart</button>
          </div>
        </div>
        
        <div class="highlight-card">
          <div class="highlight-image">
            <img src="Asset/Images/Doro Wet.jpg" alt="Traditional Food">
            <span class="highlight-badge">⭐ Traditional</span>
          </div>
          <div class="highlight-content">
            <h3>Injera with Doro Wat</h3>
            <p>Authentic Ethiopian chicken stew served with fresh injera</p>
            <div class="highlight-price">$14.99</div>
            <button class="add-to-cart" onclick="addToCart('Injera with Doro Wat', 14.99)">Add to Cart</button>
          </div>
        </div>
        
        <div class="highlight-card">
          <div class="highlight-image">
            <img src="Asset/Images/Burger.jpg" alt="Gourmet Burger">
            <span class="highlight-badge">👑 Chef's Choice</span>
          </div>
          <div class="highlight-content">
            <h3>Gourmet Beef Burger</h3>
            <p>Premium beef patty with special sauce and fresh vegetables</p>
            <div class="highlight-price">$9.99</div>
            <button class="add-to-cart" onclick="addToCart('Gourmet Beef Burger', 9.99)">Add to Cart</button>
          </div>
        </div>
      </div>
      
      <div class="text-center" style="margin-top: 40px;">
        <a href="menu.php" class="btn">Explore Full Menu</a>
      </div>
    </div>
  </section>

  <!-- Feedback Section -->
  <section class="feedback-section">
    <div class="container">
      <h2 class="section-title">What Our Customers Say</h2>
      <p class="section-subtitle">Join thousands of satisfied customers</p>
      
      <div class="feedback-container">
        <div class="feedback-stats">
          <h3>Why Customers Love Us</h3>
          <div class="stat-item">
            <i class="fas fa-shipping-fast"></i>
            <div class="stat-info">
              <h4>Fast Delivery</h4>
              <span>Average delivery time: 25 minutes</span>
            </div>
          </div>
          <div class="stat-item">
            <i class="fas fa-utensils"></i>
            <div class="stat-info">
              <h4>Fresh Food</h4>
              <span>100% fresh ingredients daily</span>
            </div>
          </div>
          <div class="stat-item">
            <i class="fas fa-smile"></i>
            <div class="stat-info">
              <h4>Happy Customers</h4>
              <span>4.8/5 rating from 2000+ reviews</span>
            </div>
          </div>
          <div class="stat-item">
            <i class="fas fa-headset"></i>
            <div class="stat-info">
              <h4>24/7 Support</h4>
              <span>Always here to help you</span>
            </div>
          </div>
        </div>
        
        <div class="feedback-form-container">
          <h3>Send Us Your Feedback</h3>
          <p class="form-subtitle">We'd love to hear from you!</p>
          <form action="php/process_feedback.php" method="POST">
            <div class="form-group">
              <input type="text" name="name" placeholder="Your Name" required value="<?php echo isset($_SESSION['old_input']['name']) ? htmlspecialchars($_SESSION['old_input']['name']) : ''; ?>">
            </div>
            <div class="form-group">
              <input type="email" name="email" placeholder="Your Email" required value="<?php echo isset($_SESSION['old_input']['email']) ? htmlspecialchars($_SESSION['old_input']['email']) : ''; ?>">
            </div>
            <div class="form-group">
              <select name="subject" required>
                <option value="">Select Feedback Type</option>
                <option value="compliment" <?php echo (isset($_SESSION['old_input']['subject']) && $_SESSION['old_input']['subject'] == 'compliment') ? 'selected' : ''; ?>>Compliment</option>
                <option value="suggestion" <?php echo (isset($_SESSION['old_input']['subject']) && $_SESSION['old_input']['subject'] == 'suggestion') ? 'selected' : ''; ?>>Suggestion</option>
                <option value="complaint" <?php echo (isset($_SESSION['old_input']['subject']) && $_SESSION['old_input']['subject'] == 'complaint') ? 'selected' : ''; ?>>Complaint</option>
                <option value="general" <?php echo (isset($_SESSION['old_input']['subject']) && $_SESSION['old_input']['subject'] == 'general') ? 'selected' : ''; ?>>General Feedback</option>
              </select>
            </div>
            <div class="form-group">
              <textarea name="message" placeholder="Share your experience with us..." rows="5" required><?php echo isset($_SESSION['old_input']['message']) ? htmlspecialchars($_SESSION['old_input']['message']) : ''; ?></textarea>
            </div>
            <button type="submit" class="btn">Submit Feedback</button>
          </form>
          
          <!-- Admin can view feedback link -->
          <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']): ?>
            <div style="margin-top: 20px; padding-top: 15px; border-top: 1px solid #eee;">
              <a href="admin-feedback.php" class="btn btn-secondary" style="font-size: 0.9rem;">
                <i class="fas fa-eye"></i> View All Feedback (Admin)
              </a>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <?php 
  // Clear old input after displaying
  if (isset($_SESSION['old_input'])) {
      unset($_SESSION['old_input']);
  }
  include('Includes/footer.php'); 
  ?>

  <script>
  function addToCart(itemName, itemPrice) {
      // Get existing cart or create empty array
      let cart = JSON.parse(localStorage.getItem('haraCart')) || [];
      
      // Check if item already exists in cart
      let existingItem = cart.find(item => item.name === itemName);
      
      if (existingItem) {
          existingItem.quantity += 1;
      } else {
          cart.push({
              name: itemName,
              price: '$' + itemPrice.toFixed(2),
              quantity: 1
          });
      }
      
      // Save back to localStorage
      localStorage.setItem('haraCart', JSON.stringify(cart));
      
      // Update cart count
      updateCartCount();
      
      // Show notification
      showNotification(itemName + ' added to cart!');
  }
  
  function updateCartCount() {
      let cart = JSON.parse(localStorage.getItem('haraCart')) || [];
      let totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
      
      // Update cart count in header if element exists
      let cartCountElement = document.getElementById('cart-count');
      if (cartCountElement) {
          cartCountElement.textContent = totalItems;
      }
  }
  
  function showNotification(message) {
      // Create notification element
      let notification = document.createElement('div');
      notification.className = 'cart-notification';
      notification.innerHTML = `
          <i class="fas fa-check-circle"></i>
          <span>${message}</span>
      `;
      
      // Add styles
      notification.style.cssText = `
          position: fixed;
          top: 20px;
          right: 20px;
          background: #28a745;
          color: white;
          padding: 15px 20px;
          border-radius: 8px;
          box-shadow: 0 5px 15px rgba(0,0,0,0.2);
          display: flex;
          align-items: center;
          gap: 10px;
          z-index: 1000;
          animation: slideIn 0.3s ease;
      `;
      
      // Add animation
      let style = document.createElement('style');
      style.textContent = `
          @keyframes slideIn {
              from { transform: translateX(100%); opacity: 0; }
              to { transform: translateX(0); opacity: 1; }
          }
      `;
      document.head.appendChild(style);
      
      document.body.appendChild(notification);
      
      // Remove after 3 seconds
      setTimeout(() => {
          notification.style.animation = 'slideOut 0.3s ease';
          setTimeout(() => notification.remove(), 300);
      }, 3000);
  }
  
  // Initialize cart count on page load
  document.addEventListener('DOMContentLoaded', function() {
      updateCartCount();
  });
  </script>
  
</body>
</html>