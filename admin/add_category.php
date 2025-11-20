<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$err = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    if (!empty($name)) {
        $slug = strtolower(preg_replace('/[^a-z0-9]+/', '-', $name));
        $stmt = $conn->prepare("INSERT INTO categories (name, slug) VALUES (?, ?)");
        $stmt->bind_param('ss', $name, $slug);
        if ($stmt->execute()) {
            $success = "Category added successfully!";
        } else {
            $err = "Database error!";
        }
    } else {
        $err = "Category name is required!";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Add Category - SHOPPING KAART Admin</title>
<link rel="stylesheet" href="/css/style.css">
<style>
body { font-family: Arial, sans-serif; background:#f5f5f5; margin:0; }
.site-header { background:#007BFF; color:#fff; padding:15px 30px; display:flex; justify-content:space-between; align-items:center; }
.site-header h1 { margin:0; font-size:24px; }
.navbar a { color:#fff; margin-left:20px; text-decoration:none; font-weight:bold; }
.navbar a:hover { color:#FFD700; }
.container { width:90%; max-width:1000px; margin:30px auto; }
.card { background:#fff; padding:20px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); }
.alert { padding:10px; margin-bottom:15px; border-radius:5px; }
.alert-success { background:#d4edda; color:#155724; }
.alert-danger { background:#f8d7da; color:#721c24; }
input, button { padding:10px; width:100%; margin-bottom:15px; border-radius:5px; border:1px solid #ccc; }
button { background:#28a745; color:#fff; border:none; cursor:pointer; }
button:hover { background:#218838; }
</style>
</head>
<body>

<header class="site-header">
    <h1>SHOPPING KAART Admin</h1>

</header>

<div class="container">
    <h2>Add Category</h2>

    <?php if(!empty($err)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
    <?php elseif(!empty($success)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="card">
        <form method="post">
            <label>Category Name</label>
            <input type="text" name="name" placeholder="Enter category name" required>
            <button type="submit">Save Category</button>
                <a href="categories.php" style="display:inline-block; margin-top:10px; padding:10px 15px; background:#6c757d; color:#fff; border-radius:5px; text-decoration:none;">&larr; Back</a>

        </form>
    </div>
</div>

</body>
</html>
