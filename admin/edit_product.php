<?php include 'admin_header.php';
$id = (int)$_GET['id'];
$res = $conn->query("SELECT * FROM products WHERE id=$id");
$p = $res->fetch_assoc(); if(!$p) die('Not found');
$cats = $conn->query("SELECT * FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
  $title = trim($_POST['title']);
  $desc = trim($_POST['description']);
  $price = (float)$_POST['price'];
  $cat_id = (int)$_POST['category_id'];
  $img_path = $p['image'];
  if (!empty($_FILES['image']['name'])){
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','webp'];
    if (!in_array($ext, $allowed)) $err='Invalid image type';
    else {
      $filename = 'uploads/' . time() . '_' . preg_replace('/[^a-z0-9\-\.]/i','',basename($_FILES['image']['name']));
      move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../' . $filename);
      $img_path = $filename;
    }
  }
  if (empty($err)){
    $stmt = $conn->prepare("UPDATE products SET title=?, slug=?, description=?, price=?, image=?, category_id=? WHERE id=?");
    $slug = strtolower(preg_replace('/[^a-z0-9]+/','-', $title));
    $stmt->bind_param('sssdssi', $title, $slug, $desc, $price, $img_path, $cat_id, $id);
    $stmt->execute();
    header('Location: products.php'); exit;
  }
}
?>
<h3>Edit Product</h3>
<?php if(!empty($err)) echo '<div class="alert alert-danger">'.htmlspecialchars($err).'</div>'; ?>
<form method="post" enctype="multipart/form-data">
  <div class="mb-3"><label>Title</label><input name="title" class="form-control" value="<?= htmlspecialchars($p['title']); ?>" required></div>
  <div class="mb-3"><label>Price</label><input name="price" type="number" step="0.01" class="form-control" value="<?= $p['price']; ?>" required></div>
  <div class="mb-3"><label>Category</label>
    <select name="category_id" class="form-select">
      <option value="">-- Select --</option>
      <?php foreach($cats as $c): ?>
        <option value="<?= $c['id']; ?>" <?= $p['category_id']==$c['id']? 'selected':''; ?>><?= htmlspecialchars($c['name']); ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="mb-3"><label>Replace Image</label><input type="file" name="image" class="form-control"></div>
  <p>Current Image: <img src="../<?= htmlspecialchars($p['image']); ?>" height="60"></p>
  <div class="mb-3"><label>Description</label><textarea name="description" class="form-control"><?= htmlspecialchars($p['description']); ?></textarea></div>
  <button class="btn btn-primary">Update Product</button>
</form>
<?php include 'admin_footer.php'; ?>