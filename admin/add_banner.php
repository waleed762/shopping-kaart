<?php
session_start();
require_once '../includes/db.php';
if(!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }

$err = $success = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $img_path = '';

    if(!empty($_FILES['image']['name'])) {
        $allowed = ['jpg','jpeg','png','webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if(!in_array($ext, $allowed)) $err = "Invalid image type";
        elseif($_FILES['image']['size'] > 3*1024*1024) $err = "Image too large (max 3MB)";
        else {
            $filename = 'uploads/banners/' . time() . '_' . preg_replace('/[^a-z0-9\-\.]/i','',basename($_FILES['image']['name']));
            if(!is_dir(__DIR__.'/../uploads/banners')) mkdir(__DIR__.'/../uploads/banners', 0777, true);
            move_uploaded_file($_FILES['image']['tmp_name'], __DIR__.'/../'.$filename);
            $img_path = $filename;
        }
    } else $err = "Please upload an image";

    if(empty($err)) {
        $stmt = $conn->prepare("INSERT INTO banners (image) VALUES (?)");
        $stmt->bind_param('s', $img_path);
        if($stmt->execute()) $success = "Banner added successfully!";
        else $err = "Database error: ".$conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Banner</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
<h2>Add Banner</h2>

<?php if($err): ?>
<div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
<?php elseif($success): ?>
<div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label>Banner Image</label>
        <input type="file" name="image" class="form-control" required>
    </div>
    <button class="btn btn-primary">Upload Banner</button>
</form>
</div>
</body>
</html>
