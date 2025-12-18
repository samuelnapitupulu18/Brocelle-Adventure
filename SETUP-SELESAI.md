# Setup Final - Brocelle ✅

## Perubahan Terakhir

### ✅ Database Name Updated
- **Dari**: `borcelle_adventure`
- **Ke**: `dbbrocelle`
- **File yang diupdate**: Semua file SQL dan PHP

### ✅ Product Images Updated
Mengganti 4 gambar produk dengan gambar yang lebih sesuai:

| Produk | Status | Sumber |
|--------|--------|--------|
| **Cooking Set** | ✅ Diganti | Pexels - Camping cookware set |
| **Gas** | ✅ Diganti | Pexels - Gas canister |
| **Tracking Pole** | ✅ Diganti | Pexels - Hiking poles |
| **Matras** | ✅ Diganti | Pexels - Camping mat |

## Langkah Setup Database

### 1. Buat Database Baru
```sql
CREATE DATABASE IF NOT EXISTS dbbrocelle CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Import Database
**Via phpMyAdmin:**
1. Buka `http://localhost/phpmyadmin`
2. Klik database `dbbrocelle` (atau buat dulu jika belum ada)
3. Klik tab **Import**
4. Pilih file `database.sql`
5. Klik **Go**

**Via Command Line:**
```bash
cd C:\xampp\htdocs\Brocelle
mysql -u root -p dbbrocelle < database.sql
```

### 3. Verifikasi
```sql
USE dbbrocelle;
SELECT id, name, image FROM products ORDER BY id;
```

Pastikan semua 14 produk ada dan path gambar benar.

## Struktur Project Final

```
C:\xampp\htdocs\Brocelle\
├── admin\
├── assets\
│   └── images\
│       └── products\
│           ├── tenda_nsm_expedition_6.png (AI Generated)
│           ├── tenda_borneo_expedition_4.png (AI Generated)
│           ├── tenda_gopro_expedition_4.png (AI Generated)
│           ├── sleeping_bag_mummy.png (AI Generated)
│           ├── carrier_45l.png (AI Generated)
│           ├── carrier_60l.png (AI Generated)
│           ├── headlamp.png (AI Generated)
│           ├── sepatu_tracking.jpg (Unsplash)
│           ├── tracking_pole.jpg (Pexels) ✨ NEW
│           ├── kursi_portable.jpg (Unsplash)
│           ├── cooking_set.jpg (Pexels) ✨ NEW
│           ├── kompor.jpg (Unsplash)
│           ├── gas.jpg (Pexels) ✨ NEW
│           └── matras.jpg (Pexels) ✨ NEW
├── config\
├── includes\
├── index.php
├── login.php
├── database.sql (✅ Database: dbbrocelle)
└── ... (file lainnya)
```

## URL Aplikasi

| Halaman | URL |
|---------|-----|
| **Homepage** | `http://localhost/Brocelle/` |
| **Login** | `http://localhost/Brocelle/login.php` |
| **Admin** | `http://localhost/Brocelle/admin/` |
| **Setup Wizard** | `http://localhost/Brocelle/setup.php` |

## Login Default

**Admin:**
- Email: `admin@borcelle.com`
- Password: `password`

## Checklist Verifikasi

- [ ] Database `dbbrocelle` sudah dibuat
- [ ] File `database.sql` sudah diimport
- [ ] Homepage `http://localhost/Brocelle/` bisa diakses
- [ ] Semua 14 gambar produk muncul dengan benar
- [ ] Login berfungsi dengan kredensial admin
- [ ] Keranjang dan checkout berfungsi
- [ ] Admin panel bisa diakses

## Troubleshooting

### Database connection error
**Error**: `Unknown database 'dbbrocelle'`
**Solusi**: Buat database dulu di phpMyAdmin atau jalankan:
```sql
CREATE DATABASE dbbrocelle;
```

### Gambar tidak muncul
**Solusi**:
1. Cek folder `assets/images/products/` ada 14 file
2. Clear browser cache (Ctrl+F5)
3. Cek permission folder

### Login gagal
**Solusi**:
1. Pastikan database sudah diimport
2. Cek tabel `users` ada data admin
3. Password default: `password` (tanpa hash)

## Summary

✅ **Database**: `dbbrocelle`
✅ **Total Products**: 14 produk
✅ **Product Images**: 14 gambar (7 AI-generated + 7 stock photos)
✅ **Project Structure**: Bersih, tanpa folder `php-version`
✅ **Ready to Use**: Siap digunakan!

---
**Selamat! Aplikasi Brocelle siap digunakan.** 🎉

Untuk memulai, jalankan setup wizard di:
`http://localhost/Brocelle/setup.php`
