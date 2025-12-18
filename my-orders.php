<?php
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/config/database.php';

if (!isLoggedIn()) {
    redirect('/Brocelle/login.php');
}

$user = getCurrentUser();
$conn = getDBConnection();

// Get user orders
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user['id']);
$stmt->execute();
$orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/includes/header.php';
?>

<main class="main-content">
    <div class="container" style="max-width: 1000px;">
        <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 24px;">
            <a href="javascript:history.back()" style="color: var(--text-white); text-decoration: none;">
                <i class="fas fa-arrow-left" style="font-size: 20px;"></i>
            </a>
            <h1 style="font-size: 24px; font-weight: 600;">Pesanan Saya</h1>
        </div>

        <?php if (empty($orders)): ?>
            <div class="empty-state">
                <i class="fas fa-shopping-bag" style="font-size: 64px; color: var(--text-gray); margin-bottom: 16px;"></i>
                <p style="font-size: 18px; margin-bottom: 24px;">Anda belum memiliki pesanan</p>
                <a href="/Brocelle/index.php" class="btn btn-primary">Mulai Berbelanja</a>
            </div>
        <?php else: ?>
            <div style="display: grid; gap: 16px;">
                <?php foreach ($orders as $order): ?>
                    <?php 
                    $orderItems = getOrderItems($order['id']);
                    $payment = getPaymentByOrderId($order['id']);
                    ?>
                    <div class="detail-section">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 16px;">
                            <div>
                                <h3 style="font-size: 18px; margin-bottom: 8px;">
                                    Order #<?php echo htmlspecialchars($order['order_number']); ?>
                                </h3>
                                <p style="color: var(--text-gray); font-size: 14px;">
                                    <?php echo date('d F Y, H:i', strtotime($order['created_at'])); ?>
                                </p>
                            </div>
                            <div style="text-align: right;">
                                <p style="color: var(--primary); font-size: 20px; font-weight: bold; margin-bottom: 8px;">
                                    Rp. <?php echo number_format($order['total_amount'], 0, ',', '.'); ?>
                                </p>
                                <span class="badge badge-<?php echo $order['order_status']; ?>" style="padding: 6px 12px; border-radius: 6px; font-size: 12px;">
                                    <?php echo ucfirst($order['order_status']); ?>
                                </span>
                            </div>
                        </div>

                        <div style="margin-bottom: 16px;">
                            <p style="color: var(--text-gray); font-size: 14px; margin-bottom: 8px;">Items:</p>
                            <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                                <?php foreach (array_slice($orderItems, 0, 3) as $item): ?>
                                    <span style="background: var(--dark-lighter); padding: 4px 12px; border-radius: 12px; font-size: 12px;">
                                        <?php echo htmlspecialchars($item['product_name']); ?> (x<?php echo $item['quantity']; ?>)
                                    </span>
                                <?php endforeach; ?>
                                <?php if (count($orderItems) > 3): ?>
                                    <span style="color: var(--text-gray); font-size: 12px;">+<?php echo count($orderItems) - 3; ?> lainnya</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                            <a href="pesanan.php?id=<?php echo $order['id']; ?>" class="btn btn-primary" style="padding: 8px 16px; font-size: 14px;">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                            <?php if ($payment && $payment['status'] == 'pending'): ?>
                                <a href="payment.php?order_id=<?php echo $order['id']; ?>" class="btn btn-secondary" style="padding: 8px 16px; font-size: 14px;">
                                    <i class="fas fa-credit-card"></i> Bayar
                                </a>
                            <?php endif; ?>
                            <?php if ($order['order_status'] == 'delivered'): ?>
                                <button class="btn btn-secondary" style="padding: 8px 16px; font-size: 14px;">
                                    <i class="fas fa-star"></i> Rating
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

