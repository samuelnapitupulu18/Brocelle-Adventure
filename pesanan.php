<?php
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/config/database.php';

if (!isLoggedIn()) {
    redirect('/Brocelle/login.php');
}

$orderId = intval($_GET['id'] ?? 0);
$order = getOrderById($orderId);

if (!$order || $order['user_id'] != getCurrentUser()['id']) {
    redirect('/Brocelle/index.php');
}

$orderItems = getOrderItems($orderId);
$payment = getPaymentByOrderId($orderId);

function formatDate($dateString) {
    if (empty($dateString)) return '';
    $date = new DateTime($dateString);
    return $date->format('l, d F Y');
}

include __DIR__ . '/includes/header.php';
?>

<main class="main-content">
    <div class="container" style="max-width: 800px;">
        <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 24px;">
            <a href="/Brocelle/index.php" style="color: var(--text-white); text-decoration: none;">
                <i class="fas fa-arrow-left" style="font-size: 20px;"></i>
            </a>
            <h1 style="font-size: 24px; font-weight: 600;">Rincian Pesanan</h1>
        </div>

        <!-- Success Message -->
        <div style="background-color: rgba(16, 185, 129, 0.2); border: 2px solid var(--primary); border-radius: 12px; padding: 32px; text-align: center; margin-bottom: 32px;">
            <h2 style="font-size: 28px; color: var(--primary); margin-bottom: 12px;">Pesanan Berhasil!</h2>
            <p style="color: var(--text-gray); font-size: 18px;">Terima kasih atas pesanan Anda. Pesanan Anda sedang diproses.</p>
        </div>

        <!-- Order ID -->
        <div class="detail-section">
            <h2 style="margin-bottom: 16px;">No. Pesanan</h2>
            <p style="color: var(--primary); font-size: 32px; font-weight: bold;"><?php echo htmlspecialchars($order['order_number']); ?></p>
        </div>

        <!-- Order Items -->
        <div class="detail-section">
            <h2 style="margin-bottom: 16px;">Item Pesanan</h2>
            <div style="space-y: 12px;">
                <?php foreach ($orderItems as $item): ?>
                    <div style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--dark-lighter);">
                        <div>
                            <p style="font-weight: 600;"><?php echo htmlspecialchars($item['product_name']); ?></p>
                            <p style="color: var(--text-gray); font-size: 14px;">Qty: <?php echo $item['quantity']; ?></p>
                        </div>
                        <p style="font-weight: 600;">Rp. <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
            <div style="margin-top: 16px; padding-top: 16px; border-top: 2px solid var(--primary); display: flex; justify-content: space-between;">
                <span style="font-size: 18px; font-weight: 600;">Total:</span>
                <span style="color: var(--primary); font-size: 24px; font-weight: bold;">
                    Rp. <?php echo number_format($order['total_amount'], 0, ',', '.'); ?>
                </span>
            </div>
        </div>

        <!-- Delivery Address -->
        <div class="detail-section">
            <h2 style="margin-bottom: 16px;">Alamat Pengiriman</h2>
            <p style="color: var(--text-gray);">
                <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?>
            </p>
        </div>

        <!-- Rental Period -->
        <div class="detail-section">
            <h2 style="margin-bottom: 16px;">Periode Sewa</h2>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div>
                    <p style="color: var(--text-gray); font-size: 14px; margin-bottom: 8px;">Ambil tanggal</p>
                    <p style="font-weight: 600;"><?php echo formatDate($order['pickup_date']); ?></p>
                </div>
                <div>
                    <p style="color: var(--text-gray); font-size: 14px; margin-bottom: 8px;">Kembali tanggal</p>
                    <p style="font-weight: 600;"><?php echo formatDate($order['return_date']); ?></p>
                </div>
            </div>
        </div>

        <!-- Payment Method -->
        <div class="detail-section">
            <h2 style="margin-bottom: 16px;">Metode Pembayaran</h2>
            <p style="color: var(--text-gray); margin-bottom: 8px;"><?php echo htmlspecialchars($payment['payment_method']); ?></p>
            <p style="margin-bottom: 8px;"><strong>Status:</strong> 
                <span class="badge badge-<?php echo $payment['status']; ?>" style="padding: 6px 12px; border-radius: 6px;">
                    <?php echo ucfirst($payment['status']); ?>
                </span>
            </p>
            <?php if ($payment['status'] == 'pending'): ?>
                <a href="payment.php?order_id=<?php echo $orderId; ?>" class="btn btn-primary" style="margin-top: 12px;">
                    <i class="fas fa-credit-card"></i> Lakukan Pembayaran
                </a>
            <?php endif; ?>
        </div>

        <div style="display: flex; gap: 12px; margin-top: 32px;">
            <a href="/Brocelle/my-orders.php" class="btn btn-primary btn-large" style="flex: 1; text-align: center; text-decoration: none;">
                <i class="fas fa-shopping-bag"></i> Lihat Semua Pesanan
            </a>
            <a href="/Brocelle/index.php" class="btn btn-secondary btn-large" style="flex: 1; text-align: center; text-decoration: none;">
                <i class="fas fa-home"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

