<?php
$conn = new mysqli("localhost", "root", "", "jewelry_shop");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();
} else {
    die("Product ID not provided.");
}

if (!$product) {
    die("Product not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link rel="stylesheet" href="../CSS/Admin/edit_product.css">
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

<!-- Keeps content from hiding behind header -->
<div class="header-space"></div>

<div class="container">
    <h2>Edit Product</h2>

    <form action="update_product.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= htmlspecialchars($product['id']) ?>">

        <label for="name">Product Name</label>
        <input type="text" name="name" id="name" value="<?= htmlspecialchars($product['name']) ?>" required>

        <label for="category">Category</label>
        <select name="category" id="category" required>
            <option value="">-- Select Category --</option>
            <option value="GOLD" <?= $product['category'] == 'GOLD' ? 'selected' : '' ?>>GOLD</option>
            <option value="SILVER" <?= $product['category'] == 'SILVER' ? 'selected' : '' ?>>SILVER</option>
            <option value="DIAMOND" <?= $product['category'] == 'DIAMOND' ? 'selected' : '' ?>>DIAMOND</option>
            <option value="GEMSTONE" <?= $product['category'] == 'GEMSTONE' ? 'selected' : '' ?>>GEMSTONE</option>
        </select>

        <label for="purity">Purity</label>
        <select name="purity" id="purity" required>
            <option value="">-- Select Purity --</option>
            <option value="18K" <?= $product['purity'] == '18K' ? 'selected' : '' ?>>18K</option>
            <option value="20K" <?= $product['purity'] == '20K' ? 'selected' : '' ?>>20K</option>
            <option value="22K" <?= $product['purity'] == '22K' ? 'selected' : '' ?>>22K</option>
            <option value="24K" <?= $product['purity'] == '24K' ? 'selected' : '' ?>>24K</option>
        </select>

        <label for="weight">Weight (grams)</label>
        <input type="number" step="0.01" name="weight" id="weight" value="<?= htmlspecialchars($product['weight']) ?>">

        <label for="price">Price (₹)</label>
        <input type="number" step="0.01" name="price" id="price" value="<?= htmlspecialchars($product['price']) ?>" required>

        <label for="stock_quantity">Stock Quantity</label>
        <input type="number" name="stock_quantity" id="stock_quantity" value="<?= htmlspecialchars($product['stock_quantity']) ?>">

        <label for="description">Description</label>
        <textarea name="description" id="description"><?= htmlspecialchars($product['description']) ?></textarea>

        <label>Current Image</label><br>
        <?php if (!empty($product['image'])): ?>
            <img src="../uploads/<?= htmlspecialchars($product['image']) ?>" width="100" alt="Product Image"><br>
            <span class="current-image">(Current image shown above)</span>
        <?php else: ?>
            <span class="current-image">No image uploaded</span>
        <?php endif; ?>

        <label for="image">Upload New Image (optional)</label>
        <input type="file" name="image" id="image" accept="image/*">

        <button type="submit">Update Product</button>
        <a href="products.php">← Back to Products</a>
    </form>
</div>

</body>
</html>

<?php $conn->close(); ?>
