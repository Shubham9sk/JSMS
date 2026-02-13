<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION["user_id"])) {
    die("❌ User not logged in. Please login first.");
}

$servername = "localhost";
$db_user   = "root";
$db_pass   = "";
$database  = "jewelry_shop";

$conn = new mysqli($servername, $db_user, $db_pass, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = intval($_SESSION["user_id"]);

// Fetch cart items for this user
$sql = "SELECT c.product_id, p.name, p.price, c.quantity 
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("🛒 Your cart is empty.");
}

// Calculate order total
$order_total = 0;
$cart_items = [];
while ($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
    $order_total += $row['price'] * $row['quantity'];
}

$conn->begin_transaction();

try {
    // Insert order
    $stmtOrder = $conn->prepare("INSERT INTO orders (user_id, total_amount, created_at) VALUES (?, ?, NOW())");
    $stmtOrder->bind_param("id", $user_id, $order_total);
    if (!$stmtOrder->execute()) {
        throw new Exception("Failed to insert order: " . $stmtOrder->error);
    }
    $order_id = $conn->insert_id;

    // Insert order items
    $stmtItem = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($cart_items as $item) {
        $pid   = $item['product_id'];
        $qty   = $item['quantity'];
        $price = $item['price'];
        $stmtItem->bind_param("iiid", $order_id, $pid, $qty, $price);
        if (!$stmtItem->execute()) {
            throw new Exception("Failed to insert order item for product_id {$pid}: " . $stmtItem->error);
        }
    }

    // Clear cart
    $stmtClear = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmtClear->bind_param("i", $user_id);
    if (!$stmtClear->execute()) {
        throw new Exception("Failed to clear cart: " . $stmtClear->error);
    }

    $conn->commit();

    echo "<h2>✅ Order placed successfully!</h2>";
    echo "<p>Order ID: {$order_id}</p>";
    echo "<p>Total Amount: ₹" . number_format($order_total, 2) . "</p>";
    echo "<a href='dashboard.php'>⬅ Back to Dashboard</a>";

} catch (Exception $e) {
    $conn->rollback();
    echo "<h2>❌ Order failed</h2>";
    echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<a href='dashboard.php'>⬅ Back to Dashboard</a>";
}

$conn->close();
?>
