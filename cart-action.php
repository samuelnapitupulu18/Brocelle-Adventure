<?php
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/config/database.php';

$action = $_POST['action'] ?? '';
$productId = $_POST['product_id'] ?? '';

if (!$productId) {
    redirect('/Brocelle/index.php');
}

// Check if user is logged in for buy_now
if ($action == 'buy_now' && !isLoggedIn()) {
    $_SESSION['redirect_after_login'] = '/Brocelle/checkout.php';
    $_SESSION['message'] = 'Silakan login terlebih dahulu untuk melanjutkan pembelian';
    redirect('/Brocelle/login.php');
}

switch ($action) {
    case 'add_to_cart':
        if (addToCart($productId, 1)) {
            $_SESSION['message'] = 'Produk ditambahkan ke keranjang!';
            redirect('/Brocelle/keranjang.php');
        } else {
            $_SESSION['error'] = 'Gagal menambahkan produk ke keranjang';
            redirect('/Brocelle/index.php');
        }
        break;
        
    case 'buy_now':
        // Clear cart first, then add product
        clearCart();
        if (addToCart($productId, 1)) {
            redirect('/Brocelle/checkout.php');
        } else {
            $_SESSION['error'] = 'Gagal memproses pembelian';
            redirect('/Brocelle/index.php');
        }
        break;
        
    case 'update_quantity':
        $quantity = intval($_POST['quantity'] ?? 0);
        if (updateCartQuantity($productId, $quantity)) {
            redirect('/Brocelle/keranjang.php');
        }
        break;
        
    case 'remove':
        if (removeFromCart($productId)) {
            $_SESSION['message'] = 'Produk dihapus dari keranjang!';
            redirect('/Brocelle/keranjang.php');
        }
        break;
        
    default:
        redirect('/Brocelle/index.php');
}

?>
