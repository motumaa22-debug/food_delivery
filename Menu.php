<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menu - Hara Delivery</title>
  <meta http-equiv="Content-Security-Policy" content="script-src 'self' 'unsafe-inline'">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <link rel="stylesheet" href="Asset/Css/style.css">
</head>
<body>

  <?php include('Includes/header.php'); ?>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <h1>Our Delicious Menu</h1>
      <p>Choose from a variety of dishes and drinks, all freshly prepared.</p>
      <a href="#menu" class="btn">Browse Menu</a>
    </div>
  </section>

  <!-- Menu Categories -->
  <section id="menu" class="menu-section">
    <div class="container">
      <div class="menu-header">
        <h2 class="section-title">Our Menu</h2>
        <p class="section-subtitle">Discover our wide range of delicious options</p>
      </div>
      
      <div class="menu-categories">
        <button class="category-btn active" data-category="all">All Items</button>
        <button class="category-btn" data-category="food">Food</button>
        <button class="category-btn" data-category="drinks">Drinks</button>
        <button class="category-btn" data-category="dessert">Dessert</button>
        <button class="category-btn" data-category="traditional">Traditional</button>
      </div>

      <!-- Menu Items -->
      <div class="menu-items">
        <!-- Food Items (6 items) -->
        <div class="menu-item" data-category="food">
          <div class="item-image">
            <img src="Asset/Images/Pizza.jpg" alt="Margherita Pizza">
          </div>
          <div class="item-info">
            <h3>Pizza</h3>
            <p>Fresh tomato sauce, mozzarella, and basil on thin crust</p>
            <div class="item-price">$12.99</div>
            <button class="add-to-cart">Add to Cart</button>
          </div>
        </div>

        <div class="menu-item" data-category="food">
          <div class="item-image">
            <img src="Asset/Images/Burger.jpg" alt="Classic Burger">
          </div>
          <div class="item-info">
            <h3>Classic Burger</h3>
            <p>Juicy beef patty with fresh vegetables and special sauce</p>
            <div class="item-price">$9.99</div>
            <button class="add-to-cart">Add to Cart</button>
          </div>
        </div>

        <div class="menu-item" data-category="food">
          <div class="item-image">
            <img src="Asset/Images/Lazagna.jpg" alt="Beef Lasagna">
          </div>
          <div class="item-info">
            <h3>Beef Lasagna</h3>
            <p>Layered pasta with beef, cheese, and tomato sauce</p>
            <div class="item-price">$14.99</div>
            <button class="add-to-cart">Add to Cart</button>
          </div>
        </div>

        <div class="menu-item" data-category="food">
          <div class="item-image">
            <img src="Asset/Images/Arosto.jpg" alt="Chicken Arosto">
          </div>
          <div class="item-info">
            <h3>Chicken Arosto</h3>
            <p>Grilled chicken with herbs and roasted vegetables</p>
            <div class="item-price">$13.99</div>
            <button class="add-to-cart">Add to Cart</button>
          </div>
        </div>

        <div class="menu-item" data-category="food">
          <div class="item-image">
            <img src="Asset/Images/Macaroni.jpg" alt="Macaroni">
          </div>
          <div class="item-info">
            <h3>Macaroni</h3>
            <p>Rich, creamy cheddar cheese sauce with perfectly cooked elbow macaroni</p>
            <div class="item-price">$11.99</div>
            <button class="add-to-cart">Add to Cart</button>
          </div>
        </div>

        <div class="menu-item" data-category="food">
          <div class="item-image">
            <img src="Asset/Images/Fish.jpg" alt="Roasted Fish">
          </div>
          <div class="item-info">
            <h3>Grilled Salmon</h3>
            <p>Fresh fish roasted with lemon, thyme, and rosemary, served with seasonal vegetables</p>
            <div class="item-price">$16.99</div>
            <button class="add-to-cart">Add to Cart</button>
          </div>
        </div>

        <!-- Drinks Items (6 items) -->
        <div class="menu-item" data-category="drinks">
          <div class="item-image">
            <img src="Asset/Images/Coca Cola.jpg" alt="Coca Cola">
          </div>
          <div class="item-info">
            <h3>Coca Cola</h3>
            <p>Refreshing classic cola drink</p>
            <div class="item-price">$2.50</div>
            <button class="add-to-cart">Add to Cart</button>
          </div>
        </div>

        <div class="menu-item" data-category="drinks">
          <div class="item-image">
            <img src="Asset/Images/Pepsi.jpg" alt="Pepsi">
          </div>
          <div class="item-info">
            <h3>Pepsi</h3>
            <p>Classic Pepsi cola drink</p>
            <div class="item-price">$2.50</div>
            <button class="add-to-cart">Add to Cart</button>
          </div>
        </div>

        <div class="menu-item" data-category="drinks">
          <div class="item-image">
            <img src="Asset/Images/Guder Wine.jpg" alt="Guder Wine">
          </div>
          <div class="item-info">
            <h3>Guder Wine</h3>
            <p>Local Ethiopian honey wine</p>
            <div class="item-price">$8.99</div>
            <button class="add-to-cart">Add to Cart</button>
          </div>
        </div>

        <div class="menu-item" data-category="drinks">
          <div class="item-image">
            <img src="Asset/Images/Waliya.jpg" alt="Waliya Beer">
          </div>
          <div class="item-info">
            <h3>Waliya Beer</h3>
            <p>Best beer</p>
            <div class="item-price">$4.99</div>
            <button class="add-to-cart">Add to Cart</button>
          </div>
        </div>

        <div class="menu-item" data-category="drinks">
          <div class="item-image">
            <img src="Asset/Images/Heineken.jpg" alt="Heineken Bee">
          </div>
          <div class="item-info">
            <h3>Heineken Beer</h3>
            <p>100% natural squeezed orange juice</p>
            <div class="item-price">$3.99</div>
            <button class="add-to-cart">Add to Cart</button>
          </div>
        </div>

        <div class="menu-item" data-category="drinks">
          <div class="item-image">
            <img src="Asset/Images/Habesha Beer.jpg" alt="Habesha Beer">
          </div>
          <div class="item-info">
            <h3>Habesha Beer</h3>
            <p>Premium Ethiopian beer with a light body and clean finish</p>
            <div class="item-price">$5.99</div>
            <button class="add-to-cart">Add to Cart</button>
          </div>
        </div>

        <!-- Dessert Items (6 items) -->
        <div class="menu-item" data-category="dessert">
          <div class="item-image">
            <img src="Asset/Images/Chocolate Cake.jpg" alt="Chocolate Cake">
          </div>
          <div class="item-info">
            <h3>Chocolate Cake</h3>
            <p>Rich chocolate cake with chocolate frosting</p>
            <div class="item-price">$6.99</div>
            <button class="add-to-cart">Add to Cart</button>
          </div>
        </div>

        <div class="menu-item" data-category="dessert">
          <div class="item-image">
            <img src="Asset/Images/Vanilla Ice Cream.webp" alt="Vanilla Ice Cream">
          </div>
          <div class="item-info">
            <h3>Vanilla Ice Cream</h3>
            <p>Homemade vanilla bean ice cream</p>
            <div class="item-price">$4.99</div>
            <button class="add-to-cart">Add to Cart</button>
          </div>
        </div>

        <div class="menu-item" data-category="dessert">
          <div class="item-image">
            <img src="Asset/Images/Donuts.jpg" alt="Donuts">
          </div>
          <div class="item-info">
            <h3>Donuts</h3>
            <p>Light and fluffy donut with a sweet, shiny glaze coating</p>
            <div class="item-price">$7.99</div>
            <button class="add-to-cart">Add to Cart</button>
          </div>
        </div>

        <div class="menu-item" data-category="dessert">
          <div class="item-image">
            <img src="Asset/Images/Tiramisu.jpg" alt="Tiramisu">
          </div>
          <div class="item-info">
            <h3>Tiramisu</h3>
            <p>Classic Italian coffee-flavored dessert</p>
            <div class="item-price">$8.99</div>
            <button class="add-to-cart">Add to Cart</button>
          </div>
        </div>

        <div class="menu-item" data-category="dessert">
          <div class="item-image">
            <img src="Asset/Images/Cheese Cake.jpg" alt="Cheese Cake">
          </div>
          <div class="item-info">
            <h3>Cheese Cake</h3>
            <p>Classic rich and dense cheesecake with a graham cracker crust</p>
            <div class="item-price">$5.99</div>
            <button class="add-to-cart">Add to Cart</button>
          </div>
        </div>

        <div class="menu-item" data-category="dessert">
          <div class="item-image">
            <img src="Asset/Images/Cup Cake.jpg" alt="Cup Cake">
          </div>
          <div class="item-info">
            <h3>Cup Cake</h3>
            <p>Classic vanilla cupcake with creamy buttercream frosting</p>
            <div class="item-price">$6.99</div>
            <button class="add-to-cart">Add to Cart</button>
          </div>
        </div>

        <!-- Traditional Items (6 items) -->
        <div class="menu-item" data-category="traditional">
          <div class="item-image">
            <img src="Asset/Images/Traditional.jpg" alt="Injera with Doro Wat">
          </div>
          <div class="item-info">
            <h3>Injera with Doro Wat</h3>
            <p>Traditional Ethiopian chicken stew with injera</p>
            <div class="item-price">$12.99</div>
            <button class="add-to-cart">Add to Cart</button>
          </div>
        </div>

        <div class="menu-item" data-category="traditional">
          <div class="item-image">
            <img src="Asset/Images/Tibis.jpg" alt="Beef Tibs">
          </div>
          <div class="item-info">
            <h3>Beef Tibs</h3>
            <p>Sautéed beef with onions, herbs, and spices</p>
            <div class="item-price">$14.99</div>
            <button class="add-to-cart">Add to Cart</button>
          </div>
        </div>

        <div class="menu-item" data-category="traditional">
          <div class="item-image">
            <img src="Asset/Images/Kitfo2.jpg" alt="Kitfo">
          </div>
          <div class="item-info">
            <h3>Kitfo</h3>
            <p>Minced beef with mitmita and clarified butter</p>
            <div class="item-price">$13.99</div>
            <button class="add-to-cart">Add to Cart</button>
          </div>
        </div>

        <div class="menu-item" data-category="traditional">
          <div class="item-image">
            <img src="Asset/Images/Shiro.jpg" alt="Shiro">
          </div>
          <div class="item-info">
            <h3>Shiro Wat</h3>
            <p>Chickpea stew with berbere and spices</p>
            <div class="item-price">$9.99</div>
            <button class="add-to-cart">Add to Cart</button>
          </div>
        </div>

        <div class="menu-item" data-category="traditional">
          <div class="item-image">
            <img src="Asset/Images/Beyayinet.jpg" alt="Beyayinet">
          </div>
          <div class="item-info">
            <h3>Beyayinet</h3>
            <p>Colorful combination of lentil, chickpea, and vegetable stews served on injera</p>
            <div class="item-price">$11.99</div>
            <button class="add-to-cart">Add to Cart</button>
          </div>
        </div>

        <div class="menu-item" data-category="traditional">
          <div class="item-image">
            <img src="Asset/Images/Siga Firfir.jpg" alt="Fasting Food">
          </div>
          <div class="item-info">
            <h3>Siga Firfir</h3>
            <p>Shredded injera soaked in spicy beef sauce with berbere and spices</p>
            <div class="item-price">$10.99</div>
            <button class="add-to-cart">Add to Cart</button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section class="contact-feedback" id="contact">
    <div class="container">
      <h2 class="section-title">Get In Touch</h2>
      <p class="section-subtitle">Have questions about our menu? We're here to help!</p>
      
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
          <h3>Menu Inquiry</h3>
          <form action="php/process_feedback.php" method="POST">
            <div class="form-group">
              <input type="text" name="name" placeholder="Your Name" required>
            </div>
            <div class="form-group">
              <input type="email" name="email" placeholder="Your Email" required>
            </div>
            <div class="form-group">
              <select name="subject" required>
                <option value="">Select Subject</option>
                <option value="allergy">Allergy Information</option>
                <option value="ingredients">Ingredient Questions</option>
                <option value="special">Special Requests</option>
                <option value="other">Other</option>
              </select>
            </div>
            <div class="form-group">
              <textarea name="message" placeholder="Your questions about our menu..." rows="5" required></textarea>
            </div>
            <button type="submit" class="btn">Send Inquiry</button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <?php include('Includes/footer.php'); ?>

  <script src="Asset/Js/script.js"></script>
</body>
</html>