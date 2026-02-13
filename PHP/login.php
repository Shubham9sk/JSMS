<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    // Prepare query
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {
            // ✅ START SESSION AND SET USER INFO
            session_start();
            $_SESSION["user_id"] = $user["id"];       // ✅ fixed here
            $_SESSION["username"] = $user["username"];
            $_SESSION["role"] = $user["role"];

            // ✅ Redirect based on role
            if ($user["role"] === "admin") {
                header("Location: admin_dashboard.php");
                exit();
            } elseif ($user["role"] === "user") {
                header("Location: dashboard.php");
                exit();
            } else {
                echo "❌ Unauthorized role.";
            }

        } else {
            echo "<h1> ❌ Wrong password </h1>";
            echo "<a href='../HTML/login.html'>← Back to Login</a>";
        }
    } else {
        echo "<h1> ❌ Username not found </h1>";
        echo "<a href='../HTML/login.html'>← Back to Login</a>";
    }

    $stmt->close();
    $conn->close();
}
?>
