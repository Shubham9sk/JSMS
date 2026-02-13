<?php
$conn = new mysqli("localhost", "root", "", "jewelry_shop");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// Fetch only products that are in stock
$sql = "SELECT id, name, price, stock_quantity FROM products WHERE stock_quantity > 0";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Billing Dashboard</title>
<link rel="stylesheet" href="../CSS/Admin/billing.css">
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
<br><br><br><br>

<div class="dashboard">
<h1>Create Invoice</h1>

<form method="POST" action="save_invoice.php" onsubmit="return validateAndPrepareInvoiceData()">

  <input type="text" id="customerName" name="customerName" placeholder="Customer Name" required />
  <input type="text" id="customerContact" name="customerContact" placeholder="Email (Gmail only)" required />
  <input type="text" id="customerMobile" name="customerMobile" placeholder="Mobile Number" required />
  <input type="text" id="customerAddress" name="customerAddress" placeholder="Address" />

  <label><strong>Payment Method:</strong></label>
  <select name="paymentMethod" id="paymentMethod" required>
    <option value="">Select</option>
    <option value="Online">Online</option>
    <option value="Cash">Cash</option>
    <option value="Check">Check</option>
    <option value="Card">Card</option>
  </select>

  <div class="billing-form">
    <select id="itemSelect">
      <option value="">Select Product</option>
      <?php while($row = $result->fetch_assoc()) {
        echo "<option value='{$row['id']}' data-price='{$row['price']}' data-stock='{$row['stock_quantity']}'>
                {$row['name']} (Stock: {$row['stock_quantity']})
              </option>";
      } ?>
    </select>
    <input type="number" id="quantity" placeholder="Quantity" min="1" />
    <input type="number" id="unitPrice" placeholder="Unit Price" readonly />
    <button type="button" onclick="addItem()">Add Item</button>
    <button type="button" onclick="resetAll()">🔁 Reset All</button>
  </div>

  <table id="billingTable">
    <thead>
      <tr>
        <th>Item</th>
        <th>Qty</th>
        <th>Unit Price</th>
        <th>Total</th>
      </tr>
    </thead>
    <tbody></tbody>
    <tfoot>
      <tr><td colspan="3">Subtotal</td><td id="subtotal">₹0</td></tr>
      <tr><td colspan="3">Tax (18%)</td><td id="tax">₹0</td></tr>
      <tr><td colspan="3"><strong>Grand Total</strong></td><td id="grandTotal">₹0</td></tr>
    </tfoot>
  </table>

  <input type="hidden" name="subtotal" id="subtotalField">
  <input type="hidden" name="tax" id="taxField">
  <input type="hidden" name="grandTotal" id="grandTotalField">
  <input type="hidden" name="itemsJson" id="itemsJson">

  <br>
  <button type="submit">💾 Save Invoice</button>
  <button type="button" onclick="addMoreItem()">➕ Add More Item</button>
</form>
</div>

<script>
let items = [];

// Auto-fill price on product select
document.getElementById("itemSelect").addEventListener("change", function() {
  let price = this.options[this.selectedIndex].getAttribute("data-price");
  document.getElementById("unitPrice").value = price || "";
});

// Add item to list
function addItem() {
  let select = document.getElementById("itemSelect");
  let itemId = select.value;
  let itemName = select.options[select.selectedIndex].text;
  let stock = parseInt(select.options[select.selectedIndex].getAttribute("data-stock"));
  let qty = parseInt(document.getElementById("quantity").value);
  let price = parseFloat(document.getElementById("unitPrice").value);

  if (!itemId || qty <= 0 || price <= 0) { alert("Enter valid item details"); return; }
  if (qty > stock) { alert("Not enough stock available!"); return; }

  let total = qty * price;
  items.push({id: itemId, name: itemName, quantity: qty, unitPrice: price, total: total});

  document.querySelector("#billingTable tbody").insertAdjacentHTML("beforeend",
    `<tr><td>${itemName}</td><td>${qty}</td><td>₹${price}</td><td>₹${total}</td></tr>`);

  calculateTotals();
  document.getElementById("itemSelect").selectedIndex = 0;
  document.getElementById("quantity").value = "";
  document.getElementById("unitPrice").value = "";
}

// Add more item button
function addMoreItem() {
  alert("You can select and add more items for this customer before saving the invoice.");
}

// Reset entire form and billing table
function resetAll() {
  if (confirm("Are you sure you want to reset all fields and items?")) {
    items = [];
    document.querySelector("#billingTable tbody").innerHTML = "";
    document.getElementById("subtotal").innerText = "₹0";
    document.getElementById("tax").innerText = "₹0";
    document.getElementById("grandTotal").innerText = "₹0";
    document.getElementById("customerName").value = "";
    document.getElementById("customerContact").value = "";
    document.getElementById("customerMobile").value = "";
    document.getElementById("customerAddress").value = "";
    document.getElementById("paymentMethod").selectedIndex = 0;
  }
}

// Totals calculation
function calculateTotals() {
  let subtotal = items.reduce((sum, it) => sum + it.total, 0);
  let tax = subtotal * 0.18;
  let grand = subtotal + tax;

  document.getElementById("subtotal").innerText = "₹" + subtotal.toFixed(2);
  document.getElementById("tax").innerText = "₹" + tax.toFixed(2);
  document.getElementById("grandTotal").innerText = "₹" + grand.toFixed(2);

  document.getElementById("subtotalField").value = subtotal.toFixed(2);
  document.getElementById("taxField").value = tax.toFixed(2);
  document.getElementById("grandTotalField").value = grand.toFixed(2);
}

// Validation + prepare data before submit
function validateAndPrepareInvoiceData() {
  const mobile = document.getElementById("customerMobile").value.trim();
  const email = document.getElementById("customerContact").value.trim();

  const mobilePattern = /^[0-9]{10}$/;
  const gmailPattern = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;

  if (!mobilePattern.test(mobile)) {
    alert("Please enter a valid 10-digit mobile number.");
    return false;
  }
  if (!gmailPattern.test(email)) {
    alert("Please enter a valid Gmail address (example@gmail.com).");
    return false;
  }
  if (items.length === 0) {
    alert("Please add at least one item before saving the invoice.");
    return false;
  }

  document.getElementById("itemsJson").value = JSON.stringify(items);
  return true;
}
</script>
</body>
</html>
