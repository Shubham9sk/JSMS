<?php
// Database Connection
$conn = new mysqli("localhost", "root", "", "jewelry_shop");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get filter values
$categoryFilter = isset($_GET['category']) ? $_GET['category'] : '';
$stockFilter = isset($_GET['stock']) ? $_GET['stock'] : '';

// Fetch distinct categories for dropdown
$categoryQuery = "SELECT DISTINCT category FROM products ORDER BY category ASC";
$categoryResult = $conn->query($categoryQuery);

// Build main query with filters
$sql = "SELECT * FROM products WHERE 1=1";
if (!empty($categoryFilter)) {
    $sql .= " AND category = '" . $conn->real_escape_string($categoryFilter) . "'";
}
if ($stockFilter === "in_stock") {
    $sql .= " AND stock_quantity > 0";
} elseif ($stockFilter === "out_of_stock") {
    $sql .= " AND stock_quantity = 0";
}
$sql .= " ORDER BY category, name";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Stock Report - Jewellery Shop</title>
    <link rel="stylesheet" href="../CSS\Admin\stock_report.css">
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
   

    <!-- Filter Section -->
    <form method="GET" class="filter-container">
        <div>
            <label>Category:</label>
            <select name="category">
                <option value="">All Categories</option>
                <?php
                if ($categoryResult->num_rows > 0) {
                    while ($cat = $categoryResult->fetch_assoc()) {
                        $selected = ($cat['category'] == $categoryFilter) ? "selected" : "";
                        echo "<option value='{$cat['category']}' $selected>{$cat['category']}</option>";
                    }
                }
                ?>
            </select>
        </div>

        <div>
            <label>Stock Status:</label>
            <select name="stock">
                <option value="">All</option>
                <option value="in_stock" <?php if ($stockFilter == "in_stock") echo "selected"; ?>>In Stock</option>
                <option value="out_of_stock" <?php if ($stockFilter == "out_of_stock") echo "selected"; ?>>Out of Stock</option>
            </select>
        </div>

        <button type="submit">🔍 Filter</button>
        <button type="button" onclick="window.location='stock_report.php'">♻️ Reset</button>
        <button   type="button" onclick="window.print()">🖨️ Print Stock Report</button>
    
    </form>
<br><br><br>
   
    <!-- Stock Report Table -->
     <h2>📦 Jewellery Stock Report</h2>
    <table>
        
        <tr>
            <th>ID</th>
            <th>Product Name</th>
            <th>Category</th>
            <th>Weight (g)</th>
            <th>Price (₹)</th>
            <th>Stock Quantity</th>
            <th>Description</th>
            <th>Image</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $stockStatus = $row['stock_quantity'] > 0 ? $row['stock_quantity'] : "<span style='color:red;'>Out of Stock</span>";
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['category']}</td>
                        <td>{$row['weight']}</td>
                        <td>₹{$row['price']}</td>
                        <td>{$stockStatus}</td>
                        <td>{$row['description']}</td>
                        <td>";
                echo $row['image'] ? "<img src='../uploads/{$row['image']}' alt='Product'>" : "No image";
                echo "</td>
                    </tr>";
            }
        } else {
            echo "<tr><td colspan='8' style='text-align:center; color:red; font-weight:bold;'>No products found for the selected filters</td></tr>";
        }

        $conn->close();
        ?>
    </table>

   


</body>
</html>
