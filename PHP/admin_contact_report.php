<?php
session_start();
include 'config.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Contact Messages</title>
<link rel="stylesheet" href="../CSS/Admin/admin_contect_report.css">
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
<br><br>
<div class="container">
    <h2>User Contact Messages</h2>
    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Subject</th><th>Message</th><th>Date</th>
        </tr>
        <?php
        if($result->num_rows>0){
            while($row=$result->fetch_assoc()){
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['phone']}</td>
                    <td>{$row['subject']}</td>
                    <td>{$row['message']}</td>
                    <td>{$row['created_at']}</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No messages found.</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>
