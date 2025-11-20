<?php 
session_start();
require_once 'includes/db.php';

// -------------------------
// Handle Add to Cart BEFORE any output
// -------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $id = (int)$_POST['product_id'];
    $qty = max(1, (int)$_POST['qty']);

    $stmt = $conn->prepare("SELECT id,title,price,image FROM products WHERE id=? AND status=1");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $p = $stmt->get_result()->fetch_assoc();

    if ($p) {
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty'] += $qty;
        } else {
            $_SESSION['cart'][$id] = [
                'id' => $p['id'],
                'title' => $p['title'],
                'price' => $p['price'],
                'qty' => $qty,
                'image' => $p['image']
            ];
        }

        $_SESSION['cart_msg'] = $p['title'] . " added to cart!";
        header('Location: index.php'); // redirect to avoid form resubmission
        exit;
    }
}

// -------------------------
// Fetch active banners
// -------------------------
$banners = [];
$bannerRes = $conn->query("SELECT * FROM banners WHERE status=1 ORDER BY id DESC");
if ($bannerRes && $bannerRes->num_rows) {
    while ($b = $bannerRes->fetch_assoc()) $banners[] = $b;
}

// -------------------------
// Fetch products (non-adult)
// -------------------------
$products = [];
$res = $conn->query("SELECT * FROM products WHERE is_adult = 0 AND status = 1 ORDER BY id DESC");
if ($res && $res->num_rows) {
    while ($row = $res->fetch_assoc()) $products[] = $row;
}

// -------------------------
// Include header (HTML output starts)
// -------------------------
require_once 'includes/header.php';
?>

<!-- Banners -->
<?php if ($banners): ?>
<div class="banner-slider">
    <?php foreach($banners as $b): ?>
    <div class="banner-slide">
        <img src="<?= htmlspecialchars($b['image']); ?>" alt="<?= htmlspecialchars($b['title'] ?? 'Banner'); ?>">
        <?php if(!empty($b['title']) || !empty($b['description'])): ?>
        <div class="banner-overlay">
            <?php if(!empty($b['title'])): ?><h2><?= htmlspecialchars($b['title']); ?></h2><?php endif; ?>
            <?php if(!empty($b['description'])): ?><p><?= htmlspecialchars($b['description']); ?></p><?php endif; ?>
            <?php if(!empty($b['link'])): ?><a href="<?= htmlspecialchars($b['link']); ?>" class="btn-shop-now">Shop Now</a><?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Featured Products -->
<div class="container mt-5">
    <h2 class="section-title">Featured Products</h2>

    <div class="products-grid">
        <?php if ($products): ?>
            <?php foreach ($products as $p): ?>
            <div class="product-card">
                <img src="<?= htmlspecialchars($p['image']); ?>" alt="<?= htmlspecialchars($p['title']); ?>">

                <div class="product-info-content">
                    <h3><?= htmlspecialchars($p['title']); ?></h3>
                    <p class="short-desc"><?= substr(htmlspecialchars($p['description']),0,60).'...'; ?></p>
                    <p class="price">$<?= number_format($p['price'],2); ?></p>
                </div>

                <div class="product-actions">
                    <a href="product.php?id=<?= $p['id']; ?>" class="btn-view">
                        <i class="fas fa-eye"></i> View  </a>
                    <form method="post" class="add-to-cart-form">
                        <input type="hidden" name="product_id" value="<?= $p['id']; ?>">
                        <input type="number" name="qty" value="1" min="1" class="qty-box">
                        <button type="submit" name="add_to_cart" class="btn-cart">
                            <i class="fas fa-cart-plus"></i> Add
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="no-products">No products available at the moment.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Styles & Scripts -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css">

<style>
/* --- Global Styles & Layout --- */
body { background-color:#fefefe; font-family: Arial, sans-serif; color:#333; }
.container.mt-5 { margin-top:5rem !important; max-width:1400px; padding:0 30px; }

/* Banner */
.banner-slider { max-width:1400px; margin:60px auto; position:relative; }
.banner-slide img { width:100%; height:480px; object-fit:cover; border-radius:2px; filter:brightness(0.9);}
.banner-overlay { position:absolute; top:50%; left:5%; transform:translateY(-50%); color:#fff; background:rgba(0,0,0,0.3); padding:30px 40px; max-width:500px; }
.banner-overlay h2 { font-size:48px; margin-bottom:10px; font-family:Georgia, serif; }
.banner-overlay p { font-size:18px; margin-bottom:25px; }
.btn-shop-now { display:inline-block; background:#a87932; color:#000; padding:12px 30px; font-size:16px; font-weight:600; text-decoration:none; border:1px solid #a87932; transition: all .3s;}
.btn-shop-now:hover { background:#000; color:#a87932; border-color:#000; }

/* Products Grid */
.section-title { text-align:center; font-size:40px; margin-bottom:50px; text-transform:uppercase; font-family:Georgia, serif;}
.products-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(300px,1fr)); gap:40px; padding:20px 0 60px;}
.product-card { display:flex; flex-direction:column; justify-content:space-between; background:#fff; border:1px solid #e9e9e9; box-shadow:0 4px 12px rgba(0,0,0,0.03); transition:transform .3s, box-shadow .3s; }
.product-card:hover { transform:translateY(-5px); box-shadow:0 10px 20px rgba(0,0,0,0.08); }
.product-card img { width:100%; height:250px; object-fit:cover; border-bottom:1px solid #e9e9e9; }
.product-info-content { padding:20px 25px; flex-grow:1; }
.product-info-content h3 { font-size:20px; font-weight:400; margin:0 0 5px; font-family:Georgia, serif; }
.short-desc { font-size:15px; color:#777; min-height:40px; margin:5px 0 15px; overflow:hidden; }
.price { font-size:24px; font-weight:700; color:#a87932; }
.product-actions { display:flex; justify-content:space-between; align-items:center; padding:15px 25px; border-top:1px solid #e9e9e9; background:#fefefe; }
.btn-view, .btn-cart { display:flex; align-items:center; justify-content:center; gap:8px; padding:10px 15px; font-size:15px; font-weight:500; text-decoration:none; text-transform:uppercase; border-radius:0; }
.btn-view { background:transparent; color:#333; border:1px solid #777; }
.btn-view:hover { background:#333; color:#fff; }
.add-to-cart-form { display:flex; align-items:center; gap:8px; }
.qty-box { width:60px; padding:10px; border:1px solid #333; text-align:center; font-size:16px; }
.btn-cart { background:#000; color:#fff; border:1px solid #000; }
.btn-cart:hover { background:#a87932; color:#000; border-color:#a87932; }
.no-products { text-align:center; font-size:20px; color:#777; grid-column:1/-1; padding:50px; }

/* Responsive */
@media(max-width:992px){ .banner-slide img { height:350px; } .banner-overlay { left:0; right:0; text-align:center; max-width:90%; } .banner-overlay h2 { font-size:36px; } .banner-overlay p { font-size:16px; } }
@media(max-width:650px){ .products-grid { gap:20px; } .banner-slide img { height:300px; } .banner-overlay { padding:20px; } .btn-view, .btn-cart { padding:8px 10px; font-size:14px; } .product-actions { flex-direction:column; gap:10px; align-items:stretch; } .add-to-cart-form { justify-content:space-between; } .btn-cart { flex-grow:1; } }
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
<script>
$(document).ready(function(){
    $('.banner-slider').slick({
        dots:true,
        arrows:true,
        autoplay:true,
        autoplaySpeed:4000,
        infinite:true,
        fade:true,
        speed:800
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
