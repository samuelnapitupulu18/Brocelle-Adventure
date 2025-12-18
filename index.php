<?php
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/config/database.php';

// Redirect ke splash jika pertama kali (uncomment untuk enable)
// if (!isset($_SESSION['visited'])) {
//     $_SESSION['visited'] = true;
//     redirect('/Brocelle/splash.php');
// }

$category = $_GET['category'] ?? 'Rekomendasi';
$search = $_GET['search'] ?? '';
$categories = getCategories();

// Get products based on category or search
if (!empty($search)) {
    $conn = getDBConnection();
    $searchTerm = "%$search%";
    $stmt = $conn->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug 
                           FROM products p 
                           JOIN categories c ON p.category_id = c.id 
                           WHERE p.status = 'active' AND (p.name LIKE ? OR p.description LIKE ?)
                           ORDER BY p.created_at DESC");
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $row['details'] = json_decode($row['details'], true) ?: [];
        $products[] = $row;
    }
} elseif ($category == 'Rekomendasi') {
    $products = getProductsByCategory('Rekomendasi');
} else {
    $products = getProductsByCategory($category);
}

$message = $_SESSION['message'] ?? null;
$error = $_SESSION['error'] ?? null;
unset($_SESSION['message'], $_SESSION['error']);

include __DIR__ . '/includes/header.php';
?>

<main class="main-content">
    <div class="container">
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

        <!-- Category Tabs -->
        <div class="category-section">
            <div class="category-tabs">
                <?php foreach ($categories as $cat): ?>
                    <a href="?category=<?php echo urlencode($cat); ?>" 
                       class="category-btn <?php echo $category == $cat ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($cat); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="products-section">
            <?php if (!empty($search)): ?>
                <div style="margin-bottom: 16px;">
                    <p style="color: var(--text-gray);">
                        Hasil pencarian untuk "<strong><?php echo htmlspecialchars($search); ?></strong>" 
                        (<?php echo count($products); ?> hasil)
                    </p>
                    <a href="/Brocelle/index.php" style="color: var(--primary); text-decoration: none;">
                        <i class="fas fa-times"></i> Hapus filter
                    </a>
                </div>
            <?php endif; ?>
            
            <?php if (empty($products)): ?>
                <div class="empty-state">
                    <i class="fas fa-search" style="font-size: 64px; color: var(--text-gray); margin-bottom: 16px;"></i>
                    <p style="font-size: 18px; margin-bottom: 8px;">
                        <?php echo !empty($search) ? 'Tidak ada produk yang ditemukan' : 'Tidak ada produk dalam kategori ini'; ?>
                    </p>
                    <?php if (!empty($search)): ?>
                        <a href="/Brocelle/index.php" class="btn btn-primary">Lihat Semua Produk</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                        <a href="/Brocelle/produk.php?id=<?php echo $product['id']; ?>" class="product-card">
                            <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                 class="product-image">
                            <div class="product-info">
                                <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                                <div class="product-price">
                                    <?php echo formatRupiah($product['price']); ?>
                                </div>
                                <div class="product-price-unit">/<?php echo htmlspecialchars($product['price_unit']); ?></div>
                                <div class="product-actions">
                                    <?php if (!isLoggedIn()): ?>
                                        <a href="/Brocelle/login.php" class="btn btn-primary" style="flex: 1; text-align: center; text-decoration: none;" onclick="event.stopPropagation();">
                                            Login untuk Membeli
                                        </a>
                                    <?php else: ?>
                                        <form action="/Brocelle/cart-action.php" method="POST" style="flex: 1;" onsubmit="event.stopPropagation();">
                                            <input type="hidden" name="action" value="buy_now">
                                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                            <button type="submit" class="btn btn-primary">Beli Langsung</button>
                                        </form>
                                        <form action="/Brocelle/cart-action.php" method="POST" style="flex: 1;" onsubmit="event.stopPropagation();">
                                            <input type="hidden" name="action" value="add_to_cart">
                                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                            <button type="submit" class="btn btn-secondary">+ Keranjang</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
