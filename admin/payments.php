<?php
require_once __DIR__ . '/../config/init.php';
require_once __DIR__ . '/../config/database.php';

if (!isLoggedIn() || getCurrentUser()['role'] != 'admin') {
    redirect('/Brocelle/login.php');
}

$conn = getDBConnection();

// Handle payment status update
if (isset($_POST['update_payment'])) {
    $paymentId = intval($_POST['payment_id']);
    $status = $_POST['status'];
    $orderId = intval($_POST['order_id']);
    
    updatePaymentStatus($orderId, $status);
    $_SESSION['message'] = 'Status pembayaran berhasil diupdate!';
    redirect('payments.php');
}

$statusFilter = $_GET['status'] ?? 'all';
$sql = "SELECT p.*, o.order_number, o.total_amount, u.name as user_name 
        FROM payments p 
        JOIN orders o ON p.order_id = o.id 
        JOIN users u ON o.user_id = u.id";

if ($statusFilter != 'all') {
    $sql .= " WHERE p.status = ?";
}

$sql .= " ORDER BY p.created_at DESC";

$stmt = $conn->prepare($sql);
if ($statusFilter != 'all') {
    $stmt->bind_param("s", $statusFilter);
}
$stmt->execute();
$payments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$message = $_SESSION['message'] ?? null;
unset($_SESSION['message']);

include __DIR__ . '/includes/header.php';
?>

<div class="admin-container">
    <div class="admin-content">
        <div class="section-header">
            <h1 class="admin-title">Manajemen Pembayaran</h1>
            <div style="display: flex; gap: 8px;">
                <a href="?status=all" class="btn <?php echo $statusFilter == 'all' ? 'btn-primary' : 'btn-secondary'; ?>">Semua</a>
                <a href="?status=pending" class="btn <?php echo $statusFilter == 'pending' ? 'btn-primary' : 'btn-secondary'; ?>">Pending</a>
                <a href="?status=paid" class="btn <?php echo $statusFilter == 'paid' ? 'btn-primary' : 'btn-secondary'; ?>">Paid</a>
            </div>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <div class="admin-section">
            <div class="table-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Order Number</th>
                            <th>Customer</th>
                            <th>Metode</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th>Transaction ID</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($payments)): ?>
                            <tr>
                                <td colspan="8" class="text-center">Tidak ada pembayaran</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($payments as $payment): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($payment['order_number']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($payment['user_name']); ?></td>
                                    <td><?php echo htmlspecialchars($payment['payment_method']); ?></td>
                                    <td>Rp. <?php echo number_format($payment['amount'], 0, ',', '.'); ?></td>
                                    <td>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="payment_id" value="<?php echo $payment['id']; ?>">
                                            <input type="hidden" name="order_id" value="<?php echo $payment['order_id']; ?>">
                                            <select name="status" class="form-select" style="width: auto; display: inline-block;" onchange="this.form.submit()">
                                                <option value="pending" <?php echo $payment['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                <option value="paid" <?php echo $payment['status'] == 'paid' ? 'selected' : ''; ?>>Paid</option>
                                                <option value="failed" <?php echo $payment['status'] == 'failed' ? 'selected' : ''; ?>>Failed</option>
                                                <option value="refunded" <?php echo $payment['status'] == 'refunded' ? 'selected' : ''; ?>>Refunded</option>
                                            </select>
                                            <input type="hidden" name="update_payment" value="1">
                                        </form>
                                    </td>
                                    <td><?php echo htmlspecialchars($payment['transaction_id'] ?? '-'); ?></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($payment['created_at'])); ?></td>
                                    <td>
                                        <?php if ($payment['payment_proof']): ?>
                                            <a href="<?php echo htmlspecialchars($payment['payment_proof']); ?>" target="_blank" class="btn btn-sm btn-primary">Lihat Bukti</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

