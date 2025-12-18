<?php
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/config/database.php';

if (!isLoggedIn()) {
    redirect('/Brocelle/login.php');
}

$orderId = intval($_GET['order_id'] ?? 0);
$order = getOrderById($orderId);
if (!$order || $order['user_id'] != getCurrentUser()['id']) {
    redirect('/Brocelle/index.php');
}

$orderItems = getOrderItems($orderId);
$payment = getPaymentByOrderId($orderId);

$message = $_SESSION['message'] ?? null;
$error = null;
unset($_SESSION['message']);

// Handle payment proof upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['payment_proof'])) {
    $uploadDir = __DIR__ . '/uploads/payments/';
    if (!is_dir($uploadDir)) {
        @mkdir($uploadDir, 0777, true);
    }
    
    // Validate file
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    $fileType = $_FILES['payment_proof']['type'];
    $fileSize = $_FILES['payment_proof']['size'];
    
    if (!in_array($fileType, $allowedTypes)) {
        $error = 'Format file tidak didukung. Gunakan JPG, PNG, atau GIF.';
    } elseif ($fileSize > 2097152) { // 2MB
        $error = 'Ukuran file terlalu besar. Maksimal 2MB.';
    } else {
        $fileName = time() . '_' . uniqid() . '_' . basename($_FILES['payment_proof']['name']);
        $targetFile = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['payment_proof']['tmp_name'], $targetFile)) {
            $paymentProof = '/Brocelle/uploads/payments/' . $fileName;
            $transactionId = $_POST['transaction_id'] ?? '';
            
            $conn = getDBConnection();
            $stmt = $conn->prepare("UPDATE payments SET payment_proof = ?, transaction_id = ? WHERE order_id = ?");
            $stmt->bind_param("ssi", $paymentProof, $transactionId, $orderId);
            $stmt->execute();
            
            $_SESSION['message'] = 'Bukti pembayaran berhasil diupload! Menunggu konfirmasi admin.';
            redirect("payment.php?order_id=$orderId");
        } else {
            $error = 'Gagal upload bukti pembayaran. Pastikan folder uploads/payments/ bisa ditulis.';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<main class="main-content">
    <div class="container" style="max-width: 800px;">
        <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 24px;">
            <a href="javascript:history.back()" style="color: var(--text-white); text-decoration: none;">
                <i class="fas fa-arrow-left" style="font-size: 20px;"></i>
            </a>
            <h1 style="font-size: 24px; font-weight: 600;">Pembayaran</h1>
        </div>

        <?php if ($message): ?>
            <div style="background-color: rgba(16, 185, 129, 0.2); border: 1px solid #10b981; color: #10b981; padding: 12px 16px; border-radius: 8px; margin-bottom: 24px;">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div style="background-color: rgba(239, 68, 68, 0.2); border: 1px solid #ef4444; color: #ef4444; padding: 12px 16px; border-radius: 8px; margin-bottom: 24px;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- Order Summary -->
        <div class="detail-section" style="margin-bottom: 24px;">
            <h2 style="margin-bottom: 16px;">Ringkasan Pesanan</h2>
            <p><strong>Order Number:</strong> <?php echo htmlspecialchars($order['order_number']); ?></p>
            <p><strong>Total Pembayaran:</strong> <span style="color: var(--primary); font-size: 24px; font-weight: bold;">
                Rp. <?php echo number_format($order['total_amount'], 0, ',', '.'); ?>
            </span></p>
            <p><strong>Metode Pembayaran:</strong> <?php echo htmlspecialchars($payment['payment_method']); ?></p>
            <p><strong>Status:</strong> 
                <span class="badge badge-<?php echo $payment['status']; ?>" style="padding: 6px 12px; border-radius: 6px; font-size: 14px;">
                    <?php echo ucfirst($payment['status']); ?>
                </span>
            </p>
        </div>

        <!-- Payment Instructions -->
        <?php if ($payment['payment_method'] == 'Transfer bank'): ?>
        <div class="detail-section" style="margin-bottom: 24px;">
            <h2 style="margin-bottom: 16px;">Instruksi Pembayaran</h2>
            <div style="background-color: var(--dark-lighter); padding: 16px; border-radius: 8px;">
                <p style="margin-bottom: 12px;"><strong>Transfer ke:</strong></p>
                <p style="margin-bottom: 8px;">Bank: <strong>BCA (Bank Central Asia)</strong></p>
                <p style="margin-bottom: 8px;">No. Rekening: <strong style="font-size: 18px; color: var(--primary);">1234567890</strong></p>
                <p style="margin-bottom: 8px;">Atas Nama: <strong>Borcelle Adventure</strong></p>
                <p style="margin-top: 16px; color: var(--text-gray); font-size: 14px;">
                    Silakan transfer sesuai jumlah yang tertera dan upload bukti pembayaran di bawah ini.
                </p>
            </div>
        </div>
        <?php elseif ($payment['payment_method'] == 'E-Wallet'): ?>
        <div class="detail-section" style="margin-bottom: 24px;">
            <h2 style="margin-bottom: 16px;">Instruksi Pembayaran</h2>
            <div style="background-color: var(--dark-lighter); padding: 16px; border-radius: 8px;">
                <p style="margin-bottom: 12px;"><strong>E-Wallet:</strong></p>
                <p style="margin-bottom: 8px;">DANA/OVO/GoPay: <strong style="font-size: 18px; color: var(--primary);">081234567890</strong></p>
                <p style="margin-bottom: 8px;">Atas Nama: <strong>Borcelle Adventure</strong></p>
                <p style="margin-top: 16px; color: var(--text-gray); font-size: 14px;">
                    Silakan transfer sesuai jumlah yang tertera dan upload bukti pembayaran di bawah ini.
                </p>
            </div>
        </div>
        <?php else: ?>
        <div class="detail-section" style="margin-bottom: 24px;">
            <h2 style="margin-bottom: 16px;">Pembayaran Cash</h2>
            <div style="background-color: rgba(16, 185, 129, 0.2); border: 1px solid #10b981; padding: 16px; border-radius: 8px;">
                <p style="color: var(--text-gray);">
                    Pembayaran akan dilakukan saat pengambilan peralatan. Pastikan Anda hadir sesuai tanggal yang telah ditentukan.
                </p>
            </div>
        </div>
        <?php endif; ?>

        <!-- Upload Payment Proof -->
        <?php if ($payment['status'] == 'pending' && $payment['payment_method'] != 'Cash'): ?>
        <div class="detail-section">
            <h2 style="margin-bottom: 16px;">Upload Bukti Pembayaran</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group" style="margin-bottom: 16px;">
                    <label class="form-label" style="color: var(--text-gray); font-size: 14px; margin-bottom: 8px; display: block;">Transaction ID / No. Referensi</label>
                    <input type="text" name="transaction_id" 
                           placeholder="Masukkan nomor referensi transfer" 
                           value="<?php echo htmlspecialchars($payment['transaction_id'] ?? ''); ?>"
                           style="background-color: var(--dark-lighter); border: 1px solid var(--dark-lighter); color: white; padding: 12px; border-radius: 8px; width: 100%;">
                </div>
                
                <div class="form-group" style="margin-bottom: 16px;">
                    <label class="form-label" style="color: var(--text-gray); font-size: 14px; margin-bottom: 8px; display: block;">Bukti Pembayaran (Gambar)</label>
                    <input type="file" name="payment_proof" accept="image/*" required
                           style="background-color: var(--dark-lighter); border: 1px solid var(--dark-lighter); color: white; padding: 12px; border-radius: 8px; width: 100%;">
                    <small style="color: var(--text-gray); font-size: 12px; display: block; margin-top: 4px;">Format: JPG, PNG, maksimal 2MB</small>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; font-weight: 600;">
                    <i class="fas fa-upload"></i> Upload Bukti Pembayaran
                </button>
            </form>
        </div>
        <?php elseif ($payment['payment_method'] == 'Cash' && $payment['status'] == 'pending'): ?>
        <div class="detail-section">
            <div style="text-align: center; padding: 32px;">
                <i class="fas fa-money-bill-wave" style="font-size: 64px; color: var(--primary); margin-bottom: 16px;"></i>
                <h3 style="margin-bottom: 8px;">Pembayaran Cash</h3>
                <p style="color: var(--text-gray);">
                    Pembayaran akan dilakukan saat pengambilan peralatan. Pastikan Anda hadir sesuai tanggal yang telah ditentukan.
                </p>
            </div>
        </div>
        <?php endif; ?>

        <!-- Payment Status -->
        <?php if ($payment['status'] != 'pending'): ?>
        <div class="detail-section">
            <h2 style="margin-bottom: 16px;">Status Pembayaran</h2>
            <div style="text-align: center; padding: 32px;">
                <?php if ($payment['status'] == 'paid'): ?>
                    <i class="fas fa-check-circle" style="font-size: 64px; color: #10b981; margin-bottom: 16px;"></i>
                    <h3 style="color: #10b981; margin-bottom: 8px;">Pembayaran Diterima</h3>
                    <p style="color: var(--text-gray);">Pembayaran Anda telah dikonfirmasi. Pesanan sedang diproses.</p>
                <?php elseif ($payment['status'] == 'failed'): ?>
                    <i class="fas fa-times-circle" style="font-size: 64px; color: #ef4444; margin-bottom: 16px;"></i>
                    <h3 style="color: #ef4444; margin-bottom: 8px;">Pembayaran Gagal</h3>
                    <p style="color: var(--text-gray);">Silakan hubungi admin untuk informasi lebih lanjut.</p>
                <?php endif; ?>
                
                <?php if ($payment['payment_proof']): ?>
                    <div style="margin-top: 24px;">
                        <p style="margin-bottom: 12px;"><strong>Bukti Pembayaran:</strong></p>
                        <img src="<?php echo htmlspecialchars($payment['payment_proof']); ?>" 
                             alt="Payment Proof" 
                             style="max-width: 100%; border-radius: 8px; border: 1px solid var(--dark-lighter);">
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <div style="margin-top: 32px; text-align: center;">
            <a href="pesanan.php?id=<?php echo $orderId; ?>" class="btn btn-secondary">Lihat Detail Pesanan</a>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
