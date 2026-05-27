<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Restaurants - Hara Delivery</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <link rel="stylesheet" href="Asset/Css/style.css">
  <meta http-equiv="Content-Security-Policy" content="script-src 'self' 'unsafe-inline'">
</head>
<body>

  <?php include('Includes/header.php'); ?>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <h1>Our Partner Restaurants</h1>
      <p>Discover the best restaurants in Jimma and their delicious offerings</p>
      <a href="#restaurants" class="btn">View Restaurants</a>
    </div>
  </section>

  <!-- Restaurants Section -->
  <section id="restaurants" class="restaurants-section">
    <div class="container">
      <h2 class="section-title">Featured Restaurants</h2>
      <p class="section-subtitle">Choose from our trusted restaurant partners</p>

      <div class="restaurants-grid">
        <!-- Haile Resort -->
        <div class="restaurant-card" id="haile">
          <div class="restaurant-header">
            <div class="restaurant-image">
              <img src="Asset/Images/Haile Resort.jpg" alt="Haile Resort">
              <div class="restaurant-rating">4.8 ★</div>
            </div>
            <div class="restaurant-info">
              <h3>Haile Resort</h3>
              <div class="restaurant-meta">
                <span class="cuisine-type">Ethiopian • International • Fine Dining</span>
                <span class="delivery-info">
                  <i class="fas fa-motorcycle"></i> 25-35 min • $2.99 delivery
                </span>
              </div>
              <p>Premium dining experience with authentic Ethiopian cuisine and international dishes.</p>
              <div class="features-list">
                <span class="feature-tag">🏆 Premium</span>
                <span class="feature-tag">🌱 Vegetarian</span>
                <span class="feature-tag">👨‍🍳 Chef Special</span>
              </div>
            </div>
          </div>
          
          <div class="restaurant-menu-preview">
            <div class="preview-header">
              <h4>Popular Items</h4>
              <a href="menu.php?restaurant=haile&name=Haile Resort" class="view-all">View All →</a>
            </div>
            
            <div class="preview-items">
              <div class="preview-item">
                <div class="item-name">Injera with Doro Wat</div>
                <div class="item-price">$12.99</div>
              </div>
              <div class="preview-item">
                <div class="item-name">Beef Tibs Special</div>
                <div class="item-price">$14.99</div>
              </div>
              <div class="preview-item">
                <div class="item-name">Vegetarian Platter</div>
                <div class="item-price">$10.99</div>
              </div>
            </div>
            
            <div class="restaurant-actions">
              <button class="view-menu-btn" onclick="window.location.href='menu.php?restaurant=haile&name=Haile Resort'">View Full Menu</button>
              <button class="order-btn" onclick="window.location.href='menu.php?restaurant=haile&name=Haile Resort'">Order Now</button>
            </div>
          </div>
        </div>

        <!-- Lina Restaurant -->
        <div class="restaurant-card" id="lina">
          <div class="restaurant-header">
            <div class="restaurant-image">
              <img src="Asset/Images/Lina.jpg" alt="Lina Restaurant">
              <div class="restaurant-rating">4.5 ★</div>
            </div>
            <div class="restaurant-info">
              <h3>Lina Restaurant</h3>
              <div class="restaurant-meta">
                <span class="cuisine-type">Ethiopian • Traditional • Family Style</span>
                <span class="delivery-info">
                  <i class="fas fa-motorcycle"></i> 20-30 min • $1.99 delivery
                </span>
              </div>
              <p>Authentic Ethiopian home-style cooking with traditional recipes and flavors.</p>
              <div class="features-list">
                <span class="feature-tag">🏠 Traditional</span>
                <span class="feature-tag">🔥 Spicy Options</span>
                <span class="feature-tag">👪 Family Meals</span>
              </div>
            </div>
          </div>
          
          <div class="restaurant-menu-preview">
            <div class="preview-header">
              <h4>Popular Items</h4>
              <a href="menu.php?restaurant=lina&name=Lina Restaurant" class="view-all">View All →</a>
            </div>
            
            <div class="preview-items">
              <div class="preview-item">
                <div class="item-name">Kitfo Special</div>
                <div class="item-price">$13.99</div>
              </div>
              <div class="preview-item">
                <div class="item-name">Shiro Wat</div>
                <div class="item-price">$8.99</div>
              </div>
              <div class="preview-item">
                <div class="item-name">Fasting Food Platter</div>
                <div class="item-price">$9.99</div>
              </div>
            </div>
            
            <div class="restaurant-actions">
              <button class="view-menu-btn" onclick="window.location.href='menu.php?restaurant=lina&name=Lina Restaurant'">View Full Menu</button>
              <button class="order-btn" onclick="window.location.href='menu.php?restaurant=lina&name=Lina Restaurant'">Order Now</button>
            </div>
          </div>
        </div>

        <!-- Central Restaurant -->
        <div class="restaurant-card" id="central">
          <div class="restaurant-header">
            <div class="restaurant-image">
              <img src="Asset/Images/Central.jpg" alt="Central Restaurant">
              <div class="restaurant-rating">4.3 ★</div>
            </div>
            <div class="restaurant-info">
              <h3>Central Restaurant</h3>
              <div class="restaurant-meta">
                <span class="cuisine-type">Mixed • Fast Food • Ethiopian</span>
                <span class="delivery-info">
                  <i class="fas fa-motorcycle"></i> 15-25 min • $1.49 delivery
                </span>
              </div>
              <p>Quick and delicious meals perfect for busy days and casual dining.</p>
              <div class="features-list">
                <span class="feature-tag">⚡ Fast Service</span>
                <span class="feature-tag">💰 Budget Friendly</span>
                <span class="feature-tag">🍔 Fast Food</span>
              </div>
            </div>
          </div>
          
          <div class="restaurant-menu-preview">
            <div class="preview-header">
              <h4>Popular Items</h4>
              <a href="menu.php?restaurant=central&name=Central Restaurant" class="view-all">View All →</a>
            </div>
            
            <div class="preview-items">
              <div class="preview-item">
                <div class="item-name">Burger & Fries Combo</div>
                <div class="item-price">$7.99</div>
              </div>
              <div class="preview-item">
                <div class="item-name">Cheese Pizza</div>
                <div class="item-price">$9.99</div>
              </div>
              <div class="preview-item">
                <div class="item-name">Quick Tibs</div>
                <div class="item-price">$10.99</div>
              </div>
            </div>
            
            <div class="restaurant-actions">
              <button class="view-menu-btn" onclick="window.location.href='menu.php?restaurant=central&name=Central Restaurant'">View Full Menu</button>
              <button class="order-btn" onclick="window.location.href='menu.php?restaurant=central&name=Central Restaurant'">Order Now</button>
            </div>
          </div>
        </div>

        <!-- Awetu Grand -->
        <div class="restaurant-card" id="awetu">
          <div class="restaurant-header">
            <div class="restaurant-image">
              <img src="Asset/Images/Awetu Grand.jpg" alt="Awetu Grand">
              <div class="restaurant-rating">4.7 ★</div>
            </div>
            <div class="restaurant-info">
              <h3>Awetu Grand</h3>
              <div class="restaurant-meta">
                <span class="cuisine-type">Ethiopian • Traditional • Luxury</span>
                <span class="delivery-info">
                  <i class="fas fa-motorcycle"></i> 30-40 min • $3.49 delivery
                </span>
              </div>
              <p>Luxury dining experience with premium ingredients and traditional recipes.</p>
              <div class="features-list">
                <span class="feature-tag">💎 Luxury</span>
                <span class="feature-tag">🍷 Fine Dining</span>
                <span class="feature-tag">🌟 Premium</span>
              </div>
            </div>
          </div>
          
          <div class="restaurant-menu-preview">
            <div class="preview-header">
              <h4>Popular Items</h4>
              <a href="menu.php?restaurant=awetu&name=Awetu Grand" class="view-all">View All →</a>
            </div>
            
            <div class="preview-items">
              <div class="preview-item">
                <div class="item-name">Special Tibs Platter</div>
                <div class="item-price">$16.99</div>
              </div>
              <div class="preview-item">
                <div class="item-name">Fresh Fish Platter</div>
                <div class="item-price">$14.99</div>
              </div>
              <div class="preview-item">
                <div class="item-name">Vegetable Combination</div>
                <div class="item-price">$11.99</div>
              </div>
            </div>
            
            <div class="restaurant-actions">
              <button class="view-menu-btn" onclick="window.location.href='menu.php?restaurant=awetu&name=Awetu Grand'">View Full Menu</button>
              <button class="order-btn" onclick="window.location.href='menu.php?restaurant=awetu&name=Awetu Grand'">Order Now</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section class="contact-feedback" id="contact">
    <div class="container">
      <h2 class="section-title">Get In Touch</h2>
      <p class="section-subtitle">Have questions about our restaurants? We're here to help!</p>
      
      <div class="contact-container">
        <!-- Contact Information -->
        <div class="contact-info">
          <h3>Contact Information</h3>
          <div class="info-item">
            <i class="fas fa-phone"></i>
            <div>
              <h4>Phone</h4>
              <span>+251 912 345 678</span>
            </div>
          </div>
          <div class="info-item">
            <i class="fas fa-envelope"></i>
            <div>
              <h4>Email</h4>
              <span>support@haradelivery.com</span>
            </div>
          </div>
          <div class="info-item">
            <i class="fas fa-map-marker-alt"></i>
            <div>
              <h4>Address</h4>
              <span>Jimma, Ethiopia</span>
            </div>
          </div>
          <div class="info-item">
            <i class="fas fa-clock"></i>
            <div>
              <h4>Working Hours</h4>
              <span>24/7 - Every Day</span>
            </div>
          </div>
        </div>

        <!-- Feedback Form -->
        <div class="feedback-form">
          <h3>Restaurant Inquiry</h3>
          <form action="php/process_feedback.php" method="POST">
            <div class="form-group">
              <input type="text" name="name" placeholder="Your Name" required>
            </div>
            <div class="form-group">
              <input type="email" name="email" placeholder="Your Email" required>
            </div>
            <div class="form-group">
              <select name="restaurant" required>
                <option value="">Select Restaurant</option>
                <option value="haile">Haile Resort</option>
                <option value="lina">Lina Restaurant</option>
                <option value="central">Central Restaurant</option>
                <option value="awetu">Awetu Grand</option>
              </select>
            </div>
            <div class="form-group">
              <textarea name="message" placeholder="Your message or question about the restaurant..." rows="5" required></textarea>
            </div>
            <button type="submit" class="btn">Send Inquiry</button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <?php include('Includes/footer.php'); ?>

  <script src="Asset/Js/restaurants.js"></script>
</body>
</html>