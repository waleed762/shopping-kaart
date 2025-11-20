<?php 
session_start();
require_once 'includes/db.php';

// ------------------------
// Get product ID
// ------------------------
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($product_id <= 0) {
    echo '<p class="text-center mt-5">Invalid Product ID.</p>';
    exit;
}

// ------------------------
// Fetch product
// ------------------------
$stmt = $conn->prepare("SELECT * FROM products WHERE id=? AND status=1");
$stmt->bind_param('i', $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    echo '<p class="text-center mt-5">Product not found.</p>';
    exit;
}

// ------------------------
// Add to Cart (must be before any output)
// ------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $qty = max(1, (int)$_POST['qty']);
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['qty'] += $qty;
    } else {
        $_SESSION['cart'][$product_id] = [
            'id' => $product['id'],
            'title' => $product['title'],
            'price' => $product['price'],
            'qty' => $qty,
            'image' => $product['image']
        ];
    }

    $_SESSION['cart_msg'] = $product['title'] . " added to cart!";
    header('Location: product.php?id=' . $product_id);
    exit;
}

// ------------------------
// Fetch all images
// ------------------------
$images = [$product['image']]; // main image
$imgRes = $conn->prepare("SELECT image FROM product_images WHERE product_id=?");
$imgRes->bind_param('i', $product_id);
$imgRes->execute();
$imgResult = $imgRes->get_result();
while ($r = $imgResult->fetch_assoc()) {
    $images[] = $r['image'];
}

// ------------------------
// Include header after POST handling
// ------------------------
require_once 'includes/header.php';
?>

<div class="container mt-5 product-detail-container">
    <?php 
    // Display Cart Message if set
    if (isset($_SESSION['cart_msg'])): 
    ?>
    <div class="cart-success-message">
        <i class="fas fa-check-circle"></i> <?= htmlspecialchars($_SESSION['cart_msg']); ?>
    </div>
    <?php 
        unset($_SESSION['cart_msg']);
    endif; 
    ?>
    
    <div class="product-detail-grid">
        <div class="product-images">
            <img id="main-product-image" src="<?= htmlspecialchars($images[0]); ?>" alt="<?= htmlspecialchars($product['title']); ?>">
            <div class="thumbnails">
                <?php foreach ($images as $img): ?>
                    <img src="<?= htmlspecialchars($img); ?>" alt="<?= htmlspecialchars($product['title']); ?>" class="thumb-img">
                <?php endforeach; ?>
            </div>
        </div>

        <div class="product-info">
            <h1 class="product-title"><?= htmlspecialchars($product['title']); ?></h1>
            <p class="product-price">$<?= number_format($product['price'], 2); ?></p>
            <p class="product-description">
                <?= nl2br(htmlspecialchars(strip_tags($product['description']))); ?>
            </p>

            <form method="post" class="add-to-cart-form">
                <input type="number" name="qty" value="1" min="1" class="qty-box">
                <button type="submit" name="add_to_cart" class="btn-cart">
                    <i class="fas fa-cart-plus"></i> Add to Cart
                </button>
            </form>
        </div>
    </div>

    <?php
    $relatedStmt = $conn->prepare("SELECT * FROM products WHERE category_id=? AND id<>? AND status=1 LIMIT 4");
    $relatedStmt->bind_param('ii', $product['category_id'], $product_id);
    $relatedStmt->execute();
    $relatedRes = $relatedStmt->get_result();

    if ($relatedRes->num_rows > 0):
    ?>
    <h3 class="related-title">Related Products</h3>
    <div class="products-grid related-grid">
        <?php while ($r = $relatedRes->fetch_assoc()): ?>
            <div class="product-card">
                <a href="product.php?id=<?= $r['id']; ?>" class="product-link">
                    <img src="<?= htmlspecialchars($r['image']); ?>" alt="<?= htmlspecialchars($r['title']); ?>">
                </a>
                <div class="product-info-content">
                    <h4><?= htmlspecialchars($r['title']); ?></h4>
                    <p class="short-desc"><?= substr(htmlspecialchars($r['description']), 0, 60) . '...'; ?></p>
                    <p class="price">$<?= number_format($r['price'], 2); ?></p>
                </div>
                <div class="product-actions">
                    <a href="product.php?id=<?= $r['id']; ?>" class="btn-view"><i class="fas fa-eye"></i> View Detail</a>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
    <?php endif; ?>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root {
    --primary-color: #000000;
    --accent-color: #a87932;
    --text-color-dark: #333333;
    --text-color-light: #777777;
    --background-light: #fefefe;
    --card-background: #ffffff;
    --border-color: #e9e9e9;
    --shadow-soft: 0 4px 12px rgba(0,0,0,0.03);
    --font-family-primary: 'Georgia', 'Times New Roman', serif;
    --font-family-secondary: 'Helvetica Neue', Arial, sans-serif;
}

.product-detail-container { 
    max-width: 1400px; 
    margin: 60px auto; 
    padding: 0 30px; 
}

.cart-success-message {
    background: #e6ffe6;
    border: 1px solid #ccebcc;
    color: #008000;
    padding: 15px;
    margin-bottom: 25px;
    border-radius: 2px;
    font-weight: 600;
    text-align: center;
    font-family: var(--font-family-secondary);
}

.product-detail-grid { 
    display:flex; 
    flex-wrap:wrap; 
    gap:50px; 
    background:var(--card-background); 
    padding:40px; 
    border-radius:0; 
    box-shadow:0 3px 15px rgba(0,0,0,0.08); 
    border: 1px solid var(--border-color);
}

.product-images { flex:1.2; display:flex; flex-direction:column; align-items:center; }
#main-product-image { 
    width:100%; 
    max-width:550px;
    height:550px; 
    object-fit:cover; 
    border-radius:0; 
    box-shadow:var(--shadow-soft); 
    margin-bottom:15px; 
    transition:0.3s;
    border: 1px solid var(--border-color); 
}
.thumbnails { display:flex; gap:12px; flex-wrap:wrap; justify-content:center; }
.thumbnails img { 
    width:80px; 
    height:80px; 
    object-fit:cover; 
    border-radius:0; 
    cursor:pointer; 
    border:1px solid var(--border-color); 
    transition:0.2s; 
}
.thumbnails img:hover { 
    border-color:var(--accent-color); 
    transform:scale(1.05); 
}

.product-info { flex:1; padding-top: 15px; }
.product-title { 
    font-size:38px; 
    font-weight:400; 
    margin-bottom:25px; 
    font-family: var(--font-family-primary); 
    color: var(--text-color-dark);
    letter-spacing: 1px;
}
.product-price { 
    font-size:32px; 
    font-weight:700; 
    color:var(--accent-color); 
    margin-bottom:30px; 
    border-bottom: 1px solid var(--border-color);
    padding-bottom: 15px;
}
.product-description { 
    font-size:16px; 
    line-height:1.7; 
    margin-bottom:35px; 
    color:var(--text-color-dark); 
    font-family: var(--font-family-secondary);
}

.add-to-cart-form { display:flex; align-items:center; gap:20px; }
.qty-box { width:80px; padding:12px; border-radius:0; border:1px solid var(--primary-color); font-size:16px; text-align:center; }
.btn-cart { background:var(--primary-color); color:var(--card-background); font-weight:500; font-size:16px; padding:12px 25px; border-radius:0; border:1px solid var(--primary-color); cursor:pointer; display:flex; align-items:center; gap:8px; transition:0.3s; text-transform: uppercase; letter-spacing: 0.8px; }
.btn-cart:hover { background:var(--accent-color); color:var(--primary-color); border-color: var(--accent-color); transform: none; }

.related-title { font-size:32px; font-weight:400; text-align:center; margin:70px 0 30px; font-family: var(--font-family-primary); text-transform: uppercase; letter-spacing: 1px; color: var(--text-color-dark);}
.related-title::after { content: ''; display: block; width: 60px; height: 1px; background: var(--text-color-dark); margin: 15px auto 0; }

.products-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(280px, 1fr)); gap:30px; padding-bottom: 50px; }

.product-card { background:var(--card-background); border-radius:0; overflow:hidden; box-shadow:var(--shadow-soft); display:flex; flex-direction:column; justify-content:space-between; transition: transform .3s, box-shadow .3s; border: 1px solid var(--border-color);}
.product-card:hover { transform: translateY(-5px); box-shadow:0 10px 20px rgba(0,0,0,0.08); }
.product-card img { width:100%; height:250px; object-fit:cover; border-bottom: 1px solid var(--border-color);}
.product-info-content { padding:15px 20px; flex-grow:1; }
.product-info-content h4 { font-size:18px; font-weight:400; margin-bottom:5px; font-family: var(--font-family-primary); }
.short-desc { font-size:14px; color:var(--text-color-light); min-height:35px; }
.price { font-size:22px; font-weight:700; color:var(--accent-color); margin-top: 10px; }
.product-actions { display:flex; justify-content:center; padding:15px 20px; background:var(--background-light); border-top:1px solid var(--border-color); }
.btn-view { text-decoration:none; display:flex; align-items:center; gap:8px; font-size:15px; font-weight:500; padding:10px 25px; border-radius:0; border: 1px solid var(--primary-color); background: var(--primary-color); color: var(--card-background); transition:0.3s; text-transform: uppercase; letter-spacing: 1px; }
.btn-view:hover { background: var(--card-background); color: var(--primary-color); }

@media(max-width:1100px){ 
    .product-detail-grid{ gap:30px; padding:30px; }
    #main-product-image { height: 450px; }
}
@media(max-width:992px){ 
    .product-detail-grid{ flex-direction:column; align-items:center; } 
    #main-product-image { max-width: 100%; width: 90%; height: auto; }
    .product-images { flex: 1; width: 100%; }
}
@media(max-width:650px){ 
    .product-title{ font-size:30px; } 
    .product-price{ font-size:26px; } 
    .add-to-cart-form { flex-direction: column; align-items: stretch; }
    .qty-box { width: 100%; }
    .thumbnails img { width: 60px; height: 60px; }
}
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
const mainImg = document.getElementById('main-product-image');
const thumbs = document.querySelectorAll('.thumb-img');
thumbs.forEach(thumb => {
    thumb.addEventListener('mouseenter', () => {
        mainImg.src = thumb.src;
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
