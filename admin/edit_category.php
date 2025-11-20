<?php include 'admin_header.php';
$id=(int)$_GET['id'];
$res=$conn->query("SELECT * FROM categories WHERE id=$id");
$c=$res->fetch_assoc(); if(!$c) die('Not found');
if ($_SERVER['REQUEST_METHOD']==='POST'){
  $name = trim($_POST['name']);
  $slug = strtolower(preg_replace('/[^a-z0-9]+/','-',$name));
  $stmt = $conn->prepare("UPDATE categories SET name=?,slug=? WHERE id=?");
  $stmt->bind_param('ssi',$name,$slug,$id);
  $stmt->execute();
  header('Location: categories.php'); exit;
}
?>
<h3>Edit Category</h3>
<form method="post">
  <div class="mb-3"><input name="name" class="form-control" value="<?= htmlspecialchars($c['name']); ?>" required></div>
  <button class="btn btn-primary">Update</button>
</form>
<?php include 'admin_footer.php'; ?>