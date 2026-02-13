<?php
session_start();
if (!isset($_SESSION["username"]) || $_SESSION["role"] !== "user") {
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$database = "jewelry_shop";
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

if (!isset($_SESSION["cart"])) { $_SESSION["cart"] = []; }

// Add product
if (isset($_GET["action"]) && $_GET["action"] === "add" && isset($_GET["product_id"])) {
    $pid = intval($_GET["product_id"]);
    $_SESSION["cart"][$pid] = ($_SESSION["cart"][$pid] ?? 0) + 1;
    echo json_encode(["message" => "Added to Cart", "cartCount" => array_sum($_SESSION["cart"])]);
    exit();
}

// View cart
$cartItems = [];
$total = 0;
if (!empty($_SESSION["cart"])) {
    $ids = implode(",", array_keys($_SESSION["cart"]));
    $res = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
    while ($row = $res->fetch_assoc()) {
        $qty = $_SESSION["cart"][$row["id"]];
        $row["quantity"] = $qty;
        $row["subtotal"] = $qty * $row["price"];
        $total += $row["subtotal"];
        $cartItems[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Your Cart</title>
  <link rel="stylesheet" href="../CSS/dashboard.css">
</head>
<body>
  <h2>Your Cart</h2>
  <?php if ($cartItems): ?>
    <table border="1" cellpadding="10">
      <tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr>
      <?php foreach ($cartItems as $item): ?>
        <tr>
          <td><?= htmlspecialchars($item["name"]) ?></td>
          <td>₹ <?= $item["price"] ?></td>
          <td><?= $item["quantity"] ?></td>
          <td>₹ <?= $item["subtotal"] ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
    <h3>Total: ₹ <?= $total ?></h3>
    <a href="checkout.php">Proceed to Checkout</a>
  <?php else: ?>
    <p>Your cart is empty.</p>
  <?php endif; ?>
  <br><a href="dashboard.php">← Continue Shopping</a>
</body>
</html>
