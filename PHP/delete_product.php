<?php
$conn = new mysqli("localhost", "root", "", "jewelry_shop");

if (isset($_GET['id'])) {
    $id = (int) $_GET['id']; // prevent SQL injection

    // First delete related invoice_items
    $conn->query("DELETE FROM invoice_items WHERE product_id = $id");

    // Now delete the product
    $conn->query("DELETE FROM products WHERE id = $id");

    header("Location: products.php");
    exit();
} else {
    echo "Product ID not found.";
}
?>
