<?php
require_once __DIR__ . '/../config/init.php';
require_once __DIR__ . '/../config/database.php';

if (!isLoggedIn() || getCurrentUser()['role'] != 'admin') {
    redirect('/Brocelle/login.php');
}

$orderId = intval($_GET['id'] ?? 0);
$order = getOrderById($orderId);
if (!$order) {
    redirect('orders.php');
}

$orderItems = getOrderItems($orderId);
$payment = getPaymentByOrderId($orderId);

include __DIR__ . '/includes/header.php';
?>

<div class="admin-container">
    <div class="admin-content">
        <div class="section-header">
            <h1 class="admin-title">Detail Pesanan #<?php echo htmlspecialchars($order['order_number']); ?></h1>
            <a href="orders.php" class="btn btn-secondary">Kembali</a>
        </div>

        <div class="grid-2">
            <!-- Order Info -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Informasi Pesanan</h3>
                </div>
                <div>
                    <p><strong>Order Number:</strong> <?php echo htmlspecialchars($order['order_number']); ?></p>
                    <p><strong>Customer:</strong> <?php echo htmlspecialchars($order['user_name']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($order['user_email']); ?></p>
                    <p><strong>Tanggal:</strong> <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></p>
                    <p><strong>Status:</strong> 
                        <span class="badge badge-<?php echo $order['order_status']; ?>">
                            <?php echo ucfirst($order['order_status']); ?>
                        </span>
                    </p>
                    <p><strong>Payment Status:</strong> 
                        <span class="badge badge-<?php echo $order['payment_status']; ?>">
                            <?php echo ucfirst($order['payment_status']); ?>
                        </span>
                    </p>
                </div>
            </div>

            <!-- Payment Info -->
            <?php if ($payment): ?>
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Informasi Pembayaran</h3>
                </div>
                <div>
                    <p><strong>Metode:</strong> <?php echo htmlspecialchars($payment['payment_method']); ?></p>
                    <p><strong>Jumlah:</strong> Rp. <?php echo number_format($payment['amount'], 0, ',', '.'); ?></p>
                    <p><strong>Status:</strong> 
                        <span class="badge badge-<?php echo $payment['status']; ?>">
                            <?php echo ucfirst($payment['status']); ?>
                        </span>
                    </p>
                    <?php if ($payment['transaction_id']): ?>
                        <p><strong>Transaction ID:</strong> <?php echo htmlspecialchars($payment['transaction_id']); ?></p>
                    <?php endif; ?>
                    <?php if ($payment['payment_proof']): ?>
                        <p><strong>Bukti Pembayaran:</strong> 
                            <a href="<?php echo htmlspecialchars($payment['payment_proof']); ?>" target="_blank" class="btn btn-sm btn-primary">Lihat</a>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Order Items -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Item Pesanan</h3>
            </div>
            <div class="table-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Quantity</th>
                            <th>Harga</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orderItems as $item): ?>
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <img src="<?php echo htmlspecialchars($item['product_image']); ?>" 
                                             alt="<?php echo htmlspecialchars($item['product_name']); ?>"
                                             style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px;">
                                        <div><?php echo htmlspecialchars($item['product_name']); ?></div>
                                    </div>
                                </td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td>Rp. <?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                                <td><strong>Rp. <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" style="text-align: right;"><strong>Total:</strong></td>
                            <td><strong>Rp. <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Shipping Address -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Alamat Pengiriman</h3>
            </div>
            <p><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>
            <p><strong>Pickup Date:</strong> <?php echo date('d/m/Y', strtotime($order['pickup_date'])); ?></p>
            <p><strong>Return Date:</strong> <?php echo date('d/m/Y', strtotime($order['return_date'])); ?></p>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

