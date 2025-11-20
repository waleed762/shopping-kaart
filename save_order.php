<?php
require_once 'includes/db.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit(json_encode(['success'=>false,'msg'=>'Invalid']));
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!$data || !isset($data['details'])) exit(json_encode(['success'=>false,'msg'=>'No details']));
$details = $data['details'];
$paypal_id = $details['id'] ?? null;
$payer = $details['payer'] ?? [];
$payer_name = trim(($payer['name']['given_name'] ?? '') . ' ' . ($payer['name']['surname'] ?? ''));
$payer_email = $payer['email_address'] ?? '';
$amount = $details['purchase_units'][0]['amount']['value'] ?? 0.00;
$currency = $details['purchase_units'][0]['amount']['currency_code'] ?? 'USD';
$items_json = json_encode($_SESSION['cart'] ?? []);
$stmt = $conn->prepare("INSERT INTO orders (paypal_order_id,payer_name,payer_email,total_amount,currency,items_json) VALUES (?,?,?,?,?,?)");
$stmt->bind_param('sssdds', $paypal_id, $payer_name, $payer_email, $amount, $currency, $items_json);
$ok = $stmt->execute();
if ($ok) {
  $order_id = $stmt->insert_id;
  unset($_SESSION['cart']);
  echo json_encode(['success'=>true,'order_id'=>$order_id]);
} else {
  echo json_encode(['success'=>false,'msg'=>$conn->error]);
}
?>