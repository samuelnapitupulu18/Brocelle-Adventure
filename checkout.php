<?php
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/config/database.php';

// Check if user is logged in
if (!isLoggedIn()) {
    $_SESSION['redirect_after_login'] = '/Brocelle/checkout.php';
    $_SESSION['message'] = 'Silakan login terlebih dahulu untuk checkout';
    redirect('/Brocelle/login.php');
}

$cart = getCart();
if (empty($cart)) {
    redirect('/Brocelle/keranjang.php');
}

$total = getCartTotal();
$user = getCurrentUser();
$address = $user['address'] ?? 'Samuel Alfred R. Nogotirto, Gg. 1, No. 10, RT.001/RW.001, Kel. Wates, Kec. Wates, Kab. Kulon Progo, DI Yogyakarta, 55651';

// Set default dates
$pickupDate = $_POST['pickup_date'] ?? date('Y-m-d', strtotime('+1 day'));
$returnDate = $_POST['return_date'] ?? date('Y-m-d', strtotime('+7 days'));

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    $pickupDate = $_POST['pickup_date'] ?? '';
    $returnDate = $_POST['return_date'] ?? '';
    $paymentMethod = $_POST['payment_method'] ?? 'Transfer bank';
    
    // Validation
    if (empty($pickupDate) || empty($returnDate)) {
        $error = 'Mohon isi tanggal pengambilan dan pengembalian';
    } elseif (strtotime($returnDate) <= strtotime($pickupDate)) {
        $error = 'Tanggal kembali harus setelah tanggal pengambilan';
    } else {
        $orderData = [
            'user_id' => $user['id'],
            'total_amount' => $total,
            'shipping_cost' => 0,
            'payment_method' => $paymentMethod,
            'pickup_date' => $pickupDate,
            'return_date' => $returnDate,
            'shipping_address' => $address,
            'items' => array_map(function($item) {
                return [
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['product']['price']
                ];
            }, $cart)
        ];
        
        $orderId = saveOrder($orderData);
        if ($orderId) {
            clearCart();
            redirect("/Brocelle/payment.php?order_id=$orderId");
        } else {
            $error = 'Gagal membuat pesanan. Silakan coba lagi.';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<main class="main-content" style="padding-bottom: 200px;">
    <div class="container">
        <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 24px;">
            <a href="javascript:history.back()" style="color: var(--text-white); text-decoration: none;">
                <i class="fas fa-arrow-left" style="font-size: 20px;"></i>
            </a>
            <h1 style="font-size: 24px; font-weight: 600;">Checkout</h1>
        </div>

        <?php if (isset($error)): ?>
            <div style="background-color: rgba(239, 68, 68, 0.2); border: 1px solid #ef4444; color: #ef4444; padding: 12px 16px; border-radius: 8px; margin-bottom: 24px;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div style="display: grid; grid-template-columns: 1fr; gap: 24px;">
                <div>
                    <!-- Delivery Address -->
                    <div class="detail-section">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                            <h2>Alamat Pengiriman</h2>
                            <button type="button" class="btn btn-secondary" style="padding: 8px 16px;">Ubah</button>
                        </div>
                        <p style="color: var(--text-gray);"><?php echo htmlspecialchars($address); ?></p>
                    </div>

                    <!-- Booking Details -->
                    <div class="detail-section">
                        <h2 style="margin-bottom: 16px;">Booking Sewaan</h2>
                        <?php foreach ($cart as $item): ?>
                            <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--dark-lighter);">
                                <div>
                                    <p style="font-weight: 600;"><?php echo htmlspecialchars($item['product']['name']); ?></p>
                                    <p style="color: var(--text-gray); font-size: 14px;">Qty: <?php echo $item['quantity']; ?></p>
                                </div>
                                <form action="/Brocelle/cart-action.php" method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                    <button type="submit" style="background: none; border: none; color: #ef4444; cursor: pointer;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Payment Method -->
                    <div class="detail-section">
                        <h2 style="margin-bottom: 16px;">Metode Pembayaran</h2>
                        <select name="payment_method" class="form-control" required>
                            <option value="Transfer bank" <?php echo ($paymentMethod ?? 'Transfer bank') == 'Transfer bank' ? 'selected' : ''; ?>>Transfer Bank</option>
                            <option value="E-Wallet" <?php echo ($paymentMethod ?? '') == 'E-Wallet' ? 'selected' : ''; ?>>E-Wallet</option>
                            <option value="Cash" <?php echo ($paymentMethod ?? '') == 'Cash' ? 'selected' : ''; ?>>Cash (Bayar di Tempat)</option>
                        </select>
                    </div>

                    <!-- Rental Period -->
                    <div class="detail-section">
                        <h2 style="margin-bottom: 16px;">Periode Sewa</h2>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div class="form-group">
                                <label class="form-label">Ambil tanggal</label>
                                <input type="date" name="pickup_date" value="<?php echo htmlspecialchars($pickupDate); ?>" 
                                       class="form-input" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Kembali tanggal</label>
                                <input type="date" name="return_date" value="<?php echo htmlspecialchars($returnDate); ?>" 
                                       min="<?php echo $pickupDate; ?>" class="form-input" required>
                            </div>
                        </div>
                    </div>

                    <!-- Terms & Conditions -->
                    <div class="detail-section">
                        <h2 style="margin-bottom: 16px;">Syarat & Ketentuan</h2>
                        <p style="color: var(--text-gray); margin-bottom: 16px;">
                            Dengan melanjutkan, Anda menyetujui syarat dan ketentuan penyewaan.
                        </p>
                        <a href="/Brocelle/syarat-ketentuan.php" 
                           style="color: var(--primary); text-decoration: underline;">
                            Baca Syarat & Ketentuan
                        </a>
                    </div>
                </div>

                <!-- Payment Summary -->
                <div class="detail-section">
                    <h2 style="margin-bottom: 16px;">Rincian Pembayaran</h2>
                    <div style="margin-bottom: 16px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 12px; color: var(--text-gray);">
                            <span>Subtotal Barang</span>
                            <span><?php echo formatRupiah($total); ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 12px; color: var(--text-gray);">
                            <span>Biaya Pengiriman</span>
                            <span>Rp. 0</span>
                        </div>
                        <div style="border-top: 1px solid var(--dark-lighter); padding-top: 16px; display: flex; justify-content: space-between;">
                            <span style="font-weight: 600; font-size: 18px;">Total Pembayaran</span>
                            <span style="color: var(--primary); font-weight: bold; font-size: 24px;">
                                <?php echo formatRupiah($total); ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Bottom Bar -->
    <div class="cart-bottom">
        <div class="cart-bottom-content">
            <div>
                <span class="cart-total-label">Total</span>
                <div class="cart-total"><?php echo formatRupiah($total); ?></div>
            </div>
            <form method="POST" action="" style="display: inline;">
                <input type="hidden" name="pickup_date" value="<?php echo htmlspecialchars($pickupDate); ?>">
                <input type="hidden" name="return_date" value="<?php echo htmlspecialchars($returnDate); ?>">
                <button type="submit" name="place_order" class="btn btn-primary" style="padding: 12px 24px; font-weight: 600;">
                    Buat Pesanan
                </button>
            </form>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

