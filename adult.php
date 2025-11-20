<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/header.php';

// ----------------------------
// FETCH CATEGORY ID (ADULT)
// ----------------------------
$category_id = 0;

// Get Adult category ID
$cat = $conn->query("SELECT id FROM categories WHERE slug='adult' OR name='Adult' LIMIT 1");
if ($cat && $cat->num_rows > 0) {
    $category_id = $cat->fetch_assoc()['id'];
}

if ($category_id == 0) {
    echo "<h2 style='text-align:center;margin:50px 0;'>Adult category not found.</h2>";
    require_once 'includes/footer.php';
    exit;
}

// ----------------------------
// FETCH ALL ADULT PRODUCTS
// ----------------------------
$stmt = $conn->prepare("SELECT * FROM products WHERE category_id=? AND status=1 ORDER BY id DESC");
$stmt->bind_param("i", $category_id);
$stmt->execute();
$products = $stmt->get_result();
?>

<div class="container mt-5">
    <h2 class="category-title">Adult Collection</h2>

    <?php if ($products->num_rows == 0): ?>
        <p class="text-center" style="font-size:18px;margin:50px 0; color:var(--text-color-light);">No products found in this category.</p>
    <?php else: ?>

    <div class="products-grid">
        <?php while ($p = $products->fetch_assoc()): ?>
            <div class="product-card">
                <img src="<?= htmlspecialchars($p['image']); ?>" alt="<?= htmlspecialchars($p['title']); ?>">
                
                <div class="product-info-content">
                    <h4><?= htmlspecialchars($p['title']); ?></h4>

                    <p class="short-desc"><?= substr(htmlspecialchars($p['description']), 0, 60) . '...'; ?></p>

                    <p class="price">$<?= number_format($p['price'], 2); ?></p>
                </div>

                <div class="product-actions">
                    <a href="product.php?id=<?= $p['id']; ?>" class="btn-view">
                        <i class="fas fa-eye"></i> View
                    </a>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <?php endif; ?>
</div>

<style>
/* -------------------------------------------
   PREMIUM MINIMALIST THEME (ADULT COLLECTION)
   ------------------------------------------- */

/* --- Theme Variables (Included for standalone testing, typically in header) --- */
:root {
    --primary-color: #000000;      /* Pure Black */
    --accent-color: #a87932;       /* Subtle Gold/Bronze for luxury emphasis */
    --text-color-dark: #333333;    /* Near-black text */
    --text-color-light: #777777;    /* Elegant Gray secondary text */
    --background-light: #fefefe;   /* Crisp, near-white background */
    --card-background: #ffffff;
    --border-color: #e9e9e9;
    --shadow-soft: 0 4px 12px rgba(0,0,0,0.03);
    --font-family-primary: 'Georgia', 'Times New Roman', serif;
    --font-family-secondary: 'Helvetica Neue', Arial, sans-serif;
}

.container.mt-5 {
    max-width: 1400px;
    margin: 60px auto !important;
    padding: 0 30px;
}

.category-title {
    text-align:center;
    font-size: 40px; 
    font-weight: 400; 
    color: var(--text-color-dark);
    margin-bottom: 50px;
    text-transform: uppercase;
    letter-spacing: 2px;
    font-family: var(--font-family-primary);
}
.category-title::after {
    content: '';
    display: block;
    width: 60px;
    height: 1px;
    background: var(--text-color-dark);
    margin: 15px auto 0;
}

.products-grid {
    display:grid;
    grid-template-columns:repeat(auto-fill, minmax(300px, 1fr));
    gap: 40px; 
    padding-bottom: 40px;
}

.product-card {
    background: var(--card-background);
    border-radius: 0; 
    overflow:hidden;
    box-shadow: var(--shadow-soft);
    display:flex;
    flex-direction:column;
    justify-content:space-between;
    transition: transform .3s, box-shadow .3s;
    border: 1px solid var(--border-color);
}
.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.08);
}

.product-card img {
    width:100%;
    height:280px; 
    object-fit:cover;
    border-bottom: 1px solid var(--border-color);
}

.product-info-content {
    padding: 20px 25px; 
    flex-grow: 1;
}
.product-info-content h4 {
    font-size: 20px;
    font-weight: 400;
    margin-bottom: 8px;
    color: var(--text-color-dark);
    font-family: var(--font-family-primary);
}
.short-desc {
    font-size: 15px;
    color: var(--text-color-light);
    min-height: 40px;
    font-family: var(--font-family-secondary);
}

.price {
    font-size: 24px;
    font-weight: 700;
    color: var(--accent-color); 
    margin-top: 15px;
    font-family: var(--font-family-secondary);
}

.product-actions {
    display:flex;
    justify-content:center; 
    padding: 15px 25px;
    background: var(--background-light);
    border-top: 1px solid var(--border-color);
}

.btn-view {
    text-decoration:none;
    display:flex;
    align-items:center;
    gap:8px;
    font-size:16px;
    font-weight:500;
    padding:10px 25px;
    border-radius:0;
    border: 1px solid var(--primary-color);
    background: var(--primary-color);
    color: var(--card-background);
    transition:0.3s;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-family: var(--font-family-secondary);
}
.btn-view:hover {
    background: var(--card-background);
    color: var(--primary-color);
}

/* Responsive Adjustments */
@media(max-width:768px){
    .category-title { font-size: 32px; margin-bottom: 30px; }
    .products-grid { gap: 20px; }
    .product-card img { height: 220px; }
    .btn-view { width: 100%; justify-content: center; }
    .product-actions { padding: 15px; }
}
</style>

<?php require_once 'includes/footer.php'; ?>