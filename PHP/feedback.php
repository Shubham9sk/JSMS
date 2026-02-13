<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check user login
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'user'){
    header("Location: ../login.php");
    exit();
}

include 'config.php';

$success = '';

// Get user_id from database using username
$username = $_SESSION['username'];
$stmt_user = $conn->prepare("SELECT id FROM users WHERE username=? LIMIT 1");
$stmt_user->bind_param("s", $username);
$stmt_user->execute();
$result_user = $stmt_user->get_result();

if($result_user && $result_user->num_rows > 0){
    $row_user = $result_user->fetch_assoc();
    $user_id = $row_user['id'];
} else {
    die("Error: User not found in database.");
}

// Handle feedback submission
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $feedback = trim($_POST['feedback']);
    $rating = (int)$_POST['rating'];

    $stmt = $conn->prepare("INSERT INTO feedback (user_id, feedback, rating) VALUES (?,?,?)");
    $stmt->bind_param("isi", $user_id, $feedback, $rating);

    if($stmt->execute()){
        $success = "Thank you for your feedback!";
    } else {
        $success = "Failed to submit feedback. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Feedback — Royal Gem Jewellery</title>

   <link rel="stylesheet" href="../CSS\User\feedback.css">

</head>
<body>

 <!-- ===== Header Section ===== -->
  <header class="main-header">
       <div>💎 Jewellery Store </div> 
      <span class="welcome">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
      <nav class="nav-links">
          <a href="../PHP/dashboard.php">🏠 Home</a>
          <a href="javascript:history.back()">⬅ Back</a>
          <a href="../PHP/logout.php" class="logout-btn">🚪 Logout</a>
      </nav>
  </header>

  
<div class="container">
<h1>Feedback</h1>

<?php if($success != ''){ echo "<div class='success'>{$success}</div>"; } ?>

<form method="POST" action="">
    <textarea name="feedback" placeholder="Write your feedback here..." required></textarea>
    <select name="rating" required>
        <option value="">Select Rating</option>
        <option value="1">1 ⭐</option>
        <option value="2">2 ⭐⭐</option>
        <option value="3">3 ⭐⭐⭐</option>
        <option value="4">4 ⭐⭐⭐⭐</option>
        <option value="5">5 ⭐⭐⭐⭐⭐</option>
    </select>
    <button type="submit">Submit Feedback</button>
</form>
</div>
</body>
</html>
