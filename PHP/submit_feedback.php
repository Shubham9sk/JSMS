<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION["username"]) || $_SESSION["role"] !== "user") {
    echo json_encode(["status" => "error", "message" => "Unauthorized access."]);
    exit();
}

$conn = new mysqli("localhost", "root", "", "jewelry_shop");
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database connection failed."]);
    exit();
}

$userId = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
$productId = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
$feedback = isset($_POST['message']) ? trim($_POST['message']) : '';
$rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;

if ($userId > 0 && $productId > 0 && $feedback !== '' && $rating >= 1 && $rating <= 5) {
    $stmt = $conn->prepare("INSERT INTO feedback (user_id, product_id, feedback, rating) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iisi", $userId, $productId, $feedback, $rating);
    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "✅ Feedback submitted successfully!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to submit feedback."]);
    }
    $stmt->close();
} else {
    echo json_encode(["status" => "error", "message" => "Please select rating and write your feedback before submitting."]);
}

$conn->close();
?>
