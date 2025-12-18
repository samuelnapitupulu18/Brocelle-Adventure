# Borcelle Adventure - Website PHP dengan Database MySQL

Website sewa peralatan outdoor menggunakan PHP murni dengan database MySQL, dilengkapi Admin Panel dan sistem pembayaran lengkap.

## Fitur Lengkap

### Frontend (User)
- ✅ Splash Screen
- ✅ Onboarding (3 halaman)
- ✅ Halaman utama dengan produk dan kategori
- ✅ Detail produk
- ✅ Shopping cart dengan session PHP
- ✅ Checkout dengan periode sewa
- ✅ Sistem pembayaran lengkap
- ✅ Upload bukti pembayaran
- ✅ Konfirmasi pesanan
- ✅ Login dan registrasi
- ✅ Halaman akun
- ✅ Syarat & ketentuan
- ✅ Responsive design
- ✅ Dark theme sesuai desain Figma

### Backend (Admin)
- ✅ Dashboard dengan statistik
- ✅ CRUD Produk (Create, Read, Update, Delete)
- ✅ Manajemen Pesanan
- ✅ Manajemen Pembayaran
- ✅ Verifikasi bukti pembayaran
- ✅ Manajemen Users
- ✅ Manajemen Kategori
- ✅ Update status pesanan & pembayaran

### Sistem Pembayaran
- ✅ Multiple payment methods
- ✅ Upload bukti pembayaran
- ✅ Transaction ID tracking
- ✅ Payment status management
- ✅ Payment history
- ✅ Invoice generation

## Instalasi

### 1. Import Database

1. Buka phpMyAdmin: `http://localhost/phpmyadmin`
2. Import file `database.sql`:
   - Klik tab "Import"
   - Pilih file `php-version/database.sql`
   - Klik "Go"

### 2. Konfigurasi Database

Edit `php-version/config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Sesuaikan
define('DB_PASS', '');            // Sesuaikan
define('DB_NAME', 'dbbrocelle');
```

### 3. Buat Folder Uploads

Buat folder untuk upload bukti pembayaran:

```
php-version/uploads/payments/
```

Set permission write untuk folder ini.

### 4. Akses Website

- **User:** `http://localhost/Brocelle/php-version/`
- **Admin:** `http://localhost/Brocelle/php-version/admin/`

### 5. Login Admin

Default credentials:
- **Email:** admin@borcelle.com
- **Password:** password

**PENTING:** Ganti password setelah login pertama!

## Struktur Database

- **users** - Data pengguna (user & admin)
- **categories** - Kategori produk
- **products** - Data produk dengan stok
- **orders** - Data pesanan
- **order_items** - Item dalam pesanan
- **payments** - Data pembayaran dengan bukti

## Fitur Admin Panel

### Dashboard
- Total pesanan, produk, users, revenue
- Recent orders
- Statistics cards

### Manajemen Produk
- Tambah/Edit/Hapus produk
- Upload gambar
- Kelola stok
- Set status aktif/nonaktif

### Manajemen Pesanan
- Lihat semua pesanan
- Filter by status
- Update status pesanan
- Detail pesanan lengkap

### Manajemen Pembayaran
- Lihat semua pembayaran
- Verifikasi bukti pembayaran
- Update status pembayaran
- Lihat transaction ID

### Manajemen Users
- Lihat semua users
- Hapus user
- Lihat role (user/admin)

### Manajemen Kategori
- Tambah kategori
- Hapus kategori
- Lihat semua kategori

## Flow Pembayaran

1. User checkout → Order dibuat dengan status "pending"
2. User diarahkan ke halaman payment
3. User upload bukti pembayaran + transaction ID
4. Admin verifikasi di admin panel
5. Admin update status menjadi "paid"
6. Order status otomatis terupdate

## Keamanan

- ✅ Password hashing dengan `password_hash()`
- ✅ Prepared statements untuk SQL
- ✅ Input validation
- ✅ Output sanitization dengan `htmlspecialchars()`
- ✅ Session-based authentication
- ✅ Role-based access control (admin/user)

## Catatan

- Pastikan PHP session enabled
- Folder `uploads/payments/` harus writable
- Database harus diimport terlebih dahulu
- Ganti password admin default
- Untuk production, gunakan HTTPS

## Troubleshooting

### Database connection error
- Cek konfigurasi di `config/database.php`
- Pastikan MySQL running
- Pastikan database sudah dibuat

### Upload error
- Cek permission folder `uploads/payments/`
- Pastikan folder ada dan writable

### Admin tidak bisa login
- Pastikan database sudah diimport
- Cek email/password di database
- Default: admin@borcelle.com / password

## Support

Lihat file `INSTALL.md` untuk panduan instalasi lebih detail.
