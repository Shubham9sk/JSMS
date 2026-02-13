<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "jewelry_shop");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// File upload handling (optional)
$image = '';
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if ($check !== false) {
        $image = basename($_FILES['image']['name']);
        $targetDir = "../uploads/";
        $targetFilePath = $targetDir . $image;

        // Create uploads folder if it doesn't exist
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        if (!move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
            echo "Failed to move uploaded file.";
        }
    } else {
        echo "File is not an image.";
    }
}

// Get form values
$name = $_POST['name'];
$category = $_POST['category'];
$purity = $_POST['purity'];
$weight = $_POST['weight'];
$price = $_POST['price'];
$description = $_POST['description'];
$stock_quantity = $_POST['stock_quantity'];

// Prepare and bind
$stmt = $conn->prepare("INSERT INTO products (name, category, purity, weight, price, description, image, stock_quantity) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssdsssi", $name, $category, $purity, $weight, $price, $description, $image, $stock_quantity);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Product Saved</title>
<style>
  body {
    background: linear-gradient(135deg, #e6ec8dff, #d8e7f7ff);
    font-family: "Segoe UI", sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
  }

  .message-box {
    background: #fff;
    padding: 40px 60px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    text-align: center;
    max-width: 500px;
    width: 90%;
    animation: fadeIn 0.6s ease-in-out;
  }

  .message-box h2 {
    color: #2d3436;
    margin-bottom: 20px;
  }

  .message-box p {
    color: #555;
    margin-bottom: 25px;
    font-size: 16px;
  }

  .btn {
    display: inline-block;
    padding: 10px 18px;
    margin: 8px;
    border-radius: 8px;
    border: none;
    background: #dfe309ff;
    color: white;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s;
  }

  .btn:hover {
    background: #74b9ff;
    transform: translateY(-2px);
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
  }
</style>
</head>
<body>
  <div class="message-box">
    <?php
    if ($stmt->execute()) {
        echo "<h2>✅ Product Saved Successfully!</h2>";
        echo "<p>The product <strong>$name</strong> has been added to your inventory.</p>";
    } else {
        echo "<h2>❌ Error Occurred</h2>";
        echo "<p>" . htmlspecialchars($stmt->error) . "</p>";
    }

    $stmt->close();
    $conn->close();
    ?>
    <div>
      <a href='products.php' class='btn'>📦 View Products</a>
      <a href='admin_dashboard.php' class='btn'>🏠 Admin Dashboard</a>
      <a href='../PHP/add_product.php' class='btn'>➕ Add Another</a>
    </div>
  </div>
</body>
</html>
