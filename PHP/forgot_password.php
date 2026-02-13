<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        session_start();
        $_SESSION["reset_user"] = $username;
        header("Location: reset_password.php");
        exit();
    } else {
        echo "<p style='color:red; text-align:center; font-family:Poppins;'>❌ User not found</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="../CSS\forgot_password.css">
</head>
<body>
    <div class="forgot-container">
        <div class="form-box">
            <h2>🔒 Forgot Password</h2>
            <form method="POST">
                <label>Enter your Username:</label>
                <input type="text" name="username" placeholder="Username" required>
                <button type="submit">Submit</button>
            </form>
            <a href="../HTML/login.html" class="back-link">← Back to Login</a>
        </div>
    </div>
</body>
</html>
