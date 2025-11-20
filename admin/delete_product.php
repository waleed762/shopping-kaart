<?php
include 'admin_header.php';
$id=(int)$_GET['id'];
$conn->query("DELETE FROM products WHERE id=$id");
header('Location: products.php'); exit;
?>