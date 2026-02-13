<?php
include "config.php";
session_start();

if (!isset($_SESSION["username"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit();
}

// ✅ Show only users (exclude admin and employee roles)
$result = $conn->query("SELECT id, username, email, created_at FROM users WHERE role = 'user'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin | Users</title>
  <!-- ✅ Fixed CSS path (use forward slashes, not backslashes) -->
  <link rel="stylesheet" href="../CSS/Admin/view_users.css">
</head>
<body>
<!-- ===== Header Section ===== -->
<?php include "../PHP\header.php"; ?>


<!-- ===== Main Container ===== -->
<div class="container">
    <h2>Registered Users</h2>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Username</th>
          <th>Email</th>
          <th>Registered At</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td data-label="ID"><?= $row['id'] ?></td>
          <td data-label="Username"><?= htmlspecialchars($row['username']) ?></td>
          <td data-label="Email"><?= htmlspecialchars($row['email']) ?></td>
          <td data-label="Registered At"><?= $row['created_at'] ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
</div>
</body>
</html>
