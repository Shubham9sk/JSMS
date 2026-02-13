<?php
session_start();
include '../config.php'; // Adjust path based on your folder structure

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    // Insert into DB
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $phone, $subject, $message);

    if($stmt->execute()){
        echo "<script>alert('Message sent successfully!'); window.location='../HTML/User/Contect.html';</script>";
    } else {
        echo "<script>alert('Failed to send message.'); window.location='../HTML/User/Contect.html';</script>";
    }
    $stmt->close();
    $conn->close();
}
?>
