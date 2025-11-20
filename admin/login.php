<?php
session_start();
require_once '../includes/db.php';
// after successful login
$_SESSION['admin'] = true; // ya admin id / email bhi store kar sakte ho
$_SESSION['admin_name'] = $row['name']; // optional
header("Location: dashboard.php");
exit;

$error = '';

// Check if form submitted
if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Safe login using prepared statement
    $stmt = $conn->prepare("SELECT * FROM admins WHERE username=? AND password=? LIMIT 1");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result && $result->num_rows == 1){
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login - SHOPPING KAART</title>
<style>
body { font-family: Arial; background:#f4f4f4; }
.login-box { width: 400px; margin: 100px auto; padding: 30px; background: #fff; border-radius:8px; box-shadow:0 0 10px #ccc; }
input { width: 100%; padding:10px; margin:10px 0; }
button { padding:10px; width:100%; background:#007BFF; color:#fff; border:none; cursor:pointer; }
.error { color:red; }
</style>
</head>
<body>
<div class="login-box">
    <h2>Admin Login</h2>
    <?php if($error) { echo '<p class="error">'.$error.'</p>'; } ?>
    <form method="POST" action="">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>
</div>
</body>
</html>
