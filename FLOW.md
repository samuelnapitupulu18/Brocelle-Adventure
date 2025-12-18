# Flow E-Commerce Borcelle Adventure

## Flow Lengkap User dari Awal hingga Pemesanan

### 1. Splash Screen
- **File:** `splash.php`
- **Durasi:** 2 detik
- **Aksi:** Auto redirect ke onboarding
- **URL:** `http://localhost/Brocelle/php-version/splash.php`

### 2. Onboarding (3 Halaman)
- **File:** `onboarding.php?step=1`, `?step=2`, `?step=3`
- **Fitur:**
  - Halaman 1: Selamat Datang
  - Halaman 2: Peralatan Berkualitas
  - Halaman 3: Siap untuk petualangan
- **Navigasi:** Skip button atau Next button
- **Akhir:** Redirect ke login

### 3. Login / Registrasi
- **File:** `login.php` (default) atau `login.php?register`
- **Fitur:**
  - Login dengan email & password
  - Registrasi user baru
  - Validasi form
  - Redirect setelah login:
    - Admin → `/admin/index.php`
    - User → Home atau halaman yang diminta sebelumnya
- **URL:** `http://localhost/Brocelle/php-version/login.php`

### 4. Home / Beranda
- **File:** `index.php`
- **Fitur:**
  - Category tabs (horizontal scroll)
  - Product grid
  - Search bar
  - Cart icon dengan badge
  - User icon
- **Aksi:**
  - Klik kategori → Filter produk
  - Klik produk → Detail produk
  - Klik "Beli Langsung" → Checkout (harus login)
  - Klik "+ Keranjang" → Add to cart
- **URL:** `http://localhost/Brocelle/php-version/index.php`

### 5. Detail Produk
- **File:** `produk.php?id=1`
- **Fitur:**
  - Gambar produk besar
  - Nama, harga, deskripsi
  - Detail produk (list)
  - Tombol "Beli Langsung" dan "+ Keranjang"
- **Aksi:**
  - Jika belum login → Redirect ke login
  - Jika sudah login → Add to cart atau langsung checkout
- **URL:** `http://localhost/Brocelle/php-version/produk.php?id=1`

### 6. Shopping Cart
- **File:** `keranjang.php`
- **Fitur:**
  - List produk di cart (grouped by category)
  - Quantity controls (+/-)
  - Remove item
  - Total harga
  - Bottom bar dengan total & checkout button
- **Aksi:**
  - Update quantity
  - Remove item
  - Checkout (harus login)
  - Jika belum login → Warning untuk login
- **URL:** `http://localhost/Brocelle/php-version/keranjang.php`

### 7. Checkout
- **File:** `checkout.php`
- **Fitur:**
  - Alamat pengiriman (bisa diubah)
  - List item pesanan
  - Pilih metode pembayaran (Transfer bank, E-Wallet, Cash)
  - Input tanggal ambil & kembali
  - Rincian pembayaran
  - Link ke syarat & ketentuan
- **Validasi:**
  - Tanggal kembali harus setelah tanggal ambil
  - Semua field wajib diisi
- **Aksi:** Submit → Create order → Redirect ke payment
- **URL:** `http://localhost/Brocelle/php-version/checkout.php`

### 8. Payment / Pembayaran
- **File:** `payment.php?order_id=123`
- **Fitur:**
  - Ringkasan pesanan
  - Instruksi pembayaran (nomor rekening)
  - Upload bukti pembayaran (gambar)
  - Input transaction ID
  - Status pembayaran
- **Aksi:**
  - Upload bukti → Menunggu verifikasi admin
  - Admin verifikasi → Status menjadi "paid"
- **URL:** `http://localhost/Brocelle/php-version/payment.php?order_id=123`

### 9. Konfirmasi Pesanan
- **File:** `pesanan.php?id=123`
- **Fitur:**
  - Order number
  - Detail pesanan lengkap
  - Item pesanan
  - Alamat pengiriman
  - Periode sewa
  - Status pembayaran
  - Link ke payment jika pending
- **Aksi:**
  - Lihat detail
  - Bayar (jika pending)
  - Lihat semua pesanan
- **URL:** `http://localhost/Brocelle/php-version/pesanan.php?id=123`

### 10. My Orders / Pesanan Saya
- **File:** `my-orders.php`
- **Fitur:**
  - List semua pesanan user
  - Status setiap pesanan
  - Total harga
  - Quick actions (Detail, Bayar, Rating)
- **URL:** `http://localhost/Brocelle/php-version/my-orders.php`

### 11. Akun / Profile
- **File:** `akun.php`
- **Fitur:**
  - Edit profil (nama, phone, alamat)
  - Lihat email (read-only)
  - Link ke pesanan saya
  - Logout
- **URL:** `http://localhost/Brocelle/php-version/akun.php`

## Flow Admin

### 1. Admin Login
- Login dengan email: `admin@borcelle.com` / password: `password`
- Auto redirect ke admin panel

### 2. Admin Dashboard
- Statistik: Total orders, pending, products, users, revenue
- Recent orders

### 3. Manajemen Produk
- CRUD produk
- Upload gambar
- Kelola stok

### 4. Manajemen Pesanan
- Lihat semua pesanan
- Update status pesanan
- Detail pesanan

### 5. Manajemen Pembayaran
- Verifikasi bukti pembayaran
- Update status pembayaran
- Lihat transaction ID

## Validasi & Error Handling

- ✅ Login required untuk checkout & payment
- ✅ Cart validation
- ✅ Date validation (return > pickup)
- ✅ Form validation
- ✅ Error messages
- ✅ Success notifications
- ✅ Redirect after login

## Database Flow

1. User register → Insert ke `users`
2. Add to cart → Store di `$_SESSION['cart']`
3. Checkout → Insert ke `orders` & `order_items` & `payments`
4. Upload payment → Update `payments` dengan bukti
5. Admin verify → Update `payments.status` & `orders.payment_status`

## Tips Testing

1. **Test sebagai Guest:**
   - Browse produk
   - Add to cart
   - Coba checkout → Harus login

2. **Test sebagai User:**
   - Register/Login
   - Browse & add to cart
   - Checkout
   - Upload payment proof
   - Lihat pesanan

3. **Test sebagai Admin:**
   - Login admin
   - Verifikasi pembayaran
   - Update status pesanan
   - CRUD produk

