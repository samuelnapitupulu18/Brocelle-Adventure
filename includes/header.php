<?php
require_once __DIR__ . '/../config/init.php';
$cart = getCart();
$cartCount = 0;
foreach ($cart as $item) {
    $cartCount += $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borcelle Adventure - Sewa Peralatan Outdoor</title>
    <link rel="stylesheet" href="/Brocelle/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-top">
                <a href="/Brocelle/index.php" class="logo">
                    <span class="logo-primary">BORCELLE</span> ADVENTURE
                </a>
                
            <div style="display: flex; align-items: center; gap: 12px;">
                <?php if (isLoggedIn()): ?>
                    <a href="/Brocelle/my-orders.php" class="account-btn-icon" title="Pesanan Saya">
                        <i class="fas fa-shopping-bag"></i>
                    </a>
                <?php endif; ?>
                <a href="/Brocelle/akun.php" class="account-btn-icon">
                    <i class="fas fa-user"></i>
                </a>
            </div>
            </div>
            
            <div class="header-search">
                <form action="/Brocelle/index.php" method="GET" style="flex: 1; max-width: 600px;">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" placeholder="Search" id="searchInput" 
                               value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                    </div>
                </form>
                <button type="button" class="filter-btn" onclick="alert('Filter akan segera tersedia')">
                    <i class="fas fa-filter"></i>
                </button>
                <a href="/Brocelle/keranjang.php" class="cart-icon-header">
                    <i class="fas fa-shopping-cart"></i>
                    <?php if ($cartCount > 0): ?>
                        <span class="cart-badge"><?php echo $cartCount; ?></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </header>

