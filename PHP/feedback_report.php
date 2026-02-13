<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check admin login
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit();
}

include 'config.php';

// Fetch feedback with product and user info
$result = $conn->query("
    SELECT f.id, u.username, p.name AS product_name, f.feedback, f.rating, f.created_at
    FROM feedback f
    JOIN users u ON f.user_id = u.id
    JOIN products p ON f.product_id = p.id
    ORDER BY f.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Feedback Report</title>
<link rel="stylesheet" href="../CSS\Admin\feedback_reports.css">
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
<h2>User Feedback</h2>
<table>
    <tr>
        <th>ID</th>
        <th>User</th>
        <th>Product</th>
        <th>Feedback</th>
        <th>Rating</th>
        <th>Date</th>
    </tr>
<?php
if($result && $result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<tr>
            <td>{$row['id']}</td>
            <td>".htmlspecialchars($row['username'])."</td>
            <td>".htmlspecialchars($row['product_name'])."</td>
            <td>".htmlspecialchars($row['feedback'])."</td>
            <td>{$row['rating']} ⭐</td>
            <td>{$row['created_at']}</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='6'>No feedback submitted yet.</td></tr>";
}
?>
</table>
</div>
</body>
</html>
