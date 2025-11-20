<?php
 include 'admin_header.php';
require_once '../includes/db.php';
// Redirect if admin session not set
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}
// Fetch counts
$categories = $conn->query("SELECT COUNT(*) as total FROM categories")->fetch_assoc()['total'];
$products   = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$banners    = $conn->query("SELECT COUNT(*) as total FROM banners")->fetch_assoc()['total'];
$orders     = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - SHOPPING KAART</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body { font-family: Arial, sans-serif; background:#f4f4f4; margin:0; padding:0;}
header { background:#007BFF; color:#fff; padding:20px; text-align:center; }
.dashboard-container {
    max-width: 1200px;
    margin: 50px auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px,1fr));
    gap: 25px;
    padding: 0 20px;
}
.card {
    background:#fff;
    padding:25px 20px;
    border-radius:12px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
    text-align:center;
    transition: transform .3s, box-shadow .3s;
}
.card:hover { transform: translateY(-5px); box-shadow:0 15px 35px rgba(0,0,0,0.12);}
.card h3 { font-size:22px; color:#333; margin-bottom:10px;}
.card .count { font-size:32px; font-weight:700; margin-bottom:15px; color:#FF6B6B;}

/* Buttons */
.btn {
    display:inline-block;
    padding:10px 16px;
    margin:5px 3px;
    background:#28a745;
    color:#fff;
    border-radius:6px;
    text-decoration:none;
    font-weight:600;
    transition:0.2s;
}
.btn i { margin-right:6px; }
.btn:hover { background:#218838; }

.btn-view { background:#007BFF; }
.btn-view:hover { background:#0056b3; }

.btn-orders { background:#FFC107; color:#333; }
.btn-orders:hover { background:#e0a800; }

</style>
</head>
<body>
<header>
    <h1>SHOPPING KAART - Admin Dashboard</h1>
</header>

<div class="dashboard-container">

    <!-- Categories -->
    <div class="card">
        <h3>Categories</h3>
        <p class="count"><?= $categories; ?></p>
        <a href="add_category.php" class="btn"><i class="fas fa-plus"></i> Add</a>
        <a href="categories.php" class="btn btn-view"><i class="fas fa-eye"></i> View</a>
    </div>

    <!-- Products -->
    <div class="card">
        <h3>Products</h3>
        <p class="count"><?= $products; ?></p>
        <a href="add_product.php" class="btn"><i class="fas fa-plus"></i> Add</a>
        <a href="products.php" class="btn btn-view"><i class="fas fa-eye"></i> View</a>
    </div>

    <!-- Banners -->
    <div class="card">
        <h3>Banners</h3>
        <p class="count"><?= $banners; ?></p>
        <a href="add_banner.php" class="btn"><i class="fas fa-plus"></i> Add</a>
        <a href="banners.php" class="btn btn-view"><i class="fas fa-eye"></i> View</a>
    </div>

    <!-- Orders -->
    <div class="card">
        <h3>Orders</h3>
        <p class="count"><?= $orders; ?></p>
        <a href="orders.php" class="btn btn-orders"><i class="fas fa-eye"></i> View Orders</a>
    </div>

</div>

</body>
</html>
