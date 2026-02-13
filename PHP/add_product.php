<?php
session_start();

if (!isset($_SESSION["username"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product | Admin</title>
   <style>/* ===== Reset ===== */
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

/* ===== Body ===== */
body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
 background: linear-gradient(135deg, #e7f157ff, #d8e7f7ff);
  min-height: 100vh;
}

/* ===== Header ===== */
.main-header {
  width: 100%;
  background: linear-gradient(90deg, #272726, #a3d7f1);
  color: #fff;
  padding: 15px 35px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  position: sticky;
  top: 0;
  z-index: 1000;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
}

/* Logo */
.logo {
  font-size: 22px;
  font-weight: 700;
  letter-spacing: 1px;
}

/* Nav Links */
.nav-links {
  display: flex;
  align-items: center;
  gap: 18px;
}

.nav-links a {
  color: white;
  text-decoration: none;
  font-weight: 500;
  transition: color 0.3s ease;
}

.nav-links a:hover {
  color: #ffd700;
}

/* Welcome text */
.welcome {
  color: #fff;
  font-style: italic;
  font-size: 14px;
}

/* Logout Button */
.logout-btn {
  background: #f44336;
  padding: 6px 12px;
  border-radius: 5px;
  color: white;
  text-decoration: none;
  font-weight: 500;
  transition: background 0.3s ease, transform 0.2s ease;
}

.logout-btn:hover {
  background: #d32f2f;
  transform: translateY(-2px);
}

/* ===== Main Container ===== */
.container {
  width: 100%;
  max-width: 480px;
  background-color: #ffffff;
  border-radius: 15px;
  padding: 30px;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
  margin: 60px auto;
}

/* ===== Heading ===== */
.container h2 {
  text-align: center;
  color: #2d3436;
  margin-bottom: 25px;
  font-size: 24px;
  font-weight: 600;
  border-bottom: 2px solid #3a7bd5;
  display: inline-block;
  width: 100%;
  padding-bottom: 5px;
}

/* ===== Labels ===== */
form label {
  display: block;
  margin-bottom: 6px;
  font-weight: 600;
  color: #636e72;
  font-size: 14px;
}

/* ===== Input Fields ===== */
form input[type="text"],
form input[type="number"],
form input[type="file"],
form select,
form textarea {
  width: 100%;
  padding: 12px 14px;
  border-radius: 10px;
  border: 1px solid #b2bec3;
  margin-bottom: 15px;
  font-size: 14px;
  transition: 0.3s all;
}

form input:focus,
form select:focus,
form textarea:focus {
  border-color: #0984e3;
  box-shadow: 0 0 10px rgba(9, 132, 227, 0.2);
  outline: none;
}

/* ===== Textarea ===== */
textarea {
  min-height: 80px;
  resize: vertical;
}

/* ===== Submit Button ===== */
button {
  width: 100%;
  padding: 14px;
  background-color: #e0e775;
  color: rgb(10, 10, 10);
  font-size: 16px;
  font-weight: 600;
  border: none;
  border-radius: 12px;
  cursor: pointer;
  transition: all 0.3s ease;
}

button:hover {
  background-color: #e1fa00;
  transform: translateY(-2px);
}

/* ===== Back Link ===== */
.container a {
  display: block;
  text-align: center;
  margin-top: 12px;
  color: #0984e3;
  text-decoration: none;
  font-weight: 500;
}

.container a:hover {
  text-decoration: underline;
}

/* ===== Responsive ===== */
@media (max-width: 600px) {
  .main-header {
    flex-direction: column;
    align-items: flex-start;
    padding: 10px 20px;
  }

  .nav-links {
    flex-wrap: wrap;
    gap: 10px;
  }

  .container {
    margin: 30px 15px;
    padding: 20px;
  }

  .container h2 {
    font-size: 20px;
  }
}

    </style>
</head>
<body>

<!-- ===== Header Section ===== -->
<header class="main-header">
    <div class="logo">💎 Jewellery Store </div>
     <span class="welcome">Welcome, <?php echo htmlspecialchars($_SESSION["username"] ?? "Admin"); ?></span>
    <nav class="nav-links">
        <a href="../PHP/admin_dashboard.php">🏠 Home</a>
        <a href="javascript:history.back()">⬅ Back</a>
        <a href="../PHP/logout.php" class="logout-btn">🚪 Logout</a>
    </nav>
</header>

<!-- ===== Main Container ===== -->
<div class="container">
    <h2>➕ Add New Product</h2>

    <form action="save_product.php" method="post" enctype="multipart/form-data">
      
        <div>
            <label for="name">Product Name</label>
            <input type="text" name="name" id="name" placeholder="Enter product name" required>
        </div>

        <div>
            <label for="category">Category</label>
            <select name="category" id="category" required>
                <option value="">-- Select Category --</option>
                <option value="GOLD">GOLD</option>
                <option value="SILVER">SILVER</option>
                <option value="DIAMOND">DIAMOND</option>
                <option value="GEMSTONE">GEMSTONE</option>
            </select>
        </div>

        <div>
            <label for="purity">Purity</label>
            <select name="purity" id="purity" required>
                <option value="">-- Select Purity --</option>
                <option value="18K">18K</option>
                <option value="20K">20K</option>
                <option value="22K">22K</option>
                <option value="24K">24K</option>
            </select>
        </div>

        <div>
            <label for="weight">Weight (grams)</label>
            <input type="number" step="0.01" name="weight" id="weight" placeholder="Enter weight">
        </div>

        <div>
            <label for="price">Price (₹)</label>
            <input type="number" step="0.01" name="price" id="price" placeholder="Enter price" required>
        </div>

        <div class="full-width">
            <label for="description">Description</label>
            <textarea name="description" id="description" placeholder="Enter product description"></textarea>
        </div>

        <div>
            <label for="image">Upload Image</label>
            <input type="file" name="image" id="image" accept="image/*">
        </div>

        <div>
            <label for="stock_quantity">Stock Quantity</label>
            <input type="number" name="stock_quantity" id="stock_quantity" placeholder="Enter stock quantity">
        </div>

        <button type="submit">💾 Save Product</button>
      
    </form>
</div>

</body>
</html>
