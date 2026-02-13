<?php
// Database Connection
$conn = new mysqli("localhost", "root", "", "jewelry_shop");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form values
$id = intval($_POST['id']);
$name = $_POST['name'];
$category = $_POST['category'];
$purity = $_POST['purity']; // ✅ Added purity
$weight = $_POST['weight'];
$price = $_POST['price'];
$stock_quantity = $_POST['stock_quantity'];
$description = $_POST['description'];

// ✅ Image update logic
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $image = basename($_FILES['image']['name']);
    $targetDir = "../uploads/";
    $targetFile = $targetDir . $image;

    // Move uploaded file
    if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
        // Update including image
        $sql = "UPDATE products 
                SET name=?, category=?, purity=?, weight=?, price=?, stock_quantity=?, description=?, image=? 
                WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssddsssi", $name, $category, $purity, $weight, $price, $stock_quantity, $description, $image, $id);
    } else {
        die("❌ Failed to upload image.");
    }
} else {
    // Update without image
    $sql = "UPDATE products 
            SET name=?, category=?, purity=?, weight=?, price=?, stock_quantity=?, description=? 
            WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssddssi", $name, $category, $purity, $weight, $price, $stock_quantity, $description, $id);
}

// ✅ Execute query
if ($stmt->execute()) {
    echo "<script>
            alert('✅ Product updated successfully!');
            window.location.href = 'products.php';
          </script>";
} else {
    echo "❌ Update failed: " . $stmt->error;
}

// Close resources
$stmt->close();
$conn->close();
?>
