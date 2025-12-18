<?php
// Konfigurasi Database MySQL
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'dbbrocelle');

// Koneksi Database
function getDBConnection() {
    static $conn = null;
    if ($conn === null) {
        try {
            $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            $conn->set_charset("utf8mb4");
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
        } catch (Exception $e) {
            die("Database connection error: " . $e->getMessage());
        }
    }
    return $conn;
}

// Fungsi untuk membaca data produk
function getProducts($categoryId = null, $status = 'active') {
    $conn = getDBConnection();
    $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
            FROM products p 
            JOIN categories c ON p.category_id = c.id 
            WHERE p.status = ?";
    $params = [$status];
    $types = "s";
    
    if ($categoryId) {
        $sql .= " AND p.category_id = ?";
        $params[] = $categoryId;
        $types .= "i";
    }
    
    $sql .= " ORDER BY p.created_at DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $row['details'] = json_decode($row['details'], true) ?: [];
        $products[] = $row;
    }
    
    return $products;
}

// Fungsi untuk mendapatkan produk berdasarkan ID
function getProductById($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug 
                            FROM products p 
                            JOIN categories c ON p.category_id = c.id 
                            WHERE p.id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $row['details'] = json_decode($row['details'], true) ?: [];
        return $row;
    }
    return null;
}

// Fungsi untuk mendapatkan produk berdasarkan kategori (slug atau name)
function getProductsByCategory($category) {
    $conn = getDBConnection();
    
    // Cek apakah kategori adalah slug atau name
    $stmt = $conn->prepare("SELECT id FROM categories WHERE slug = ? OR name = ? LIMIT 1");
    $stmt->bind_param("ss", $category, $category);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($category == 'Rekomendasi') {
        // Return 6 produk terbaru
        return array_slice(getProducts(), 0, 6);
    }
    
    if ($cat = $result->fetch_assoc()) {
        return getProducts($cat['id']);
    }
    
    return [];
}

// Fungsi untuk mendapatkan semua kategori (return array of names untuk kompatibilitas)
function getCategories() {
    $conn = getDBConnection();
    $result = $conn->query("SELECT name FROM categories ORDER BY name");
    $categories = ['Rekomendasi']; // Always include Rekomendasi first
    while ($row = $result->fetch_assoc()) {
        if ($row['name'] != 'Rekomendasi') {
            $categories[] = $row['name'];
        }
    }
    return $categories;
}

// Fungsi untuk mendapatkan semua kategori dengan detail
function getCategoriesWithDetail() {
    $conn = getDBConnection();
    $result = $conn->query("SELECT * FROM categories ORDER BY name");
    $categories = [];
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
    return $categories;
}

// Fungsi untuk menyimpan user
function saveUser($userData) {
    $conn = getDBConnection();
    
    // Cek apakah email sudah ada
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $userData['email']);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        return false; // Email sudah terdaftar
    }
    
    // Use plain text password (no hashing)
    $plainPassword = $userData['password'];
    
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, phone, address) VALUES (?, ?, ?, ?, ?)");
    
    // Assign to variables first (bind_param requires variables, not expressions)
    $phone = $userData['phone'] ?? '';
    $address = $userData['address'] ?? '';
    
    $stmt->bind_param("sssss", 
        $userData['name'],
        $userData['email'],
        $plainPassword,
        $phone,
        $address
    );
    
    return $stmt->execute();
}

// Fungsi untuk login user
function loginUser($email, $password) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($user = $result->fetch_assoc()) {
        if ($password === $user['password']) {
            unset($user['password']); // Jangan return password
            return $user;
        }
    }
    return false;
}

// Fungsi untuk menyimpan order
function saveOrder($orderData) {
    $conn = getDBConnection();
    $conn->begin_transaction();
    
    try {
        // Generate order number
        $orderNumber = 'ORD' . date('Ymd') . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        
        // Assign to variables first (bind_param requires variables, not expressions)
        $shippingCost = $orderData['shipping_cost'] ?? 0;
        $paymentMethod = $orderData['payment_method'] ?? 'Transfer bank';
        
        // Insert order
        $stmt = $conn->prepare("INSERT INTO orders (order_number, user_id, total_amount, shipping_cost, payment_method, pickup_date, return_date, shipping_address) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("siddssss",
            $orderNumber,
            $orderData['user_id'],
            $orderData['total_amount'],
            $shippingCost,
            $paymentMethod,
            $orderData['pickup_date'],
            $orderData['return_date'],
            $orderData['shipping_address']
        );
        $stmt->execute();
        $orderId = $conn->insert_id;
        
        // Insert order items
        foreach ($orderData['items'] as $item) {
            $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price, subtotal) 
                                   VALUES (?, ?, ?, ?, ?)");
            $subtotal = $item['price'] * $item['quantity'];
            $stmt->bind_param("iiidd",
                $orderId,
                $item['product_id'],
                $item['quantity'],
                $item['price'],
                $subtotal
            );
            $stmt->execute();
        }
        
        // Insert payment record
        $stmt = $conn->prepare("INSERT INTO payments (order_id, payment_method, amount, status) 
                               VALUES (?, ?, ?, 'pending')");
        $stmt->bind_param("isd",
            $orderId,
            $paymentMethod,
            $orderData['total_amount']
        );
        $stmt->execute();
        
        $conn->commit();
        return $orderId;
    } catch (Exception $e) {
        $conn->rollback();
        return false;
    }
}

// Fungsi untuk mendapatkan cart dari session
function getCart() {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    return $_SESSION['cart'];
}

// Fungsi untuk menambahkan ke cart
function addToCart($productId, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    $product = getProductById($productId);
    if (!$product) {
        return false;
    }
    
    // Cek apakah produk sudah ada di cart
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['product_id'] == $productId) {
            $item['quantity'] += $quantity;
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        $_SESSION['cart'][] = [
            'product_id' => $productId,
            'quantity' => $quantity,
            'product' => $product
        ];
    }
    
    return true;
}

// Fungsi untuk menghapus dari cart
function removeFromCart($productId) {
    if (!isset($_SESSION['cart'])) {
        return false;
    }
    
    $_SESSION['cart'] = array_filter($_SESSION['cart'], function($item) use ($productId) {
        return $item['product_id'] != $productId;
    });
    
    $_SESSION['cart'] = array_values($_SESSION['cart']);
    return true;
}

// Fungsi untuk update quantity cart
function updateCartQuantity($productId, $quantity) {
    if (!isset($_SESSION['cart'])) {
        return false;
    }
    
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['product_id'] == $productId) {
            if ($quantity <= 0) {
                removeFromCart($productId);
                return true;
            }
            $item['quantity'] = $quantity;
            return true;
        }
    }
    
    return false;
}

// Fungsi untuk menghitung total cart
function getCartTotal() {
    $cart = getCart();
    $total = 0;
    foreach ($cart as $item) {
        $total += $item['product']['price'] * $item['quantity'];
    }
    return $total;
}

// Fungsi untuk clear cart
function clearCart() {
    $_SESSION['cart'] = [];
}

// Fungsi untuk mendapatkan order by ID
function getOrderById($orderId) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT o.*, u.name as user_name, u.email as user_email 
                           FROM orders o 
                           JOIN users u ON o.user_id = u.id 
                           WHERE o.id = ?");
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Fungsi untuk mendapatkan order items
function getOrderItems($orderId) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT oi.*, p.name as product_name, p.image as product_image 
                           FROM order_items oi 
                           JOIN products p ON oi.product_id = p.id 
                           WHERE oi.order_id = ?");
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    return $items;
}

// Fungsi untuk mendapatkan payment by order ID
function getPaymentByOrderId($orderId) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM payments WHERE order_id = ? ORDER BY created_at DESC LIMIT 1");
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Fungsi untuk update payment status
function updatePaymentStatus($orderId, $status, $transactionId = null, $paymentProof = null) {
    $conn = getDBConnection();
    
    // Update payment
    $stmt = $conn->prepare("UPDATE payments SET status = ?, transaction_id = ?, payment_proof = ?, paid_at = ? WHERE order_id = ?");
    $paidAt = ($status == 'paid') ? date('Y-m-d H:i:s') : null;
    $stmt->bind_param("ssssi", $status, $transactionId, $paymentProof, $paidAt, $orderId);
    $stmt->execute();
    
    // Update order payment status
    $stmt = $conn->prepare("UPDATE orders SET payment_status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $orderId);
    $stmt->execute();
    
    return true;
}

?>
