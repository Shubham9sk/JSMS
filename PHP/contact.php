<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Optional: check if user is logged in
if (!isset($_SESSION["username"]) || $_SESSION["role"] !== "user") {
    header("Location: ../login.php");
    exit();
}

include 'config.php'; // Adjust path based on your folder structure

$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $stmt = $conn->prepare("INSERT INTO contact_messages (name,email,phone,subject,message) VALUES (?,?,?,?,?)");
    $stmt->bind_param("sssss", $name, $email, $phone, $subject, $message);

    if ($stmt->execute()) {
        $success = "Message sent successfully!";
    } else {
        $success = "Failed to send message. Please try again.";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Contact Us — Jewellery</title>
  
  <link rel="stylesheet" href="../CSS\User\contect.css">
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
    <section class="card">
      <header>
        <h1>Contact Us</h1>
        <p class="lead">Get in touch with Jewellery for any queries, custom designs, or repair requests.</p>
      </header>

      <?php if($success != ''){ echo "<div class='success'>{$success}</div>"; } ?>

      <form method="POST" action="">
        <div>
          <label for="name">Full Name</label>
          <input id="name" name="name" type="text" placeholder="Your Name" required />
        </div>
        <div>
          <label for="email">Email</label>
          <input id="email" name="email" type="email" placeholder="you@example.com" required />
        </div>
        <div>
          <label for="phone">Phone</label>
          <input id="phone" name="phone" type="tel" placeholder="+91 98765 43210" />
        </div>
        <div>
          <label for="subject">Subject</label>
          <input id="subject" name="subject" type="text" placeholder="Order / Repair / Design" />
        </div>
        <div class="full">
          <label for="message">Message</label>
          <textarea id="message" name="message" placeholder="Type your message here..." required></textarea>
        </div>
        <div class="full btn-row">
          <button type="submit" class="btn ghost">Send</button>
          <button type="reset" class="btn ghost">Reset</button>
        </div>
      </form>
    </section>

    <aside class="card info">
      <div class="store">
        <div class="logo">DJ</div>
        <div class="meta">
          <b> Jewellery</b>
          <small style="color: antiquewhite;">Fine Jewellery & Custom Designs — Since 2024</small>
        </div>
      </div>

      <div class="contact-item">
        <div class="k">Address</div>
        <div class="v">Shop No. 12, Gold Market, XYZ Road, Bengaluru, Karnataka — 560001</div>
      </div>

      <div class="contact-item">
        <div class="k">Phone</div>
        <div class="v">+91 98765 43210</div>
      </div>

      <div class="contact-item">
        <div class="k">Email</div>
        <div class="v">support@royalgem.in</div>
      </div>

      <div class="contact-item">
        <div class="k">Social</div>
        <div class="v">@Jeewllery on Instagram · /royalgem on Facebook</div>
      </div>

      <div class="map">
      </div>
    </aside>
  </div>
</body>
</html>
