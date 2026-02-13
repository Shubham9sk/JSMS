<?php
session_start();
header('Content-Type: application/json');

// ✅ Check if user is logged in
if (!isset($_SESSION["user_id"])) {
    echo json_encode(["status" => "error", "message" => "Login required"]);
    exit();
}

// ✅ Database connection
$conn = new mysqli("localhost", "root", "", "jewelry_shop");
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit();
}

// ✅ Get and validate product ID
if (!isset($_POST["product_id"]) || !is_numeric($_POST["product_id"])) {
    echo json_encode(["status" => "error", "message" => "Invalid product ID"]);
    exit();
}

$product_id = intval($_POST["product_id"]);
$user_id = intval($_SESSION["user_id"]);

// ✅ Check if already liked
$check = $conn->prepare("SELECT id FROM likes WHERE user_id = ? AND product_id = ?");
$check->bind_param("ii", $user_id, $product_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {
    // Already liked → Unlike
    $delete = $conn->prepare("DELETE FROM likes WHERE user_id = ? AND product_id = ?");
    $delete->bind_param("ii", $user_id, $product_id);
    if ($delete->execute()) {
        echo json_encode(["status" => "removed", "message" => "Removed from Likes 💔"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error removing like"]);
    }
    $delete->close();
} else {
    // Not liked yet → Like it
    $insert = $conn->prepare("INSERT INTO likes (user_id, product_id) VALUES (?, ?)");
    $insert->bind_param("ii", $user_id, $product_id);
    if ($insert->execute()) {
        echo json_encode(["status" => "added", "message" => "Product liked ❤️"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error adding like"]);
    }
    $insert->close();
}

$check->close();
$conn->close();
?>
