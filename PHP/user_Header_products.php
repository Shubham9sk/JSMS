<?php
session_start();
if (!isset($_SESSION["username"]) || $_SESSION["role"] !== "user") {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "jewelry_shop");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$userId = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;

// Handle search and filters
$sql = "SELECT * FROM products WHERE 1"; // default base query

// Search by name
if (isset($_GET['name'])) {
    $name = trim($_GET['name']);
    $name = $conn->real_escape_string($name);
    if ($name !== '') {
        $sql .= " AND name LIKE '%$name%'";
    }
}

// Search by category
if (isset($_GET['category'])) {
    $category = trim($_GET['category']);
    $category = $conn->real_escape_string($category);
    if ($category !== '') {
        $sql .= " AND category LIKE '%$category%'";
    }
}

// Price filter
$minPrice = isset($_GET['min_price']) && is_numeric($_GET['min_price']) ? intval($_GET['min_price']) : null;
$maxPrice = isset($_GET['max_price']) && is_numeric($_GET['max_price']) ? intval($_GET['max_price']) : null;

if ($minPrice !== null && $maxPrice !== null) {
    $sql .= " AND price BETWEEN $minPrice AND $maxPrice";
} elseif ($minPrice !== null) {
    $sql .= " AND price >= $minPrice";
} elseif ($maxPrice !== null) {
    $sql .= " AND price <= $maxPrice";
}

$result = $conn->query($sql);

// Fetch liked products
$likedProducts = [];
if ($userId > 0) {
    $likeRes = $conn->query("SELECT product_id FROM likes WHERE user_id = $userId");
    while ($likeRow = $likeRes->fetch_assoc()) {
        $likedProducts[] = $likeRow['product_id'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard</title>
<link rel="stylesheet" href="../CSS/User/user_Header_product.css">
</head>
<body>

<header class="main-header">
  <div class="logo">💎 Jewellery Store</div>
  <span class="welcome">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
  <nav class="nav-links">
      <a href="../PHP/dashboard.php">🏠 Home</a>
      <a href="javascript:history.back()">⬅ Back</a>
      <a href="../PHP/logout.php" class="logout-btn">🚪 Logout</a>
  </nav>
</header>

<!-- ===== FILTER FORM ===== -->
<section style="padding:20px 60px; display:flex; flex-wrap:wrap; gap:15px; align-items:center; justify-content:flex-start;">
    <form method="get" style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
        <input type="text" name="name" placeholder="Search by name" 
               value="<?php echo isset($_GET['name']) ? htmlspecialchars($_GET['name']) : ''; ?>" 
               style="padding:8px 12px; border-radius:6px; border:1px solid #ccc;">
        
        <input type="text" name="category" placeholder="Search by category" 
               value="<?php echo isset($_GET['category']) ? htmlspecialchars($_GET['category']) : ''; ?>" 
               style="padding:8px 12px; border-radius:6px; border:1px solid #ccc;">

        <input type="number" name="min_price" placeholder="Min Price" 
               value="<?php echo isset($_GET['min_price']) ? intval($_GET['min_price']) : ''; ?>" 
               style="padding:8px 12px; border-radius:6px; border:1px solid #ccc; width:100px;">
        
        <input type="number" name="max_price" placeholder="Max Price" 
               value="<?php echo isset($_GET['max_price']) ? intval($_GET['max_price']) : ''; ?>" 
               style="padding:8px 12px; border-radius:6px; border:1px solid #ccc; width:100px;">
        
        <button type="submit" style="background:#ffd700; border:none; padding:8px 16px; border-radius:6px; font-weight:bold; cursor:pointer;">Filter</button>
        <a href="<?php echo basename($_SERVER['PHP_SELF']); ?>" 
           style="background:#ccc; color:black; text-decoration:none; padding:8px 16px; border-radius:6px; font-weight:bold; cursor:pointer;">Reset</a>
    </form>
</section>

<section class="product-container">
<?php
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $likedClass = in_array($row['id'], $likedProducts) ? 'liked' : '';
        $likedText = in_array($row['id'], $likedProducts) ? '❤️ Liked' : '🤍 Like';
        echo "
        <div class='product-card'>
            <img src='../uploads/{$row['image']}' alt='{$row['name']}'>
            <h3>{$row['name']}</h3>
            <p class='category'>Category: {$row['category']}</p>
            <p class='weight'>Weight: {$row['weight']} g</p>
            <p class='price'>₹ {$row['price']}</p>
            <div class='actions'>
              <a href='../uploads/{$row['image']}' download class='download-btn'>⬇️ Download</a>
            </div>
            <div class='actions'>
              <button type='button' class='like-btn $likedClass' data-id='{$row['id']}'>$likedText</button>
              <button type='button' class='like-btn feedback-btn' data-id='{$row['id']}'>💬 Feedback</button>
            </div>
        </div>";
    }
} else {
    echo "<p style='grid-column:1/-1; text-align:center; color:red; font-weight:bold;'>No products found.</p>";
}
?>
</section>

<footer>
  <p>© 2025 My Jewelry Store. All rights reserved.</p>
</footer>

<!-- Feedback Popup -->
<div id="feedbackPopup" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
background:rgba(0,0,0,0.6); backdrop-filter:blur(2px); justify-content:center; align-items:center; z-index:3000;">
  <div style="background:#1c1c1c; padding:25px 30px; border-radius:10px; width:90%; max-width:400px; color:#fff;">
    <h3 style="text-align:center; margin-bottom:15px;">💬 Product Feedback</h3>
    <form id="feedbackForm">
      <input type="hidden" name="product_id" id="feedbackProductId">
      <textarea name="message" rows="4" placeholder="Write your feedback..." required
        style="width:100%; background:#333; color:#fff; border:none; border-radius:8px; padding:10px; resize:none; margin-bottom:10px;"></textarea>
      
      <label for="rating">Rating:</label>
      <select name="rating" id="rating" required style="width:100%; padding:8px; margin-bottom:15px;">
        <option value="">Select Rating</option>
        <option value="1">1 ⭐</option>
        <option value="2">2 ⭐⭐</option>
        <option value="3">3 ⭐⭐⭐</option>
        <option value="4">4 ⭐⭐⭐⭐</option>
        <option value="5">5 ⭐⭐⭐⭐⭐</option>
      </select>
      
      <div style="display:flex; justify-content:space-between;">
        <button type="submit" style="background:#ffd700; border:none; padding:8px 18px; border-radius:6px; font-weight:bold; cursor:pointer;">Submit</button>
        <button type="button" id="cancelFeedback" style="background:#f44336; border:none; padding:8px 18px; border-radius:6px; color:white; font-weight:bold; cursor:pointer;">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script>
document.querySelectorAll(".like-btn").forEach(button => {
  if (!button.classList.contains("feedback-btn")) {
    button.addEventListener("click", function() {
      const productId = this.getAttribute("data-id");
      fetch("process_like.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "product_id=" + productId
      })
      .then(res => res.json())
      .then(data => {
        if(data.status === "added") this.textContent = "💔 Unlike";
        else if(data.status === "removed") this.textContent = "🤍 Like";
        else alert(data.message);
      })
      .catch(() => alert("Something went wrong."));
    });
  }
});

const feedbackPopup = document.getElementById("feedbackPopup");
const cancelFeedback = document.getElementById("cancelFeedback");
const feedbackForm = document.getElementById("feedbackForm");
const feedbackProductId = document.getElementById("feedbackProductId");

document.querySelectorAll(".feedback-btn").forEach(btn => {
  btn.addEventListener("click", function() {
    const productId = this.getAttribute("data-id");
    feedbackProductId.value = productId;
    feedbackPopup.style.display = "flex";
  });
});

cancelFeedback.addEventListener("click", () => {
  feedbackPopup.style.display = "none";
  feedbackForm.reset();
});

feedbackForm.addEventListener("submit", (e) => {
  e.preventDefault();
  const formData = new FormData(feedbackForm);
  
  fetch("submit_feedback.php", {
    method: "POST",
    body: formData
  })
  .then(res => res.json())
  .then(data => {
    alert(data.message);
    if(data.status === "success"){
      feedbackPopup.style.display = "none";
      feedbackForm.reset();
    }
  })
  .catch(() => alert("Something went wrong submitting feedback."));
});
</script>

</body>
</html>
