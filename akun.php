<?php
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/config/database.php';

if (isset($_POST['logout'])) {
    logout();
    redirect('/Brocelle/login.php');
}

$user = getCurrentUser();
if (!$user) {
    redirect('/Brocelle/login.php');
}

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    
    $conn = getDBConnection();
    $stmt = $conn->prepare("UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?");
    $stmt->bind_param("sssi", $name, $phone, $address, $user['id']);
    if ($stmt->execute()) {
        // Update session
        $user['name'] = $name;
        $user['phone'] = $phone;
        $user['address'] = $address;
        $_SESSION['user'] = $user;
        $_SESSION['message'] = 'Profil berhasil diupdate!';
        redirect('/Brocelle/akun.php');
    }
}

$message = $_SESSION['message'] ?? null;
unset($_SESSION['message']);

include __DIR__ . '/includes/header.php';
?>

<main class="main-content">
    <div class="container" style="max-width: 800px;">
        <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 24px;">
            <a href="javascript:history.back()" style="color: var(--text-white); text-decoration: none;">
                <i class="fas fa-arrow-left" style="font-size: 20px;"></i>
            </a>
            <h1 style="font-size: 24px; font-weight: 600;">Akun</h1>
        </div>

        <?php if ($message): ?>
            <div style="background-color: rgba(16, 185, 129, 0.2); border: 1px solid #10b981; color: #10b981; padding: 12px 16px; border-radius: 8px; margin-bottom: 24px;">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <!-- Profile Banner -->
        <div style="position: relative; height: 200px; background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=1920'); background-size: cover; background-position: center; border-radius: 12px; margin-bottom: 24px; display: flex; align-items: center; justify-content: center;">
            <div style="text-align: center;">
                <div style="width: 96px; height: 96px; background-color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                    <span style="color: white; font-size: 32px; font-weight: bold;">BA</span>
                </div>
                <h2 style="font-size: 24px;">
                    <span style="color: var(--primary);">BORCELLE</span> ADVENTURE
                </h2>
            </div>
        </div>

        <!-- User Information -->
        <div class="detail-section">
            <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 24px;">
                <div style="width: 64px; height: 64px; background-color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-user" style="color: white; font-size: 24px;"></i>
                </div>
                <div>
                    <h3 style="font-size: 20px; margin-bottom: 4px;">Kongor</h3>
                    <p style="color: var(--text-gray);"><?php echo htmlspecialchars($user['email'] ?? 'User'); ?></p>
                </div>
            </div>

            <form method="POST" action="">
                <div style="display: grid; gap: 16px;">
                    <div>
                        <label style="display: block; color: var(--text-gray); font-size: 14px; margin-bottom: 4px;">Nama</label>
                        <input type="text" name="name" class="form-control" 
                               value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required>
                    </div>
                    <div>
                        <label style="display: block; color: var(--text-gray); font-size: 14px; margin-bottom: 4px;">E-Mail</label>
                        <input type="email" class="form-control" 
                               value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" disabled>
                        <small style="color: var(--text-gray); font-size: 12px;">Email tidak dapat diubah</small>
                    </div>
                    <div>
                        <label style="display: block; color: var(--text-gray); font-size: 14px; margin-bottom: 4px;">Nomor Telepon</label>
                        <input type="text" name="phone" class="form-control" 
                               value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" 
                               placeholder="08xxxxxxxxxx">
                    </div>
                    <div>
                        <label style="display: block; color: var(--text-gray); font-size: 14px; margin-bottom: 4px;">Alamat</label>
                        <textarea name="address" class="form-control" rows="3" 
                                  placeholder="Masukkan alamat lengkap"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                    </div>
                </div>

                <div style="display: flex; gap: 12px; margin-top: 24px;">
                    <button type="submit" name="update_profile" class="btn btn-primary" style="flex: 1; padding: 12px; font-weight: 600;">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="/Brocelle/my-orders.php" class="btn btn-secondary" style="flex: 1; text-align: center; text-decoration: none; padding: 12px;">
                        <i class="fas fa-shopping-bag"></i> Pesanan Saya
                    </a>
                </div>
            </form>
        </div>

        <form method="POST" action="" style="margin-top: 24px;">
            <button type="submit" name="logout" class="btn" style="width: 100%; background-color: #ef4444; padding: 16px; font-size: 18px; font-weight: 600;">
                <i class="fas fa-sign-out-alt"></i> Log Out
            </button>
        </form>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

