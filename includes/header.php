<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/db.php';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SHOPPING KAART</title>
<link rel="stylesheet" href="/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* --- Theme Variables --- */
:root {
    --primary-color: #000000;      /* Pure Black */
    --accent-color: #a87932;       /* Subtle Gold/Bronze for luxury emphasis */
    --text-color-dark: #333333;
    --text-color-light: #777777;
    --background-light: #fefefe;
    --card-background: #ffffff;
    --border-color: #e9e9e9;
    --font-family-primary: 'Georgia', 'Times New Roman', serif;
    --font-family-secondary: 'Helvetica Neue', Arial, sans-serif;
}

/* --- Reset & Body --- */
* { box-sizing:border-box; margin:0; padding:0; }
body { 
    font-family: var(--font-family-secondary); 
    background:var(--background-light); 
    color:var(--text-color-dark); 
}

/* --- Header --- */
.site-header { 
    background:var(--primary-color); /* Black Header */ 
    color:var(--card-background); 
    padding:18px 0; /* Slightly more padding */
    box-shadow:0 1px 15px rgba(0,0,0,0.15); /* Soft shadow */
    position:sticky; top:0; z-index:100;
}
.site-header .container { 
    width:90%; max-width:1400px; margin:0 auto; 
    display:flex; justify-content:space-between; align-items:center; 
}

.logo { display:flex; align-items:center; gap:12px; text-decoration: none; }
.logo img { height:40px; border-radius:0; } /* Smaller logo, sharp corners */
.logo h1 { 
    font-size:28px; 
    font-weight:700; 
    color:var(--accent-color); /* Gold color accent */ 
    text-transform: uppercase;
    letter-spacing: 1px;
}

.main-nav { display:flex; gap:30px; align-items:center; }
.main-nav a { 
    color:var(--card-background); 
    text-decoration:none; 
    font-weight:400; 
    font-size: 16px;
    padding:8px 15px; 
    border-radius:0; 
    transition:0.3s;
    text-transform: uppercase;
    letter-spacing: 1px;
    border-bottom: 2px solid transparent;
}
.main-nav a:hover { 
    color:var(--accent-color); 
    border-color:var(--accent-color); 
    background: transparent;
}

/* Cart badge highlight */
.main-nav a.cart { position:relative; }
.main-nav a.cart::after {
    content:'<?php echo isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0; ?>';
    position:absolute; top:-10px; right:-10px; 
    background:var(--accent-color); 
    color:var(--primary-color); 
    font-size:11px; 
    font-weight:700; 
    padding:2px 6px; 
    border-radius:50%;
    min-width: 20px;
    text-align: center;
    line-height: 1.4;
    text-transform: none;
}
.main-nav a.cart:hover {
    color: var(--card-background); /* Prevent color change on cart hover, only border */
    border-color:var(--accent-color);
}


/* --- Main Container --- */
main.container { width:90%; max-width:1400px; margin:50px auto; min-height:75vh; }

/* --- Responsive Navigation --- */
@media(max-width:900px){
    .main-nav { gap: 15px; }
    .main-nav a { padding: 6px 10px; font-size: 14px; }
}

@media(max-width:768px){
    .site-header .container { 
        flex-direction:column; 
        align-items:center; 
        gap:15px; 
    }
    .logo { justify-content: center; width: 100%; }
    .main-nav { flex-direction:row; width:100%; justify-content: center; }
    .main-nav a { 
        padding:5px 8px; 
        margin:0 5px; 
        border-bottom: 2px solid transparent;
    }
    .main-nav a.cart::after { top: -5px; right: -5px; }
}
</style>
</head>
<body>

<header class="site-header">
    <div class="container">
        <a href="index.php" class="logo">
            <img src="assets/images/logo.png" alt="SHOPPING KAART Logo" />
            <h1>SHOPPING KAART</h1>
        </a>
        <nav class="main-nav">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="adult.php" onclick="return adultConfirm()">Adult</a>
            <a href="cart.php" class="cart"><i class="fas fa-shopping-cart"></i> Cart</a>
        </nav>
    </div>
</header>

<main class="container">

<script>
function adultConfirm() {
    return confirm("You must be 18+ to access this page.");
}
</script>