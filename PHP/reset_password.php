<?php
include "config.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $new_password = $_POST["new_password"];
    $confirm_password = $_POST["confirm_password"];

    // ✅ Check if passwords match
    if ($new_password !== $confirm_password) {
        $error = "❌ Passwords do not match!";
    }
    // ✅ Strong password check
    elseif (!preg_match("/^(?=.*[A-Z])(?=.*[!@#$%^&*(),.?\":{}|<>]).{6,}$/", $new_password)) {
        $error = "❌ Password must be at least 6 characters, include 1 uppercase letter and 1 special character.";
    }
    else {
        // ✅ Hash password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // ✅ Update password in DB
        $stmt = $conn->prepare("UPDATE users SET password=? WHERE email=?");
        $stmt->bind_param("ss", $hashed_password, $email);

        if ($stmt->execute() && $stmt->affected_rows > 0) {
            $success = "✅ Password updated successfully! <a href='../HTML\login.html'>← Back to Login</a>";
        } else {
            $error = "❌ Error updating password. (Check if email exists)";
        }

        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link rel="stylesheet" href="../CSS\reset_password.css">
</head>
<body>
    <div class="reset-box">
        <h2>Reset Password</h2>

        <!-- ✅ Show messages neatly inside box -->
        <?php if (!empty($success)): ?>
            <p class="success-message"><?= $success ?></p>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <p class="error-message"><?= $error ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Email:</label>
            <input type="email" name="email" placeholder="Enter your email" required>

            <label>New Password:</label>
<div class="password-box">
    <input type="password" id="new_password" name="new_password" 
        placeholder="New password" required
        pattern="^(?=.*[A-Z])(?=.*[!@#$%^&*(),.?':{}|<>]).{6,}$"
        title="At least 6 characters, 1 uppercase, 1 special character">
    <span class="toggle" onclick="togglePassword('new_password', this)">👁️</span>
</div>

            <label>Confirm Password:</label>
            <div class="password-box">
                <input type="password" id="confirm_password" name="confirm_password" 
                    placeholder="Confirm password" required>
                <span class="toggle" onclick="togglePassword('confirm_password', this)">👁️</span>
            </div>

            <button type="submit">Update Password</button>
        </form>
    </div>

<script>
function togglePassword(fieldId, el) {
    const field = document.getElementById(fieldId);
    if (field.type === "password") {
        field.type = "text";
        el.textContent = "🙈";
        el.style.cursor = "pointer";
    } else {
        field.type = "password";
        el.textContent = "👁️";
    }
}
</script>
</body>
</html>
