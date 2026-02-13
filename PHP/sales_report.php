<?php
include "config.php";
session_start();

if (!isset($_SESSION["username"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit();
}

// Default: fetch all invoices
$where = "1";
if (isset($_GET['from']) && isset($_GET['to']) && $_GET['from'] !== "" && $_GET['to'] !== "") {
    $from = $_GET['from'];
    $to = $_GET['to'];
    $where .= " AND DATE(created_at) BETWEEN '$from' AND '$to'";
}

if (isset($_GET['payment']) && $_GET['payment'] !== "") {
    $payment = $_GET['payment'];
    $where .= " AND payment_method = '$payment'";
}

$query = "
    SELECT id, customer_name, payment_method, grand_total, tax, subtotal, created_at
    FROM invoices
    WHERE $where
    ORDER BY created_at DESC
";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>💎 Sales Report | Jewellery</title>
<link rel="stylesheet" href="../CSS/Admin/sales_report.css">
<style>
/* Fixed Filter Bar */
.filter-bar {
  position: sticky;
  top: 70px;
  background: #ffffffcc;
  backdrop-filter: blur(10px);
  border: 1px solid #ccc;
  padding: 10px;
  z-index: 999;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 10px;
  border-radius: 10px;
}

/* Dropdown for Download */
.download-container {
  position: relative;
  display: inline-block;
}

.download-btn {
  background: #0078d7;
  color: white;
  border: none;
  padding: 8px 14px;
  border-radius: 5px;
  cursor: pointer;
  font-weight: 500;
}

.download-btn:hover {
  background: #005fa3;
}

.dropdown {
  display: none;
  position: absolute;
  background-color: white;
  box-shadow: 0 2px 8px rgba(0,0,0,0.2);
  border-radius: 6px;
  min-width: 160px;
  z-index: 1000;
}

.dropdown a {
  color: black;
  padding: 10px 15px;
  text-decoration: none;
  display: block;
  font-weight: 500;
}

.dropdown a:hover {
  background-color: #f1f1f1;
}

/* Show dropdown when active */
.download-container:hover .dropdown {
  display: block;
}

.print-btn {
  background: #28a745;
  color: white;
  border: none;
  padding: 8px 14px;
  border-radius: 5px;
  cursor: pointer;
  font-weight: 500;
}

.print-btn:hover {
  background: #218838;
}
</style>
</head>
<body>

<!-- ===== Header Section ===== -->
<header class="main-header">
  <div class="logo">💎 Jewellery Store</div>
  <span class="welcome">Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?></span>
  <nav class="nav-links">
      <a href="../PHP/admin_dashboard.php">🏠 Home</a>
      <a href="javascript:history.back()">⬅ Back</a>
      <a href="../PHP/logout.php" class="logout-btn">🚪 Logout</a>
  </nav>
</header>

<!-- ===== Report Section ===== -->
<div class="container">
  <div class="filter-bar">
    <form method="GET" class="filter-form">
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
        <a href="sales_report.php" class="reset-btn">Reset</a>
    </form>

    <div>
      <div class="download-container">
        <button class="download-btn">⬇️ Download</button>
        <div class="dropdown">
          <a href="Sales__report_download.php?type=csv">📄 Download as CSV</a>
        </div>
      </div>
      <button class="print-btn" onclick="window.print()">🖨️ Print Report</button>
    </div>
  </div>

  <br><br>
     <h2>📊 Sales Report</h2>
  <table>
    <thead>
        <tr>
            <th>Invoice #</th>
            <th>Customer</th>
            <th>Payment</th>
            <th>Subtotal</th>
            <th>Tax</th>
            <th>Grand Total</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['customer_name']) ?></td>
                <td><?= $row['payment_method'] ?></td>
                <td>₹<?= number_format($row['subtotal'], 2) ?></td>
                <td>₹<?= number_format($row['tax'], 2) ?></td>
                <td><strong>₹<?= number_format($row['grand_total'], 2) ?></strong></td>
                <td><?= date('d-m-Y h:i A', strtotime($row['created_at'])) ?></td>
                <td><a href="invoice_details.php?id=<?= $row['id'] ?>" class="view-btn">View</a></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="8">No records found for selected filters.</td></tr>
        <?php endif; ?>
    </tbody>
  </table>
</div>
</body>
</html>
