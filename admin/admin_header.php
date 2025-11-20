<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
if(!isset($_SESSION['admin']) || $_SESSION['admin']!==true){ header('Location: login.php'); exit; }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>SHOPPING KAART Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
  <style>
    .sidebar {min-height:100vh;background:#0b79d0;color:#fff;padding-top:1rem}
    .sidebar a{color:#fff;text-decoration:none;display:block;padding:.6rem 1rem}
    .sidebar a:hover{background:rgba(255,255,255,0.06)}
    .admin-topbar{background:#fff;padding:10px 16px;border-bottom:1px solid #eee}
  </style>
</head>
<body>
<div class="d-flex">
  <aside class="sidebar col-auto">
    <div class="text-center mb-3 px-3">
      <h4>SHOPPING KAART</h4>
      <small>Admin Panel</small>
    </div>
    <a href="dashboard.php">Dashboard</a>
    <a href="products.php">Products</a>
    <a href="categories.php">Categories</a>
    <a href="orders.php">Orders</a>
    <a href="logout.php">Logout</a>
  </aside>
  <div class="flex-grow-1">
    <div class="admin-topbar d-flex justify-content-between align-items-center">
      <div>Welcome, Admin</div>
      <div><a href="index.php" target="_blank">View Store</a></div>
    </div>
    <main class="p-4">