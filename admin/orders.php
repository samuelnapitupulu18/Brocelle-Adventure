<?php
require_once __DIR__ . '/../config/init.php';
require_once __DIR__ . '/../config/database.php';

if (!isLoggedIn() || getCurrentUser()['role'] != 'admin') {
    redirect('/Brocelle/login.php');
}

$conn = getDBConnection();

// Handle status update
if (isset($_POST['update_status'])) {
    $orderId = intval($_POST['order_id']);
    $orderStatus = $_POST['order_status'];
    $stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE id = ?");
    $stmt->bind_param("si", $orderStatus, $orderId);
    $stmt->execute();
    $_SESSION['message'] = 'Status pesanan berhasil diupdate!';
    redirect('orders.php');
}

$statusFilter = $_GET['status'] ?? 'all';
$sql = "SELECT o.*, u.name as user_name, u.email as user_email 
        FROM orders o 
        JOIN users u ON o.user_id = u.id";

if ($statusFilter != 'all') {
    $sql .= " WHERE o.order_status = ?";
}

$sql .= " ORDER BY o.created_at DESC";

$stmt = $conn->prepare($sql);
if ($statusFilter != 'all') {
    $stmt->bind_param("s", $statusFilter);
}
$stmt->execute();
$orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$message = $_SESSION['message'] ?? null;
unset($_SESSION['message']);

include __DIR__ . '/includes/header.php';
?>

<div class="admin-container">
    <div class="admin-content">
        <div class="section-header">
            <h1 class="admin-title">Manajemen Pesanan</h1>
            <div style="display: flex; gap: 8px;">
                <a href="?status=all" class="btn <?php echo $statusFilter == 'all' ? 'btn-primary' : 'btn-secondary'; ?>">Semua</a>
                <a href="?status=pending" class="btn <?php echo $statusFilter == 'pending' ? 'btn-primary' : 'btn-secondary'; ?>">Pending</a>
                <a href="?status=confirmed" class="btn <?php echo $statusFilter == 'confirmed' ? 'btn-primary' : 'btn-secondary'; ?>">Confirmed</a>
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
                            <th>Total</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($orders)): ?>
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada pesanan</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($order['order_number']); ?></strong></td>
                                    <td>
                                        <div><?php echo htmlspecialchars($order['user_name']); ?></div>
                                        <small style="color: var(--text-gray);"><?php echo htmlspecialchars($order['user_email']); ?></small>
                                    </td>
                                    <td>Rp. <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></td>
                                    <td>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                            <select name="order_status" class="form-select" style="width: auto; display: inline-block;" onchange="this.form.submit()">
                                                <option value="pending" <?php echo $order['order_status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                <option value="confirmed" <?php echo $order['order_status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                                <option value="processing" <?php echo $order['order_status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                                <option value="shipped" <?php echo $order['order_status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                                <option value="delivered" <?php echo $order['order_status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                                <option value="cancelled" <?php echo $order['order_status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                            </select>
                                            <input type="hidden" name="update_status" value="1">
                                        </form>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?php echo $order['payment_status']; ?>">
                                            <?php echo ucfirst($order['payment_status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                                    <td>
                                        <a href="order-detail.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-primary">Detail</a>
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

