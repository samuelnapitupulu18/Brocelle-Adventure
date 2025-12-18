<?php
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/config/database.php';

$productId = intval($_GET['id'] ?? 0);
if (!$productId) {
    redirect('/Brocelle/index.php');
}

$product = getProductById($productId);
if (!$product) {
    redirect('/Brocelle/index.php');
}

include __DIR__ . '/includes/header.php';
?>

<main class="main-content">
    <div class="detail-container">
        <a href="javascript:history.back()" class="back-btn">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>

        <div class="detail-grid">
            <div>
                <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                     class="detail-image">
            </div>

            <div>
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                <div class="detail-price">
                    <?php echo formatRupiah($product['price']); ?>/<?php echo htmlspecialchars($product['price_unit']); ?>
                </div>

                <div class="detail-section">
                    <h2>Detail Produk</h2>
                    <ul class="detail-list">
                        <?php foreach ($product['details'] as $detail): ?>
                            <li><?php echo htmlspecialchars($detail); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="detail-section">
                    <h2>Deskripsi Produk</h2>
                    <p style="color: var(--text-gray); line-height: 1.8;">
                        <?php echo htmlspecialchars($product['description']); ?>
                    </p>
                </div>

                                <div class="detail-actions">
                    <?php if (!isLoggedIn()): ?>
                        <a href="/Brocelle/login.php" class="btn btn-primary btn-large" style="flex: 1; text-align: center; text-decoration: none;">
                            Login untuk Membeli
                        </a>
                    <?php else: ?>
                        <form action="/Brocelle/cart-action.php" method="POST" style="flex: 1;">
                            <input type="hidden" name="action" value="buy_now">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <button type="submit" class="btn btn-primary btn-large" style="width: 100%;">Beli Langsung</button>
                        </form>
                        <form action="/Brocelle/cart-action.php" method="POST" style="flex: 1;">
                            <input type="hidden" name="action" value="add_to_cart">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <button type="submit" class="btn btn-secondary btn-large" style="width: 100%;">+ Keranjang</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>

