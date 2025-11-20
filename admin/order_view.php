<?php include 'admin_header.php';
$id=(int)$_GET['id'];
$stmt = $conn->prepare("SELECT * FROM orders WHERE id=?");
$stmt->bind_param('i',$id); $stmt->execute(); $r = $stmt->get_result()->fetch_assoc();
if(!$r) die('Not found');
$items = json_decode($r['items_json'], true);
?>
<h3>Order #<?= $r['id']; ?></h3>
<p>Payer: <?= htmlspecialchars($r['payer_name']); ?> (<?= htmlspecialchars($r['payer_email']); ?>)</p>
<p>Total: $<?= number_format($r['total_amount'],2); ?></p>
<p>Status: <?= htmlspecialchars($r['status']); ?></p>
<h4>Items</h4>
<ul>
<?php if($items) foreach($items as $it): ?>
  <li><?= htmlspecialchars($it['title']); ?> — Qty: <?= $it['qty']; ?> — $<?= number_format($it['price'],2); ?></li>
<?php endforeach; ?>
</ul>
<?php include 'admin_footer.php'; ?>