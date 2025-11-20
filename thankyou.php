<?php require_once 'includes/header.php';
$id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$order = null;
if ($id) {
  $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
  $stmt->bind_param('i', $id); $stmt->execute(); $order = $stmt->get_result()->fetch_assoc();
}
?>
<h2>Thank You</h2>
<?php if ($order): ?>
  <p>Order #<?php echo $order['id']; ?> placed. Total: $<?php echo number_format($order['total_amount'],2); ?></p>
<?php else: ?>
  <p>Order not found.</p>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?>