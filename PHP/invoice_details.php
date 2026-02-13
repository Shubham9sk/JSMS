<?php
include 'config.php';

if (!isset($_GET['id'])) {
    die("Invoice ID missing");
}
$id = intval($_GET['id']);

// ✅ Fetch invoice
$invoice = $conn->query("SELECT * FROM invoices WHERE id = $id")->fetch_assoc();

// ✅ Join invoice_items with products to get product names
$items = $conn->query("
    SELECT ii.*, p.name AS product_name
    FROM invoice_items ii
    LEFT JOIN products p ON ii.product_id = p.id
    WHERE ii.invoice_id = $id
");
?>

  <!-- ✅ External CSS -->
  <link rel="stylesheet" href="../CSS\Admin\invoice.css">
</head>
<body>


<!-- ✅ Admin Header -->
 <header>
  <div class="logo">
    💎 <span> Jewelry Admin</span>
  </div>
  <nav>
    <a href="../PHP/admin_dashboard.php">Home</a>
    <a href="javascript:history.back()">Back</a>
    <span class="welcome">Welcome, Admin</span>
    <a href="../PHP/logout.php" class="logout-btn">Logout</a>
  </nav>
</header>

<div class="header-space"></div>


<!-- ✅ Add top margin so content doesn't hide behind fixed header -->


  <!-- ✅ Shop Header -->
  <div class="invoice-header">
    <h1>💎 Jewelry Shop</h1>
    <p>123 Gold Street, Diamond City | +91 98765 43210 | jewels@example.com</p>
  </div>

  <div class="invoice-container">
    <h2>Invoice #<?= $invoice['id']; ?></h2>

    <p><strong>Date:</strong> 
      <?= isset($invoice['date']) 
            ? htmlspecialchars($invoice['date']) 
            : (isset($invoice['created_at']) 
                ? htmlspecialchars($invoice['created_at']) 
                : 'N/A'); ?>
    </p>

    <p><strong>Customer:</strong> <?= htmlspecialchars($invoice['customer_name']); ?></p>
    <p><strong>Contact:</strong> <?= htmlspecialchars($invoice['customer_contact']); ?></p>
    <p><strong>Payment:</strong> <?= htmlspecialchars($invoice['payment_method']); ?></p>

    <table border="1" cellpadding="8" cellspacing="0">
      <thead>
        <tr>
          <th>Item</th>
          <th>Qty</th>
          <th>Unit Price</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
        <?php while($item = $items->fetch_assoc()): ?>
          <tr>
            <td>
              <?= isset($item['item_name']) 
                    ? htmlspecialchars($item['item_name']) 
                    : (isset($item['product_name']) 
                        ? htmlspecialchars($item['product_name']) 
                        : 'N/A'); ?>
            </td>
            <td><?= $item['quantity']; ?></td>
            <td>₹<?= $item['unit_price']; ?></td>
            <td>₹<?= $item['total']; ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
      <tfoot>
        <tr><td colspan="3">Subtotal</td><td>₹<?= $invoice['subtotal']; ?></td></tr>
        <tr><td colspan="3">Tax</td><td>₹<?= $invoice['tax']; ?></td></tr>
        <tr><td colspan="3"><strong>Grand Total</strong></td><td><strong>₹<?= $invoice['grand_total']; ?></strong></td></tr>
      </tfoot>
    </table>

    <div class="invoice-actions">
      <button onclick="window.print()" class="print-btn">🖨️ Print Invoice</button>
    </div>
  </div>

</body>
</html>
<?php $conn->close(); ?>
