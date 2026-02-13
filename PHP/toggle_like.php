<?php
session_start();
header('Content-Type: application/json');

// 1. Authorization check
if (!isset($_SESSION["username"]) || $_SESSION["role"] !== "user") {
    http_response_code(401);
    echo json_encode(["message" => "Unauthorized"]);
    exit();
}

// 2. DB Connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "jewelry_shop";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["message" => "Database connection failed"]);
    exit();
}

// 3. Input Validation
if (!isset($_POST["product_id"]) || !is_numeric($_POST["product_id"])) {
    http_response_code(400);
    echo json_encode(["message" => "Invalid product ID"]);
    exit();
}

$product_id = intval($_POST["product_id"]);
$username = $_SESSION["username"];

// 4. Check if already liked
$stmt = $conn->prepare("SELECT id FROM likes WHERE username = ? AND product_id = ?");
$stmt->bind_param("si", $username, $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Unlike
    $delete = $conn->prepare("DELETE FROM likes WHERE username = ? AND product_id = ?");
    $delete->bind_param("si", $username, $product_id);
    if ($delete->execute()) {
        echo json_encode(["status" => "removed", "message" => "Removed from Likes"]);
    } else {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Error removing like"]);
    }
    $delete->close();
} else {
    // Like
    $insert = $conn->prepare("INSERT INTO likes (username, product_id) VALUES (?, ?)");
    $insert->bind_param("si", $username, $product_id);
    if ($insert->execute()) {
        echo json_encode(["status" => "added", "message" => "Added to Likes"]);
    } else {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Error adding like"]);
    }
    $insert->close();
}

$stmt->close();
$conn->close();
