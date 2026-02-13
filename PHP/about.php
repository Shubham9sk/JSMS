<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Us | My Jewelry Store</title>
  <link rel="stylesheet" href="../CSS/User/dashboard.css">

   <link rel="stylesheet" href="../CSS\User\about.css">
</head>
<body>

 <!-- ===== Header Section ===== -->
  <header class="main-header">
       <div>💎 Jewellery Store </div> 
      <span class="welcome">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
      <nav class="nav-links">
          <a href="../PHP/dashboard.php">🏠 Home</a>
          <a href="javascript:history.back()">⬅ Back</a>
          <a href="../PHP/logout.php" class="logout-btn">🚪 Logout</a>
      </nav>
  </header>

<!-- About Section -->
<section class="about-section">
  <h1>About Our Store</h1>
  <p>
    Welcome to My Jewelry Store, where elegance meets craftsmanship.  
    We believe that jewelry is more than just an accessory — it's a story, a memory, and a form of self-expression.
  </p>
  <p>
    Our mission is to offer stunning pieces that not only elevate your style but also capture life’s most meaningful moments.
    Each creation combines timeless design with high-quality materials, ensuring you shine wherever you go.
  </p>
  <p>
    Whether you're looking for a heartfelt gift, engagement jewelry, or something unique for yourself,
    our collections of <strong>rings, necklaces, bracelets, and earrings</strong> are crafted to perfection with love.
  </p>
  <p>
    Thank you for being a part of our journey — where every sparkle tells a story. ✨
  </p>
</section>

<!-- Footer -->
<footer>
  <p>© 2025 My Jewelry Store. All rights reserved. | <a href="contact.php">Contact Us</a></p>
</footer>

</body>
</html>
