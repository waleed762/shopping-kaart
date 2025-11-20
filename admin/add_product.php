<?php 
session_start();
require_once '../includes/db.php'; // DB connection

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

// Fetch categories
$cats = $conn->query("SELECT * FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);

$err = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $desc = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $cat_id = isset($_POST['category_id']) ? (int)$_POST['category_id'] : 0;
    $is_adult = isset($_POST['is_adult']) ? 1 : 0;
    $main_img_path = null;
    $other_images = [];

    // Check category exists
    $catCheck = $conn->prepare("SELECT id FROM categories WHERE id = ?");
    $catCheck->bind_param('i', $cat_id);
    $catCheck->execute();
    $res = $catCheck->get_result();
    if ($res->num_rows === 0) $err = "Selected category does not exist!";

    // Handle image uploads
if (empty($err) && !empty($_FILES['images']['name'][0])) {
    $allowed = ['jpg','jpeg','png','webp','gif']; // accepted extensions
    $upload_dir = __DIR__ . '/../uploads/';
    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

    foreach($_FILES['images']['name'] as $k => $name){
        $tmpName = $_FILES['images']['tmp_name'][$k];
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        // Get MIME type
        $mime = mime_content_type($tmpName);
        if(strpos($mime,'image/') !== 0){
            $err = 'Invalid image file: ' . $name;
            break;
        }

        // Fallback extension check
        if(!in_array($ext, $allowed)){
            $err = 'Invalid image type: ' . $name;
            break;
        }

        if($_FILES['images']['size'][$k] > 5*1024*1024){
            $err = 'Image too large: ' . $name;
            break;
        }

        $filename = 'uploads/' . time() . '_' . preg_replace('/[^a-z0-9\-\.]/i','',basename($name));
        move_uploaded_file($tmpName, __DIR__ . '/../' . $filename);

        if($k==0) $main_img_path = $filename; // first image is main
        else $other_images[] = $filename;
    }
}


    // Insert product
    if(empty($err)){
        $stmt = $conn->prepare("INSERT INTO products (title, slug, description, price, image, category_id, is_adult) VALUES (?,?,?,?,?,?,?)");
        $slug = strtolower(preg_replace('/[^a-z0-9]+/','-', $title));
        $stmt->bind_param('sssdsii', $title, $slug, $desc, $price, $main_img_path, $cat_id, $is_adult);
        if($stmt->execute()){
            $product_id = $stmt->insert_id;
            // Insert other images
            if(!empty($other_images)){
                $imgStmt = $conn->prepare("INSERT INTO product_images (product_id,image) VALUES (?,?)");
                foreach($other_images as $img){
                    $imgStmt->bind_param('is', $product_id, $img);
                    $imgStmt->execute();
                }
            }
            $success = "Product added successfully!";
        } else {
            $err = "Database error: ".$conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Add Product - SHOPPING KAART Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f5f5f5; font-family: Arial, sans-serif; }
.site-header { background:#007BFF; color:#fff; padding:15px 30px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; }
.site-header h1 { margin:0; font-size:24px; }
.navbar .btn { margin-left:10px; }
.container { max-width:900px; margin:30px auto; }
.card { background:#fff; padding:20px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); }
</style>
</head>
<body>

<header class="site-header">
    <h1>SHOPPING KAART Admin</h1>
    <nav class="navbar">
        <a href="dashboard.php" class="btn btn-warning">Back</a>
        <a href="categories.php" class="btn btn-info">Categories</a>
    </nav>
</header>

<div class="container mt-4">
    <h2 class="mb-4">Add Product</h2>

    <?php if(!empty($err)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
    <?php elseif(!empty($success)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="card p-4 shadow-sm bg-white rounded">
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input name="title" class="form-control" placeholder="Product title" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>
            <input name="price" type="number" step="0.01" class="form-control" placeholder="0.00" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select" required>
                <option value="">-- Select Category --</option>
                <?php foreach($cats as $c): ?>
                    <option value="<?= $c['id']; ?>"><?= htmlspecialchars($c['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="is_adult" class="form-check-input" id="adultCheck" value="1">
            <label class="form-check-label" for="adultCheck">Adult Product</label>
        </div>

        <div class="mb-3">
            <label class="form-label">Product Images (First image will be main)</label>
            <input type="file" name="images[]" class="form-control" multiple required>
            <small class="text-muted">Allowed types: jpg, jpeg, png, webp, gif. Max size: 5MB per image.</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4" placeholder="Enter product description"></textarea>
        </div>

        <button class="btn btn-primary">Save Product</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
