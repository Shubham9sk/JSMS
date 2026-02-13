<?php
session_start();

$conn = new mysqli("localhost", "root", "", "jewelry_shop");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Capture filters from GET request
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$purity = isset($_GET['purity']) ? trim($_GET['purity']) : '';

// Base query
$sql = "SELECT * FROM products WHERE 1";

// Apply filters dynamically
if ($search !== '') {
    $searchEsc = $conn->real_escape_string($search);
    $sql .= " AND (name LIKE '%$searchEsc%' OR description LIKE '%$searchEsc%')";
}

if ($category !== '') {
    $categoryEsc = $conn->real_escape_string($category);
    $sql .= " AND category = '$categoryEsc'";
}

if ($purity !== '') {
    $purityEsc = $conn->real_escape_string($purity);
    $sql .= " AND purity = '$purityEsc'";
}

$sql .= " ORDER BY id DESC"; // optional sorting by newest first

$result = $conn->query($sql);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products</title>
    <link rel="stylesheet" href="../CSS\Admin\Product.css">
    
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


<br><br><br><br><br>

<!-- ===== Filter Section ===== -->
<form method="GET" class="filter-form">
    <input type="text" name="search" placeholder="🔍 Search by name or description" 
           value="<?php echo htmlspecialchars($search); ?>">

    <select name="category">
        <option value="">All Categories</option>
        <option value="GOLD" <?php if ($category == 'GOLD') echo 'selected'; ?>>GOLD</option>
        <option value="SILVER" <?php if ($category == 'SILVER') echo 'selected'; ?>>SILVER</option>
        <option value="DIAMOND" <?php if ($category == 'DIAMOND') echo 'selected'; ?>>DIAMOND</option>
        <option value="GEMSTONE" <?php if ($category == 'GEMSTONE') echo 'selected'; ?>>GEMSTONE</option>
    </select>

    <select name="purity">
        <option value="">All Purities</option>
        <option value="18K" <?php if ($purity == '18K') echo 'selected'; ?>>18K</option>
        <option value="20K" <?php if ($purity == '20K') echo 'selected'; ?>>20K</option>
        <option value="22K" <?php if ($purity == '22K') echo 'selected'; ?>>22K</option>
        <option value="24K" <?php if ($purity == '24K') echo 'selected'; ?>>24K</option>
    </select>

    <button type="submit">Apply Filter</button>

    <!-- ✅ FIXED RESET BUTTON -->
    <a href="<?php echo basename(__FILE__); ?>" class="reset-btn">Reset</a>
     <button type="button" onclick="window.print()">🖨️ Print Page</button>
</form>

<h2>Jewellery Products</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Category</th>
        <th>Purity</th>
        <th>Weight</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Description</th>
        <th>Image</th>
        <th>Actions</th>
    </tr>

    <?php
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>" . htmlspecialchars($row['name']) . "</td>
                    <td>{$row['category']}</td>
                    <td>{$row['purity']}</td>
                    <td>{$row['weight']}</td>
                    <td>₹{$row['price']}</td>
                    <td>{$row['stock_quantity']}</td>
                    <td>" . htmlspecialchars($row['description']) . "</td>
                    <td>";
            echo $row['image'] ? "<img src='../uploads/{$row['image']}' alt='Product'>" : "No image";
            echo "</td>
                    <td class='actions'>
                        <a href='edit_product.php?id={$row['id']}'>Edit</a>
                        <a href='delete_product.php?id={$row['id']}' onclick=\"return confirm('Are you sure you want to delete this product?');\">Delete</a>
                    </td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='10'>No products found</td></tr>";
    }
    $conn->close();
    ?>
</table>

</body>
</html>
