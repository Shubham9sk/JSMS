<?php
session_start();
if (!isset($_SESSION["username"]) || $_SESSION["role"] !== "user") {
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$database = "jewelry_shop";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}




// Handle Add to Cart
if (isset($_POST['add_to_cart'])) {
    $productId = $_POST['product_id'];
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    if (!in_array($productId, $_SESSION['cart'])) {
        $_SESSION['cart'][] = $productId;
    }
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Dashboard</title>
  <link rel="stylesheet" href="../CSS/User/dashboard.css">

</head>
<body>

  <!-- Header -->
  <header class="main-header">
    <div class="logo">💎 JewelStore</div>
    <nav class="nav-links">
      <a href="dashboard.php">Home</a>
      <a href="user_Header_products.php">Products</a>
      <a href="about.php">About</a>
      <a href="contact.php">Contact Us</a>
     <!-- <a href="cart.php">🛒 Cart (<span id="cartCount"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></span>)</a> -->
     
      <a href="logout.php">Logout</a>
    </nav>

  </header>

  <!-- Hero -->
  <section class="hero">
    <h1>Welcome to <span>My Jewelry Store</span></h1>
    <p>Discover fine jewelry collections and shop your favorites.</p>
  </section>
<br>
  <!-- Jewellery Category Section -->
<section class="category-section">
  <h2 class="category-title">DIGNISSIM</h2>
  <div class="category-container">

    <a href="user_Header_products.php?category=Diamond" class="category-card">
      <img src="../IMAGE/2.jpg" alt="Diamond Jewellery">
      <div class="category-info">
        <h3>DIAMOND</h3>
        <p>JEWELLERY</p>
      </div>
    </a>

    <a href="user_Header_products.php?category=Gold" class="category-card">
      <img src="../IMAGE/images (3).jpeg" alt="Gold Jewellery">
      <div class="category-info">
        <h3>GOLD</h3>
        <p>JEWELLERY</p>
      </div>
    </a>

    <a href="user_Header_products.php?category=Gemstone" class="category-card">
      <img src="../IMAGE/GEMS-JEWELLERY-14-6-2024.jpg" alt="Gemstone Jewellery">
      <div class="category-info">
        <h3>GEMSTONE</h3>
        <p>JEWELLERY</p>
      </div>
    </a>

    <a href="user_Header_products.php?category=Silver" class="category-card">
      <img src="../IMAGE\logimg.jpg" alt="Silver Jewellery">
      <div class="category-info">
        <h3>SILVER</h3>
        <p>JEWELLERY & ARTICLES</p>
      </div>
    </a>

  </div>
</section>
<br>

<!-- Jewellery Carousel Section -->
<section class="jewellery-slider">
  <div class="slides">
    <div class="slide active">
      <img src="../IMAGE\s2.jpeg" alt="Earrings">
      <div class="slide-text">
        <h2> Necklaces </h2>
      </div>
    </div>

    <div class="slide">
      <img src="../IMAGE\s3.jpeg" alt="Necklace">
      <div class="slide-text">
        <h2>Diamonds</h2>
      </div>
    </div>

    <div class="slide">
      <img src="../IMAGE\s1.jpeg" alt="Bangles">
      <div class="slide-text">
        <h2> Necklace</h2>
      </div>
    </div>

    <div class="slide">
      <img src="../IMAGE\s5.jpeg" alt="Rings">
      <div class="slide-text">
        <h2>Earrings</h2>
      </div>
    </div>
  </div>

  <!-- Navigation Arrows -->
  <button class="prev">&#10094;</button>
  <button class="next">&#10095;</button>
</section>
<br>
<!-- Full-Width Jewellery Banner -->
<section class="jewellery-banner">
  <img src="../uploads\banner.png" alt="Jewellery Banner">
</section>
<br>

<!-- Jewellery Gallery Section -->
<section class="jewellery-gallery">
  <h2 class="gallery-title">Our Jewellery Offers</h2>
  
  <div class="gallery-container">

    <div class="gallery-card">
      <img src="..\IMAGE\Gold Necklace.jpeg" alt="Gold Necklace">
      <div class="gallery-info">
        <h3>Gold Necklace</h3>
        <p class="price">₹ 25,999 <span class="old-price">₹ 32,999</span></p>
        <p class="discount">20% OFF</p>
      </div>
    </div>

    <div class="gallery-card">
      <img src="..\IMAGE\Diamond Ring.jpeg" alt="Diamond Ring">
      <div class="gallery-info">
        <h3>Diamond Ring</h3>
        <p class="price">₹ 14,999 <span class="old-price">₹ 18,999</span></p>
        <p class="discount">21% OFF</p>
      </div>
    </div>

    <div class="gallery-card">
      <img src="..\IMAGE\Pearl Earrings.jpeg" alt="Pearl Earrings">
      <div class="gallery-info">
        <h3>Pearl Earrings</h3>
        <p class="price">₹ 7,499 <span class="old-price">₹ 9,999</span></p>
        <p class="discount">25% OFF</p>
      </div>
    </div>

    <div class="gallery-card">
      <img src="..\IMAGE\Silver Bangle.jpeg" alt="Silver Bangle">
      <div class="gallery-info">
        <h3>Silver Bangle</h3>
        <p class="price">₹ 4,999 <span class="old-price">₹ 6,999</span></p>
        <p class="discount">28% OFF</p>
      </div>
    </div>

  </div>
</section>
<br>  
 
 <!-- Gallery Images -->
  <div style="text-align: center;">
    
    <img src="../IMAGE/1.jpg" alt="Jewelry 1" height="500" width="1200" id="i1"> <br>
    <img src="../IMAGE/2.jpg" alt="Jewelry 2" height="500" width="1200" id="i1"> <br>
    <img src="../IMAGE/3.jpg" alt="Jewelry 3" height="500" width="1200" id="i1"> <br>
    <img src="../IMAGE/4.jpeg" alt="Jewelry 4" height="500" width="1200" id="i1"><br>
  </div>
 <script src="../JS\User_Dashbord.js"></script>
  <!-- Footer -->
  <footer>
    <p>© 2025 My Jewelry Store. All rights reserved.</p>
  </footer>
</body>
</html>
    