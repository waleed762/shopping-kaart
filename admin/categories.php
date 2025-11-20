<?php include 'admin_header.php';
$res = $conn->query("SELECT * FROM categories ORDER BY id DESC");
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Categories</h3>
  <a class="btn btn-primary" href="add_category.php">Add Category</a>
</div>
<table class="table table-striped">
  <thead><tr><th>ID</th><th>Name</th><th>Slug</th><th>Action</th></tr></thead>
  <tbody>
  <?php while($r=$res->fetch_assoc()): ?>
  <tr>
    <td><?= $r['id']; ?></td>
    <td><?= htmlspecialchars($r['name']); ?></td>
    <td><?= htmlspecialchars($r['slug']); ?></td>
    <td><a class="btn btn-sm btn-outline-secondary" href="edit_category.php?id=<?= $r['id']; ?>">Edit</a>
    <a class="btn btn-sm btn-outline-danger" href="delete_category.php?id=<?= $r['id']; ?>" onclick="return confirm('Delete?')">Delete</a></td>
  </tr>
  <?php endwhile; ?>
  </tbody>
</table>
<?php include 'admin_footer.php'; ?>