<?php
session_start();
include "config.php"; // DB connection

if (!isset($_SESSION["username"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit();
}

// ====================
// Dashboard Stats
// ====================

// Total Users
//$userResult = $conn->query("SELECT COUNT(*) AS total FROM users");
//$totalUsers = $userResult->fetch_assoc()['total'];

$userResult = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'user'");
$totalUsers = $userResult->fetch_row()[0];

// Total Products
// Total Available Products (only those with stock > 0)
$productResult = $conn->query("SELECT COUNT(*) AS total FROM products WHERE stock_quantity > 0");
$totalProducts = $productResult->fetch_assoc()['total'];


// ====================
// Products by Category Chart Data (total stock quantity)
// ====================
$categoryResult = $conn->query("
    SELECT category, SUM(COALESCE(stock_quantity,0)) AS total_quantity
    FROM products
    GROUP BY category
");
$categoryLabels = [];
$categoryCounts = [];
while ($row = $categoryResult->fetch_assoc()) {
    $categoryLabels[] = $row['category'];
    $categoryCounts[] = (int)$row['total_quantity'];
}

// ====================
// Total Price by Category Chart Data (₹)
// ====================
$priceResult = $conn->query("
    SELECT category, SUM(COALESCE(price,0) * COALESCE(stock_quantity,0)) AS total_price
    FROM products
    GROUP BY category
");
$priceLabels = [];
$priceData = [];
while ($row = $priceResult->fetch_assoc()) {
    $priceLabels[] = $row['category'];
    $priceData[] = round($row['total_price'], 2);
}

// ====================
// Colors for charts
// ====================
$colors = ['#FFD700','#C0C0C0','#8A2BE2','#FF69B4','#00CED1','#FF8C00','#DAA520','#FF4500','#ADFF2F','#FF1493'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../CSS/Admin/admin.dashbord.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
      

        /* Dropdown with smooth animation */
        .dropdown { position: relative; display:block; }
        .dropbtn { width:100%; border:none; background:none; text-align:left; outline:none; cursor:pointer; }
        .dropdown-content {
            display: flex;
            flex-direction: column;
            background-color: #333;
            max-height: 0;               /* Start hidden */
            overflow-y: auto;
            transition: max-height 0.4s ease; /* Smooth slide */
        }
        .dropdown.active .dropdown-content {
            max-height: 300px;          /* Expand to max height */
        }

        /* Scrollbar styling */
        .dropdown-content::-webkit-scrollbar { width:6px; }
        .dropdown-content::-webkit-scrollbar-thumb { background-color: #888; border-radius:3px; }
        .dropdown-content::-webkit-scrollbar-thumb:hover { background-color: #555; }

        /* Main */
        .main { margin-left: 240px; padding:20px; }
        header { display:flex; justify-content:space-between; align-items:center; margin-bottom:30px; }
        .cards { display:flex; flex-wrap:wrap; gap:20px; margin-bottom:30px; }
        .card { flex:1 1 200px; background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.1); text-align:center; }
        .charts { display:flex; flex-wrap:wrap; gap:20px; justify-content:center; }
        
        /* Medium size chart container */
        .chart-container {
            flex: 1 1 100%;
            max-width: 600px; /* medium width */
            height: 350px;    /* medium height */
            background:#fff;
            padding:20px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }
        @media(min-width:900px){
            .chart-container { flex:1 1 45%; }
        }
    </style>
</head>
<body>
<div class="sidebar">
    <h2>Admin</h2>
    <a href="add_product.php">Add Product</a>
    <a href="products.php">Products List</a>
    <a href="billing.php">Billing</a>
    
    <a href="view_users.php">View Users</a>
    <a href="admin_contact_report.php">contact report</a>

    <!-- Reports Dropdown -->
    <div class="dropdown">
        <button class="dropbtn">Reports ▾</button>
        <div class="dropdown-content">
            <a href="reports.php">Billing Reportsa</a>
            <a href="feedback_report.php">FeedBack Reportsa</a>
           
            <a href="likes_report.php">Likes</a>
            
            <a href="stock_report.php">Stock Report</a>
            <a href="sales_report.php">Sales Report</a>
        </div>
    </div>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <header>
        <h1>Admin Dashboard</h1>
        <div class="welcome">Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?></div>
    </header>
        
    <div class="dashboard">
        <!-- Bootstrap CSS CDN -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<div class="container mt-5">
  <h3 class="text-center mb-4">Quick Access Panel</h3>
  <div class="row">
    <!-- Add Product -->
    <div class="col-md-3 col-sm-6 mb-4">
      <a href="add_product.php" class="btn btn-block feature-btn shadow text-white" style="background-color: #28a745;">
        <i class="fas fa-plus-circle fa-lg"></i>
        <span>Add Product</span>
      </a>
    </div>

    <!-- Products -->
    <div class="col-md-3 col-sm-6 mb-4">
      <a href="products.php" class="btn btn-block feature-btn shadow text-white" style="background-color: #17a2b8;">
        <i class="fas fa-box fa-lg"></i>
        <span>Product List</span>
      </a>
    </div>

    <!-- Billing -->
    <div class="col-md-3 col-sm-6 mb-4">
      <a href="billing.php" class="btn btn-block feature-btn shadow text-white" style="background-color: #007bff;">
        <i class="fas fa-barcode fa-lg"></i>
        <span>Billing</span>
      </a>
    </div>

    <!-- View Users -->
    <div class="col-md-3 col-sm-6 mb-4">
      <a href="view_users.php" class="btn btn-block feature-btn shadow text-white" style="background-color: #6f42c1;">
        <i class="fas fa-users fa-lg"></i>
        <span>View Users</span>
      </a>
    </div>

    <!-- Contact Report -->
    <div class="col-md-3 col-sm-6 mb-4">
      <a href="admin_contact_report.php" class="btn btn-block feature-btn shadow text-white" style="background-color: #fd7e14;">
        <i class="fas fa-envelope fa-lg"></i>
        <span>Contact Report</span>
      </a>
    </div>

    <!-- Logout -->
    <div class="col-md-3 col-sm-6 mb-4">
      <a href="logout.php" class="btn btn-block feature-btn shadow text-white" style="background-color: #f70303ff;">
        <i class="fas fa-sign-out-alt fa-lg"></i>
        <span>Logout</span>
      </a>
    </div>
  </div>
</div>


        <!-- Stat Cards -->
        <div class="cards">
            <div class="card">
                <h3>Total Users</h3>
                <p><?php echo $totalUsers; ?></p>
            </div>
            <div class="card">
                <h3>Total Products</h3>
                <p><?php echo $totalProducts; ?></p>
            </div>
        </div>

        <!-- Charts -->
        <div class="charts">
            <div class="chart-container">
                <h3>Products by Category</h3>
                <canvas id="categoryChart"></canvas>
            </div>
            <div class="chart-container">
                <h3>Total Price by Category (₹)</h3>
                <canvas id="priceChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
// Dropdown toggle with smooth animation
document.addEventListener('DOMContentLoaded', function(){
    const dropBtn = document.querySelector('.dropbtn');
    const dropdown = document.querySelector('.dropdown');

    dropBtn.addEventListener('click', function(){
        dropdown.classList.toggle('active');
    });

    window.addEventListener('click', function(e){
        if(!dropdown.contains(e.target)){
            dropdown.classList.remove('active');
        }
    });
});

// ===== Chart.js =====
const baseColors = [
    ['#FFD700','#FFA500'], 
    ['#C0C0C0','#A9A9A9'], 
    ['#8A2BE2','#4B0082'], 
    ['#FF69B4','#FF1493'], 
    ['#00CED1','#008B8B'], 
    ['#FF8C00','#FF4500'], 
    ['#DAA520','#B8860B'], 
    ['#ADFF2F','#7FFF00'], 
    ['#FF4500','#B22222'], 
    ['#FF1493','#C71585']  
];

// Products by Category
const categoryCtx = document.getElementById('categoryChart').getContext('2d');
const categoryLabels = <?php echo json_encode($categoryLabels); ?>;
const categoryCounts = <?php echo json_encode($categoryCounts); ?>;
const categoryGradientColors = [];
for(let i=0;i<categoryLabels.length;i++){
    const grad = categoryCtx.createLinearGradient(0,0,0,400);
    grad.addColorStop(0, baseColors[i % baseColors.length][0]);
    grad.addColorStop(1, baseColors[i % baseColors.length][1]);
    categoryGradientColors.push(grad);
}
new Chart(categoryCtx,{
    type:'bar',
    data:{
        labels: categoryLabels,
        datasets:[{
            label:'Product',
            data: categoryCounts,
            backgroundColor: categoryGradientColors,
            borderRadius:8
        }]
    },
    options:{
        indexAxis:'y',
        responsive:true,
        plugins:{
            legend:{display:false},
            tooltip:{
                callbacks:{
                    label:function(context){
                        return context.dataset.label+": "+context.raw+" items";
                    }
                }
            }
        },
        scales:{x:{beginAtZero:true}}
    }
});

// Total Price by Category
const priceCtx = document.getElementById('priceChart').getContext('2d');
const priceLabels = <?php echo json_encode($priceLabels); ?>;
const priceData = <?php echo json_encode($priceData); ?>;
const priceGradientColors = [];
for(let i=0;i<priceLabels.length;i++){
    const grad = priceCtx.createLinearGradient(0,0,0,400);
    grad.addColorStop(0, baseColors[i % baseColors.length][0]);
    grad.addColorStop(1, baseColors[i % baseColors.length][1]);
    priceGradientColors.push(grad);
}
new Chart(priceCtx,{
    type:'bar',
    data:{
        labels: priceLabels,
        datasets:[{
            label:'Total Price',
            data: priceData,
            backgroundColor: priceGradientColors,
            borderRadius:8
        }]
    },
    options:{
        indexAxis:'y',
        responsive:true,
        plugins:{
            legend:{display:false},
            tooltip:{
                callbacks:{
                    label:function(context){
                        return context.dataset.label+": ₹"+context.raw.toLocaleString();
                    }
                }
            }
        },
        scales:{x:{beginAtZero:true}}
    }
});
</script>
</body>
</html>
