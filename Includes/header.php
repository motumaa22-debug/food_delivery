<?php
// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
?>

<header>
  <div class="logo">
   <img src="Asset/Images/Logo.png" alt="Hara Delivery Logo" width="170px">
  </div>

  <nav>
    <ul>
      <li><a href="index.php">Home</a></li>

      <!-- Menu Dropdown -->
      <li class="dropdown">
        <a href="menu.php#menu">Menu <i class="fa-solid fa-angle-down"></i></a>
        <div class="dropdown-content">
          <a href="menu.php#menu" class="dropdown-item">
            <img src="Asset/Images/Delicious Food.jpg" alt="Food">
            <span>Food</span>
          </a>
          <a href="menu.php#menu" class="dropdown-item">
            <img src="Asset/Images/Drinks.jpg" alt="Drink">
            <span>Drink</span>
          </a>
          <a href="menu.php#menu" class="dropdown-item">
            <img src="Asset/Images/Sweet Dessert.jpg" alt="Dessert">
            <span>Dessert</span>
          </a>
          <a href="menu.php#menu" class="dropdown-item">
            <img src="Asset/Images/Traditional.jpg" alt="Traditional">
            <span>Traditional Food</span>
          </a>
        </div>
      </li>

      <!-- Restaurants Dropdown -->
      <li class="dropdown">
        <a href="restaurants.php">Restaurants <i class="fa-solid fa-angle-down"></i></a>
        <div class="dropdown-content">
          <a href="restaurants.php#haile" class="dropdown-item">
            <img src="Asset/Images/Haile Resort.jpg" alt="Restaurant">
            <span>Haile Resort</span>
          </a>
          <a href="restaurants.php#lina" class="dropdown-item">
            <img src="Asset/Images/Lina.jpg" alt="Restaurant">
            <span>Lina</span>
          </a>
          <a href="restaurants.php#central" class="dropdown-item">
            <img src="Asset/Images/Central.jpg" alt="Restaurant">
            <span>Central</span>
          </a>
          <a href="restaurants.php#awetu" class="dropdown-item">
            <img src="Asset/Images/Awetu Grand.jpg" alt="Restaurant">
            <span>Awetu Grand</span>
          </a>
        </div>
      </li>

      <!-- Contact Dropdown -->
      <li class="dropdown">
        <a href="index.php#contact" class="dropbtn">Contact <i class="fa-solid fa-angle-down"></i></a>
        <div class="dropdown-content contact-dropdown">
          <a href="mailto:support@haradelivery.com" class="contact-option">
            <i class="fa-solid fa-envelope"></i>
            <span>Email Us</span>
          </a>
          <a href="tel:+251912345678" class="contact-option">
            <i class="fa-solid fa-phone"></i>
            <span>Call Support</span>
          </a>
          <a href="index.php#contact" class="contact-option">
            <i class="fa-solid fa-location-dot"></i>
            <span>Find Us</span>
          </a>
          <a href="https://wa.me/251912345678" class="contact-option">
            <i class="fa-brands fa-whatsapp"></i>
            <span>Chat on WhatsApp</span>
          </a>
        </div>
      </li>
    </ul>
  </nav>

  <div class="icons">
    <?php if ($isLoggedIn): ?>
      <!-- User is logged in - show profile and logout -->
      <div class="dropdown">
        <a href="#" class="user-profile">
          <i class="fa-solid fa-user"></i>
          <span>Hi, <?php echo $_SESSION['full_name']; ?></span>
        </a>
        <div class="dropdown-content user-dropdown">
          <a href="profile.php"><i class="fa-solid fa-user"></i> My Profile</a>
          <a href="orders.php"><i class="fa-solid fa-receipt"></i> My Orders</a>
          <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
      </div>
    <?php else: ?>
      <!-- User is not logged in - show login/register -->
      <a href="login.php" class="login-btn">
        <i class="fa-solid fa-user"></i>
        <span>Login</span>
      </a>
    <?php endif; ?>
    
    <a href="cart.php"><i class="fa-solid fa-cart-shopping"></i></a>
  </div>
</header>