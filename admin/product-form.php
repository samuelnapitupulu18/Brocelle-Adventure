<?php
require_once __DIR__ . '/../config/init.php';
require_once __DIR__ . '/../config/database.php';

if (!isLoggedIn() || getCurrentUser()['role'] != 'admin') {
    redirect('/Brocelle/login.php');
}

$conn = getDBConnection();
$product = null;
$id = $_GET['id'] ?? null;

if ($id) {
    $product = getProductById($id);
    if (!$product) {
        redirect('products.php');
    }
}

$categories = getCategoriesWithDetail();
$message = $_SESSION['message'] ?? null;
unset($_SESSION['message']);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $categoryId = intval($_POST['category_id'] ?? 0);
    $description = $_POST['description'] ?? '';
    $price = floatval($_POST['price'] ?? 0);
    $priceUnit = $_POST['price_unit'] ?? '';
    $image = $_POST['image'] ?? '';
    $stock = intval($_POST['stock'] ?? 0);
    $status = $_POST['status'] ?? 'active';
    $details = json_encode(explode("\n", $_POST['details'] ?? ''));
    
    // Handle file upload
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
        $uploadDir = __DIR__ . '/../assets/images/products/';
        
        // Create directory if not exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $fileType = $_FILES['image_file']['type'];
        
        if (in_array($fileType, $allowedTypes)) {
            $fileExtension = pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION);
            $fileName = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '_', $name))) . '_' . time() . '.' . $fileExtension;
            $targetPath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $targetPath)) {
                $image = '/Brocelle/assets/images/products/' . $fileName;
            } else {
                $message = 'Error: Gagal upload file.';
            }
        } else {
            $message = 'Error: Tipe file tidak didukung. Gunakan JPG, PNG, GIF, atau WebP.';
        }
    }
    
    if ($id) {
        // Update
        $stmt = $conn->prepare("UPDATE products SET name = ?, category_id = ?, description = ?, price = ?, price_unit = ?, image = ?, stock = ?, status = ?, details = ? WHERE id = ?");
        $stmt->bind_param("sisdssissi", $name, $categoryId, $description, $price, $priceUnit, $image, $stock, $status, $details, $id);
    } else {
        // Insert
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        $stmt = $conn->prepare("INSERT INTO products (name, slug, category_id, description, price, price_unit, image, stock, status, details) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssisdssiss", $name, $slug, $categoryId, $description, $price, $priceUnit, $image, $stock, $status, $details);
    }
    
    if ($stmt->execute()) {
        $_SESSION['message'] = $id ? 'Produk berhasil diupdate!' : 'Produk berhasil ditambahkan!';
        redirect('products.php');
    } else {
        $message = 'Error: ' . $conn->error;
    }
}

include __DIR__ . '/includes/header.php';
?>

<div class="admin-container">
    <div class="admin-content">
        <div class="section-header">
            <h1 class="admin-title"><?php echo $id ? 'Edit' : 'Tambah'; ?> Produk</h1>
            <a href="products.php" class="btn btn-secondary">Kembali</a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <div class="admin-section">
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">Nama Produk *</label>
                        <input type="text" name="name" class="form-control" 
                               value="<?php echo htmlspecialchars($product['name'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Kategori *</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Pilih Kategori</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" 
                                        <?php echo ($product['category_id'] ?? '') == $cat['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
                </div>

                <div class="grid-3">
                    <div class="form-group">
                        <label class="form-label">Harga *</label>
                        <input type="number" name="price" class="form-control" step="0.01" 
                               value="<?php echo $product['price'] ?? ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Satuan Harga *</label>
                        <input type="text" name="price_unit" class="form-control" 
                               value="<?php echo htmlspecialchars($product['price_unit'] ?? 'jam'); ?>" 
                               placeholder="jam / 24 jam" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stock" class="form-control" 
                               value="<?php echo $product['stock'] ?? 0; ?>" min="0">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Gambar Produk</label>
                    <?php if (isset($product['image']) && $product['image']): ?>
                        <div style="margin-bottom: 12px;">
                            <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                                 alt="Current image" 
                                 style="max-width: 200px; max-height: 200px; border-radius: 8px; border: 1px solid #ddd;">
                            <p style="color: #666; font-size: 14px; margin-top: 8px;">Gambar saat ini</p>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="image_file" class="form-control" accept="image/*">
                    <p style="color: #666; font-size: 14px; margin-top: 8px;">
                        Upload gambar baru (JPG, PNG, GIF, WebP) atau biarkan kosong untuk tetap menggunakan gambar lama
                    </p>
                    <input type="hidden" name="image" value="<?php echo htmlspecialchars($product['image'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Detail Produk (satu per baris)</label>
                    <textarea name="details" class="form-control" rows="5"><?php 
                        if (isset($product['details']) && is_array($product['details'])) {
                            echo htmlspecialchars(implode("\n", $product['details']));
                        }
                    ?></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="active" <?php echo ($product['status'] ?? 'active') == 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo ($product['status'] ?? '') == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>

                <div style="display: flex; gap: 12px; margin-top: 24px;">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="products.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

