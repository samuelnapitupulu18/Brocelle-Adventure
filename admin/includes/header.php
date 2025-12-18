<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Borcelle Adventure</title>
    <link rel="stylesheet" href="/Brocelle/assets/css/style.css">
    <link rel="stylesheet" href="/Brocelle/admin/assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <h2><span style="color: #10b981;">BORCELLE</span> ADMIN</h2>
            </div>
            
            <nav class="sidebar-nav">
                <a href="index.php" class="nav-item <?php echo $currentPage == 'index.php' ? 'active' : ''; ?>">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="products.php" class="nav-item <?php echo $currentPage == 'products.php' ? 'active' : ''; ?>">
                    <i class="fas fa-box"></i> Produk
                </a>
                <a href="orders.php" class="nav-item <?php echo $currentPage == 'orders.php' ? 'active' : ''; ?>">
                    <i class="fas fa-shopping-cart"></i> Pesanan
                </a>
                <a href="payments.php" class="nav-item <?php echo $currentPage == 'payments.php' ? 'active' : ''; ?>">
                    <i class="fas fa-credit-card"></i> Pembayaran
                </a>
                <a href="users.php" class="nav-item <?php echo $currentPage == 'users.php' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i> Users
                </a>
                <a href="categories.php" class="nav-item <?php echo $currentPage == 'categories.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tags"></i> Kategori
                </a>
            </nav>
            
            <div class="sidebar-footer">
                <a href="/Brocelle/index.php" class="nav-item" target="_blank">
                    <i class="fas fa-external-link-alt"></i> Lihat Website
                </a>
                <a href="logout.php" class="nav-item">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="admin-main">

