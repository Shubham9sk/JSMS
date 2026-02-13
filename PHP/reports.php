<?php
include 'config.php';
session_start();

// Default WHERE condition
$where = "1";

// Apply filters
if (!empty($_GET['from']) && !empty($_GET['to'])) {
    $from = $_GET['from'];
    $to = $_GET['to'];
    $where .= " AND DATE(created_at) BETWEEN '$from' AND '$to'";
}

if (!empty($_GET['payment'])) {
    $payment = $_GET['payment'];
    $where .= " AND payment_method = '$payment'";
}

$query = "SELECT * FROM invoices WHERE $where ORDER BY id DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Invoice Reports</title>
<link rel="stylesheet" href="../CSS/Admin/admin_contect_report.css">
<style> 
 
/* ===== Filter Bar (matches header style) ===== */
.filter-bar {
  position: fixed;
  top: 70px;
  left: 0;
  width: 100%;
  background: linear-gradient(90deg, #f1f172, #a3d7f1);
  color: #fff;
  padding: 12px 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 15px;
  z-index: 999;
  box-shadow: 0 4px 10px rgba(0,0,0,0.25);
}
.filter-bar label {
  font-weight: 500;
}
.filter-bar input,
.filter-bar select {
  padding: 6px 10px;
  border-radius: 5px;
  border: none;
  outline: none;
}
.filter-bar button,
.filter-bar a.download-btn {
  background: #d75af7d5;
  color: #000;
  border: none;
  padding: 7px 14px;
  border-radius: 6px;
  cursor: pointer;
  text-decoration: none;
  transition: 0.3s;
  font-weight: 500;
}
.filter-bar button:hover,
.filter-bar a.download-btn:hover {
  background: #ddf503;
}
.filter-bar .reset-btn {
  background: #444;
  color: #fff;
  padding: 7px 14px;
  border-radius: 6px;
  text-decoration: none;
  transition: 0.3s;
}
.filter-bar .reset-btn:hover {
  background: #666;
}

/* Push dashboard below fixed bars */
.dashboard {
  margin-top: 160px;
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
<!-- ===== Filter Bar ===== -->
<form method="GET" class="filter-bar">
    <label>From: <input type="date" name="from" value="<?= $_GET['from'] ?? '' ?>"></label>
    <label>To: <input type="date" name="to" value="<?= $_GET['to'] ?? '' ?>"></label>
    <label>Payment:
        <select name="payment">
            <option value="">All</option>
            <option value="Cash" <?= (($_GET['payment'] ?? '') == 'Cash') ? 'selected' : '' ?>>Cash</option>
            <option value="Online" <?= (($_GET['payment'] ?? '') == 'Online') ? 'selected' : '' ?>>Online</option>
            <option value="Card" <?= (($_GET['payment'] ?? '') == 'Card') ? 'selected' : '' ?>>Card</option>
            <option value="Check" <?= (($_GET['payment'] ?? '') == 'Check') ? 'selected' : '' ?>>Check</option>
        </select>
    </label>
    <button type="submit">🔍 Filter</button>
    <a href="reports.php" class="reset-btn">Reset</a>

    <!-- ✅ Download CSV button with current filters -->
    <a href="report_download_csv.php?from=<?= $_GET['from'] ?? '' ?>&to=<?= $_GET['to'] ?? '' ?>&payment=<?= $_GET['payment'] ?? '' ?>" 
       class="download-btn">⬇ Download CSV</a>
</form>

<!-- ===== Dashboard Table ===== -->
<div class="dashboard">
<h1>All Billing Reports</h1>
<table>
<thead>
<tr>
<th>ID</th>
<th>Date</th>
<th>Customer</th>
<th>Payment</th>
<th>Grand Total</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php if ($result->num_rows > 0): ?>
  <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id']; ?></td>
      <td><?= htmlspecialchars($row['created_at'] ?? $row['date'] ?? 'N/A'); ?></td>
      <td><?= htmlspecialchars($row['customer_name']); ?></td>
      <td><?= htmlspecialchars($row['payment_method']); ?></td>
      <td>₹<?= htmlspecialchars($row['grand_total']); ?></td>
      <td><a href="invoice_details.php?id=<?= $row['id']; ?>">View</a></td>
    </tr>
  <?php endwhile; ?>
<?php else: ?>
  <tr><td colspan="6">No invoices found</td></tr>
<?php endif; ?>
</tbody>
</table>
</div>

</body>
</html>
<?php $conn->close(); ?>
