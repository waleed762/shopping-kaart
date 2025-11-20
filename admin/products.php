<?php include 'admin_header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Products</h3>
  <a class="btn btn-primary" href="add_product.php">Add Product</a>
</div>
<table class="table table-striped">
  <thead><tr><th>ID</th><th>Image</th><th>Title</th><th>Price</th><th>Category</th><th>Action</th></tr></thead>
  <tbody>
  <?php
  $res = $conn->query("SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC");
  while($r = $res->fetch_assoc()): ?>
  <tr>
    <td><?= $r['id']; ?></td>
    <td><img src="../<?= htmlspecialchars($r['image']); ?>" height="50"></td>
    <td><?= htmlspecialchars($r['title']); ?></td>
    <td>$<?= number_format($r['price'],2); ?></td>
    <td><?= htmlspecialchars($r['category_name']); ?></td>
    <td>
      <a class="btn btn-sm btn-outline-secondary" href="edit_product.php?id=<?= $r['id']; ?>">Edit</a>
      <a class="btn btn-sm btn-outline-danger" href="delete_product.php?id=<?= $r['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
    </td>
  </tr>
  <?php endwhile; ?>
  </tbody>
</table>
<?php include 'admin_footer.php'; ?>