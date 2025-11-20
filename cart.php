<?php
session_start();
require_once 'includes/db.php';

// Handle cart updates BEFORE any output
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Remove item
    if(isset($_POST['remove'])){
        $remove_id = (int)$_POST['remove'];
        unset($_SESSION['cart'][$remove_id]);
        header('Location: cart.php');
        exit;
    }

    // Update quantities
    if(isset($_POST['update_cart'])){
        foreach ($_POST['qty'] as $id => $q) {
            $id = (int)$id;
            $q  = max(0, (int)$q);

            if ($q === 0) {
                unset($_SESSION['cart'][$id]); // delete item if qty=0
            } else {
                $_SESSION['cart'][$id]['qty'] = $q; // update qty
            }
        }
        header("Location: cart.php");
        exit;
    }
}

// Fetch cart after updates
$cart = $_SESSION['cart'] ?? [];
$total = 0.00;
foreach ($cart as $c) {
    $total += $c['price'] * $c['qty'];
}

// Now include header (HTML output starts here)
require_once 'includes/header.php';
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">🛒 Your Shopping Cart</h2>

    <?php if(empty($cart)): ?>
        <p class="text-center empty-cart">Your cart is empty.</p>
    <?php else: ?>
    <form method="post">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th>Remove</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($cart as $c): ?>
                <tr>
                    <td><img src="<?= htmlspecialchars($c['image']); ?>" class="cart-img"></td>
                    <td class="cart-title"><?= htmlspecialchars($c['title']); ?></td>
                    <td>$<?= number_format($c['price'],2); ?></td>
                    <td>
                        <input type="number" name="qty[<?= $c['id']; ?>]" value="<?= $c['qty']; ?>" min="0">
                    </td>
                    <td>$<?= number_format($c['price']*$c['qty'],2); ?></td>
                    <td>
                        <button type="submit" name="remove" value="<?= $c['id']; ?>" class="remove-btn">✖</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p class="cart-total">Total: <strong>$<?= number_format($total,2); ?></strong></p>

        <div class="cart-buttons">
            <button type="submit" name="update_cart" class="btn-update">Update Cart</button>
            <a href="checkout.php" class="btn-checkout">Proceed to Checkout</a>
        </div>
    </form>
    <?php endif; ?>
</div>

<style>
/* Container */
.container { max-width: 1050px; margin: auto; }

/* Empty Cart */
.empty-cart { font-size: 22px; color: #777; }

/* Cart Table */
.cart-table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}
.cart-table th {
    background: #333;
    color: #fff;
    padding: 12px;
    font-size: 16px;
    text-align: center;
}
.cart-table td {
    padding: 15px;
    text-align: center;
    border-bottom: 1px solid #eee;
    font-size: 15px;
}

/* Product Image */
.cart-img { width: 100px; height: 100px; object-fit: cover; border-radius: 6px; }

/* Qty input */
.cart-table input[type=number] {
    width: 60px;
    padding: 5px;
    border: 1px solid #bbb;
    border-radius: 6px;
    text-align: center;
}

/* Remove Button */
.remove-btn {
    background: none;
    border: none;
    color: #ff4444;
    font-size: 20px;
    cursor: pointer;
    font-weight: bold;
}
.remove-btn:hover { color: #cc0000; }

/* Cart Total */
.cart-total {
    margin-top: 20px;
    font-size: 20px;
    text-align: right;
    font-weight: bold;
}

/* Buttons */
.cart-buttons {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
}
.btn-update, .btn-checkout {
    padding: 12px 20px;
    border-radius: 6px;
    font-size: 16px;
    text-decoration: none;
    color: white;
    font-weight: bold;
}
.btn-update {
    background: #28a745;
    border: none;
}
.btn-update:hover { background: #218838; }
.btn-checkout {
    background: #007bff;
}
.btn-checkout:hover { background: #0056b3; }

.cart-title { font-weight: 600; text-align: left; }
</style>

<?php require_once 'includes/footer.php'; ?>
