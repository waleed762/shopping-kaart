<?php 
require_once 'includes/header.php';

$cart = $_SESSION['cart'] ?? [];

// If cart empty
if (empty($cart)) {
    echo '
    <div class="checkout-empty">
        <h2>Your Cart is Empty</h2>
        <a href="index.php" class="btn-back">Continue Shopping</a>
    </div>';
    require_once 'includes/footer.php';
    exit;
}

// Calculate totals
$total = 0.00;
foreach ($cart as $c) {
    $total += $c['price'] * $c['qty'];
}
?>

<div class="checkout-container">
    
    <h2 class="checkout-title">Checkout</h2>

    <div class="summary-box">
        <h3>Order Summary</h3>
        <div class="summary-table-wrapper">
            <table class="summary-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart as $c): ?>
                    <tr>
                        <td><?= htmlspecialchars($c['title']); ?></td>
                        <td><?= $c['qty']; ?></td>
                        <td>$<?= number_format($c['price'], 2); ?></td>
                        <td>$<?= number_format($c['price'] * $c['qty'], 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <p class="total-amount">
            Order Total: <strong>$<?= number_format($total, 2); ?></strong>
        </p>
    </div>

    <div class="payment-box">
        <h3>Pay with PayPal</h3>
        <div id="paypal-button-container" class="paypal-btn"></div>
    </div>

</div>

<!-- Optimized PayPal JS: defer load -->
<script src="https://www.paypal.com/sdk/js?client-id=sb&currency=USD" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
    paypal.Buttons({
        style: {
            layout: 'vertical',
            color:  'blue',
            shape:  'rect',
            label:  'pay'
        },
        createOrder: function(data, actions) {
            return actions.order.create({
                purchase_units: [{
                    amount: { value: '<?= number_format($total,2); ?>' }
                }]
            });
        },
        onApprove: function(data, actions) {
            return actions.order.capture().then(function(details) {
                fetch('save_order.php', {
                    method: 'POST',
                    headers: { 'Content-Type':'application/json' },
                    body: JSON.stringify({ details: details })
                })
                .then(r => r.json())
                .then(resp => {
                    if (resp.success) {
                        window.location.href = 'thankyou.php?order_id=' + resp.order_id;
                    } else {
                        alert('Failed to save order.');
                    }
                });
            });
        }
    }).render('#paypal-button-container');
});
</script>

<style>
.checkout-container {
    max-width: 850px;
    margin: 40px auto;
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
}

.checkout-title {
    text-align: center;
    font-size: 32px;
    font-weight: bold;
    color: #343a40;
    margin-bottom: 30px;
}

.summary-box {
    background: #fdfdfd;
    padding: 18px;
    border-radius: 10px;
    margin-bottom: 25px;
    border: 1px solid #e2e2e2;
}

.summary-box h3 {
    margin-bottom: 15px;
}

.summary-table-wrapper {
    overflow-x: auto;
}

.summary-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 15px;
}

.summary-table th {
    background: #1c1d1dff;
    color: #fff;
    padding: 10px;
    text-align: center;
}

.summary-table td {
    text-align: center;
    padding: 10px;
    font-size: 15px;
    border-bottom: 1px solid #ddd;
}

.total-amount {
    text-align: right;
    font-size: 20px;
    font-weight: bold;
}

.payment-box {
    text-align: center;
    padding: 20px;
    background: #eef4ff;
    border-radius: 10px;
}

.payment-box h3 {
    margin-bottom: 15px;
}

.paypal-btn {
    width: 100%;
    display: flex;
    justify-content: center;
}

/* Empty Cart */
.checkout-empty {
    text-align: center;
    margin: 60px 0;
}

.btn-back {
    display: inline-block;
    padding: 12px 20px;
    background: #030303ff;
    color: #fff;
    text-decoration: none;
    border-radius: 8px;
    margin-top: 15px;
    transition: .3s;
}
.btn-back:hover {
    background: #4583d4ff;
}
</style>

<?php require_once 'includes/footer.php'; ?>
