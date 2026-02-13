<?php
session_start();
$conn = new mysqli("localhost", "root", "", "jewelry_shop");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ---------------------------------------------
// 🧠 Prevent duplicate invoice on refresh
// ---------------------------------------------
if (isset($_SESSION['last_invoice_id'])) {
    $lastInvoiceId = $_SESSION['last_invoice_id'];

    // If this page was reloaded, just show success message again
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        header("Location: save_invoice.php?success=1&id=" . $lastInvoiceId);
        exit();
    }
}

// ---------------------------------------------
// 🧾 Process invoice when first time form submitted
// ---------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customerName = $_POST['customerName'];
    $customerContact = $_POST['customerContact'];
    $customerMobile = $_POST['customerMobile'];
    $customerAddress = $_POST['customerAddress'];
    $paymentMethod = $_POST['paymentMethod'];
    $subtotal = $_POST['subtotal'];
    $tax = $_POST['tax'];
    $grandTotal = $_POST['grandTotal'];
    $itemsJson = $_POST['itemsJson'];

    $items = json_decode($itemsJson, true);
    if (!is_array($items)) {
        die("Invalid item data received.");
    }

    // Insert invoice
    $stmt = $conn->prepare("INSERT INTO invoices 
        (customer_name, customer_contact, customer_mobile, customer_address, payment_method, subtotal, tax, grand_total) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", 
        $customerName, $customerContact, $customerMobile, 
        $customerAddress, $paymentMethod, $subtotal, $tax, $grandTotal
    );
    if (!$stmt->execute()) {
        die("Error inserting invoice: " . $stmt->error);
    }
    $invoiceId = $stmt->insert_id;
    $stmt->close();

    // Insert items and update stock
    $itemStmt = $conn->prepare("INSERT INTO invoice_items (invoice_id, product_id, quantity, unit_price, total) VALUES (?, ?, ?, ?, ?)");
    $updateStmt = $conn->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?");
    foreach ($items as $item) {
        $productId = (int)$item['id'];
        $quantity = (int)$item['quantity'];
        $unitPrice = (float)$item['unitPrice'];
        $total = (float)$item['total'];
        $itemStmt->bind_param("iiidd", $invoiceId, $productId, $quantity, $unitPrice, $total);
        $itemStmt->execute();
        $updateStmt->bind_param("ii", $quantity, $productId);
        $updateStmt->execute();
    }
    $itemStmt->close();
    $updateStmt->close();

    // Store in session so refresh won't duplicate
    $_SESSION['last_invoice_id'] = $invoiceId;

    // Redirect to avoid re-submission
    header("Location: save_invoice.php?success=1&id=" . $invoiceId);
    exit();
}

// ---------------------------------------------
// 🎉 After successful redirect show success page
// ---------------------------------------------
if (isset($_GET['success']) && isset($_GET['id'])) {
    $invoiceId = $_GET['id'];
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Invoice Saved</title>
        <style>
            body {
                background: linear-gradient(135deg, #1a1a1a, #333);
                color: #fff;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
            }
            .success-box {
                text-align: center;
                background: #000;
                border: 2px solid #c5a200;
                border-radius: 12px;
                padding: 40px;
                box-shadow: 0 0 20px rgba(255,215,0,0.2);
                max-width: 500px;
            }
            .success-box h1 {
                color: #ffd700;
                margin-bottom: 10px;
            }
            .success-box p {
                color: #ccc;
                margin-bottom: 25px;
            }
            .btn {
                display: inline-block;
                margin: 8px;
                padding: 10px 20px;
                color: #000;
                background: #ffd700;
                border: none;
                border-radius: 6px;
                text-decoration: none;
                font-weight: bold;
                transition: all 0.3s ease;
            }
            .btn:hover {
                background: #fff;
                color: #000;
                box-shadow: 0 0 10px #ffd700;
            }
        </style>
    </head>
    <body>
        <div class="success-box">
            <h1>✅ Invoice #<?php echo $invoiceId; ?> Saved Successfully!</h1>
            <p>Your invoice has been created and stock updated.</p>
            <div>
                <a href="invoice_details.php?id=<?php echo $invoiceId; ?>" class="btn">📄 View Invoice</a>
                <a href="billing.php" class="btn">⬅ Back to Billing</a>
                <a href="reports.php" class="btn">📊 Show Billing Report</a>
            </div>
        </div>
    </body>
    </html>
    <?php
}
$conn->close();
?>
