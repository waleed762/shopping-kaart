<?php include 'admin_header.php';
$res = $conn->query("SELECT * FROM orders ORDER BY id DESC");
?>
<h3>Orders</h3>
<table class="table table-striped">
  <thead><tr><th>ID</th><th>Payer</th><th>Total</th><th>Status</th><th>Action</th></tr></thead>
  <tbody>
  <?php while($r=$res->fetch_assoc()): ?>
  <tr>
    <td><?= $r['id']; ?></td>
    <td><?= htmlspecialchars($r['payer_name']).'<br>'.htmlspecialchars($r['payer_email']); ?></td>
    <td>$<?= number_format($r['total_amount'],2); ?></td>
    <td><?= $r['status']; ?></td>
    <td><a class="btn btn-sm btn-primary" href="order_view.php?id=<?= $r['id']; ?>">View</a></td>
  </tr>
  <?php endwhile; ?>
  </tbody>
</table>
<?php include 'admin_footer.php'; ?>