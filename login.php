<?php
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/config/database.php';

$isLogin = !isset($_GET['register']);
$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($isLogin) {
        // Login
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        $user = loginUser($email, $password);
        if ($user) {
            $_SESSION['user'] = $user;
            // Check if there's a redirect after login
            $redirect = $_SESSION['redirect_after_login'] ?? null;
            unset($_SESSION['redirect_after_login']);
            
            // Redirect admin to admin panel
            if ($user['role'] == 'admin') {
                redirect('/Brocelle/admin/index.php');
            } else {
                redirect($redirect ?: '/Brocelle/index.php');
            }
        } else {
            $error = 'Email atau password salah!';
        }
    } else {
        // Register
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        if ($password != $confirmPassword) {
            $error = 'Password tidak cocok!';
        } else {
            $userData = [
                'name' => 'User',
                'email' => $email,
                'password' => $password
            ];
            
            if (saveUser($userData)) {
                // Get user data from database
                $user = loginUser($email, $password);
                if ($user) {
                    $_SESSION['user'] = $user;
                    redirect('/Brocelle/index.php');
                }
            } else {
                $error = 'Email sudah terdaftar!';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $isLogin ? 'Login' : 'Daftar'; ?> - Borcelle Adventure</title>
    <link rel="stylesheet" href="/Brocelle/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <?php if (!$isLogin): ?>
                <a href="?login" style="display: inline-flex; align-items: center; gap: 8px; color: var(--text-gray); text-decoration: none; margin-bottom: 24px;">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            <?php endif; ?>
            
            <div style="text-align: center; margin-bottom: 32px;">
                <h1 style="font-size: 24px; margin-bottom: 8px; color: white;">
                    <span style="color: var(--primary);">BORCELLE</span> ADVENTURE
                </h1>
                <p style="color: var(--text-gray);">Borchelle Adventure</p>
            </div>

            <?php if ($error): ?>
                <div style="background-color: rgba(239, 68, 68, 0.2); border: 1px solid #ef4444; color: #ef4444; padding: 12px; border-radius: 8px; margin-bottom: 24px;">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($isLogin): ?>
                <div style="text-align: center; margin-bottom: 32px;">
                    <p style="color: var(--text-gray); margin-bottom: 24px; font-size: 14px; line-height: 1.6;">
                        Selamat datang di Borcelle Adventure. Silakan masuk untuk melanjutkan.
                    </p>
                    <div style="display: flex; gap: 12px;">
                        <a href="?login" class="btn btn-primary" style="flex: 1; padding: 12px;">Masuk</a>
                        <a href="?register" class="btn btn-secondary" style="flex: 1; padding: 12px;">Daftar</a>
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px;">
                    <a href="javascript:history.back()" style="color: var(--text-white); text-decoration: none;">
                        <i class="fas fa-arrow-left" style="font-size: 18px;"></i>
                    </a>
                    <h2 style="font-size: 24px; font-weight: 600;">Masuk</h2>
                </div>
                <form method="POST" action="">
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <div style="position: relative;">
                            <i class="fas fa-envelope" style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--text-gray);"></i>
                            <input type="email" name="email" placeholder="emailbayu@gmail.com" 
                                   class="form-input" style="padding-left: 48px;" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <div style="position: relative;">
                            <i class="fas fa-lock" style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--text-gray);"></i>
                            <input type="password" name="password" placeholder="passwordbayu" 
                                   class="form-input" style="padding-left: 48px;" required>
                        </div>
                    </div>

                    <div style="text-align: right; margin-bottom: 24px;">
                        <a href="#" style="color: var(--primary); font-size: 14px;">Lupa Password?</a>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px; font-size: 18px; font-weight: 600;">
                        Masuk
                    </button>
                </form>
            <?php else: ?>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px;">
                    <a href="?login" style="color: var(--text-white); text-decoration: none;">
                        <i class="fas fa-arrow-left" style="font-size: 18px;"></i>
                    </a>
                    <h2 style="font-size: 24px; font-weight: 600;">Daftar</h2>
                </div>
                <form method="POST" action="">
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <div style="position: relative;">
                            <i class="fas fa-envelope" style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--text-gray);"></i>
                            <input type="email" name="email" placeholder="emailbayu@gmail.com" 
                                   class="form-input" style="padding-left: 48px;" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <div style="position: relative;">
                            <i class="fas fa-lock" style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--text-gray);"></i>
                            <input type="password" name="password" placeholder="passwordbaru" 
                                   class="form-input" style="padding-left: 48px;" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password</label>
                        <div style="position: relative;">
                            <i class="fas fa-lock" style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--text-gray);"></i>
                            <input type="password" name="confirm_password" placeholder="passwordbaru" 
                                   class="form-input" style="padding-left: 48px;" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px; font-size: 18px; font-weight: 600;">
                        Daftar
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

