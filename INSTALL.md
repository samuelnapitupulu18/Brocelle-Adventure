# Instalasi Database dan Admin Panel

## Langkah 1: Import Database

1. Buka phpMyAdmin di browser: `http://localhost/phpmyadmin`
2. Klik "New" untuk membuat database baru
3. Atau langsung import file `database.sql`:
   - Klik tab "Import"
   - Pilih file `php-version/database.sql`
   - Klik "Go"

## Langkah 2: Konfigurasi Database

Edit file `php-version/config/database.php` dan sesuaikan:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Sesuaikan dengan username MySQL Anda
define('DB_PASS', '');            // Sesuaikan dengan password MySQL Anda
define('DB_NAME', 'dbbrocelle');
```

## Langkah 3: Buat Folder Uploads

Buat folder untuk upload bukti pembayaran:

```
php-version/uploads/payments/
```

Pastikan folder ini bisa ditulis (chmod 777 atau set permission write di Windows).

## Langkah 4: Login Admin

Default admin credentials:
- **Email:** admin@borcelle.com
- **Password:** password

**PENTING:** Ganti password admin setelah login pertama kali!

## Langkah 5: Akses Admin Panel

```
http://localhost/Brocelle/php-version/admin/
```

## Fitur Admin Panel

### Dashboard
- Statistik pesanan, produk, users, revenue
- Recent orders

### Manajemen Produk
- Tambah produk baru
- Edit produk
- Hapus produk
- Lihat stok

### Manajemen Pesanan
- Lihat semua pesanan
- Update status pesanan
- Detail pesanan lengkap

### Manajemen Pembayaran
- Lihat semua pembayaran
- Update status pembayaran
- Verifikasi bukti pembayaran
- Lihat transaction ID

### Manajemen Users
- Lihat semua users
- Edit user
- Hapus user

## Struktur Database

- **users** - Data pengguna (user & admin)
- **categories** - Kategori produk
- **products** - Data produk
- **orders** - Data pesanan
- **order_items** - Item dalam pesanan
- **payments** - Data pembayaran

## Catatan Keamanan

1. Ganti password admin default
2. Gunakan password_hash() untuk semua password (sudah diimplementasi)
3. Validasi semua input
4. Gunakan prepared statements (sudah diimplementasi)
5. Set permission folder uploads dengan benar

