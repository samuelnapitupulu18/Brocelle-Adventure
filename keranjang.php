<?php
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/config/database.php';

$cart = getCart();
$total = getCartTotal();

// Group cart items by category
$groupedItems = [];
foreach ($cart as $item) {
    $category = $item['product']['category'];
    if (!isset($groupedItems[$category])) {
        $groupedItems[$category] = [];
    }
    $groupedItems[$category][] = $item;
}

$message = $_SESSION['message'] ?? null;
unset($_SESSION['message']);

include __DIR__ . '/includes/header.php';
?>

<main class="main-content">
    <div class="container">
        <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 24px;">
            <a href="javascript:history.back()" style="color: var(--text-white); text-decoration: none;">
                <i class="fas fa-arrow-left" style="font-size: 20px;"></i>
            </a>
            <h1 style="font-size: 24px; font-weight: 600;">Keranjangku</h1>
        </div>

        <?php if ($message): ?>
            <div style="background-color: var(--primary); color: white; padding: 12px 16px; border-radius: 8px; margin-bottom: 24px;">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <?php if (empty($cart)): ?>
            <div class="empty-state">
                <i class="fas fa-shopping-cart" style="font-size: 64px; color: var(--text-gray); margin-bottom: 16px;"></i>
                <p style="font-size: 18px; margin-bottom: 24px;">Keranjang Anda kosong</p>
                <a href="/Brocelle/index.php" class="btn btn-primary">Mulai Berbelanja</a>
            </div>
        <?php else: ?>
            <?php if (!isLoggedIn()): ?>
                <div style="background-color: rgba(245, 158, 11, 0.2); border: 1px solid #f59e0b; color: #f59e0b; padding: 12px 16px; border-radius: 8px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px;">
                    <i class="fas fa-info-circle"></i>
                    <span>Silakan <a href="/Brocelle/login.php" style="color: #f59e0b; text-decoration: underline; font-weight: 600;">login</a> untuk melanjutkan checkout</span>
                </div>
            <?php endif; ?>
            <?php foreach ($groupedItems as $category => $items): ?>
                <div style="margin-bottom: 32px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                        <h2 style="font-size: 24px;"><?php echo htmlspecialchars($category); ?></h2>
                        <button class="btn btn-secondary" style="padding: 8px 16px;">Ubah</button>
                    </div>

                    <?php foreach ($items as $item): ?>
                        <div class="cart-item">
                            <img src="<?php echo htmlspecialchars($item['product']['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($item['product']['name']); ?>" 
                                 class="cart-item-image">
                            
                            <div class="cart-item-info">
                                <h3 class="cart-item-name"><?php echo htmlspecialchars($item['product']['name']); ?></h3>
                                <div class="cart-item-price">
                                    <?php echo formatRupiah($item['product']['price']); ?>/<?php echo htmlspecialchars($item['product']['price_unit']); ?>
                                </div>

                                <div class="quantity-controls">
                                    <form action="/Brocelle/cart-action.php" method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="update_quantity">
                                        <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                        <input type="hidden" name="quantity" value="<?php echo $item['quantity'] - 1; ?>">
                                        <button type="submit" class="qty-btn">-</button>
                                    </form>
                                    <span class="qty-value"><?php echo $item['quantity']; ?></span>
                                    <form action="/Brocelle/cart-action.php" method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="update_quantity">
                                        <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                        <input type="hidden" name="quantity" value="<?php echo $item['quantity'] + 1; ?>">
                                        <button type="submit" class="qty-btn">+</button>
                                    </form>
                                </div>
                            </div>

                            <form action="/Brocelle/cart-action.php" method="POST">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                <button type="submit" class="remove-btn">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>

            <div class="cart-bottom">
                <div class="cart-bottom-content">
                    <div>
                        <span class="cart-total-label">Total</span>
                        <div class="cart-total"><?php echo formatRupiah($total); ?></div>
                    </div>
                    <?php if (isLoggedIn()): ?>
                        <a href="/Brocelle/checkout.php" class="btn btn-primary" style="padding: 12px 24px; font-weight: 600;">
                            Checkout (<?php echo count($cart); ?>)
                        </a>
                    <?php else: ?>
                        <a href="/Brocelle/login.php" class="btn btn-primary" style="padding: 12px 24px; font-weight: 600;">
                            Login untuk Checkout
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

