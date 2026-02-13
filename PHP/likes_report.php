<?php
session_start();

// ✅ Admin authentication check
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include 'config.php';

// ✅ First, get columns from 'likes' table
$like_date_column = null;
$columns_result = $conn->query("SHOW COLUMNS FROM likes");
if ($columns_result) {
    while ($col = $columns_result->fetch_assoc()) {
        $name = strtolower($col['Field']);
        if (in_array($name, ['like_date', 'created_at', 'liked_at', 'timestamp', 'date'])) {
            $like_date_column = $name;
            break;
        }
    }
}

// ✅ Build dynamic query based on available columns
if ($like_date_column) {
    $sql = "
        SELECT 
            u.username,
            p.id AS product_id,
            p.name AS product_name,
            p.category AS product_category,
            p.price AS product_price,
            l.$like_date_column AS liked_on
        FROM likes l
        JOIN users u ON l.user_id = u.id
        JOIN products p ON l.product_id = p.id
        ORDER BY l.id DESC
    ";
} else {
    // If no date column exists
    $sql = "
        SELECT 
            u.username,
            p.id AS product_id,
            p.name AS product_name,
            p.category AS product_category,
            p.price AS product_price
        FROM likes l
        JOIN users u ON l.user_id = u.id
        JOIN products p ON l.product_id = p.id
        ORDER BY l.id DESC
    ";
}

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Likes Report — Admin</title>
    <link rel="stylesheet" href="../CSS\Admin\likes_report.css">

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

    <h1>💎 Product Likes Report</h1>

    <table>
        <thead>
            <tr>
                <th>Username</th>
                <th>Product ID</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Price (₹)</th>
                <?php if ($like_date_column) echo "<th>Liked On</th>"; ?>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td data-label='Username'>" . htmlspecialchars($row['username']) . "</td>
                        <td data-label='Product ID'>" . htmlspecialchars($row['product_id']) . "</td>
                        <td data-label='Product Name'>" . htmlspecialchars($row['product_name']) . "</td>
                        <td data-label='Category'>" . htmlspecialchars($row['product_category'] ?? 'N/A') . "</td>
                        <td data-label='Price'>₹" . htmlspecialchars($row['product_price']) . "</td>";
                    
                    if ($like_date_column) {
                        echo "<td data-label='Liked On'>" . htmlspecialchars($row['liked_on']) . "</td>";
                    }

                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' class='no-data'>No likes found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>

<?php $conn->close(); ?>
