# Web Inventaris Tegal

Sistem inventaris barang kantor berbasis **Laravel 10** untuk Pemerintah Kota Tegal. Setiap unit barang (PC, laptop, printer, AC, proyektor, perangkat jaringan, furnitur, dan lainnya) tercatat lengkap dengan **QR code unik** yang dapat dipindai siapa saja untuk membuka halaman data resmi barang.

Aplikasi memiliki **dua level pengguna**:

| Role | Hak Akses |
|------|-----------|
| **Administrator** | Kelola penuh: tambah/edit/hapus barang, scan QR, cetak label, master data, pengguna, riwayat, laporan & ekspor. |
| **Pengguna** | Hanya memantau: melihat dashboard, daftar barang, dan detail barang. Tidak dapat mengubah data. |

---

## ✨ Fitur Utama

### Publik (tanpa login)
- Landing page modern berisi statistik inventaris dan barang terbaru.
- **Halaman data barang publik** yang terbuka dari hasil scan QR (`/p/{token}`).
- Pencarian barang berdasarkan kode atau menempel URL hasil scan.
- Informasi publik aman: kode, kategori, lokasi, kondisi, status, tahun pengadaan, penanggung jawab (harga & serial disamarkan).

### Administrator
- Dashboard statistik: total unit, nilai aset, kondisi, status, grafik per kategori, sebaran lokasi, aktivitas terakhir.
- **CRUD Barang** lengkap dengan unggah foto, kode barang otomatis per kategori, soft delete + halaman sampah (pulihkan / hapus permanen).
- **QR Code per unit**: pratinjau label, unduh SVG, cetak label tunggal, dan **cetak label massal** (pilih banyak barang sekaligus).
- **Scan QR via kamera** (khusus admin) + input kode manual.
- Master data: **Kategori** (dengan ikon), **Lokasi/ruangan**, **Supplier**.
- **Manajemen pengguna**: buat akun admin/pengguna, atur status aktif, reset password.
- **Riwayat transaksi**: barang masuk, keluar, peminjaman, pengembalian, perbaikan, pemindahan.
- **Laporan**: filter kategori/lokasi/kondisi/status/tahun, rekap nilai aset, **ekspor CSV** (siap Excel), dan **cetak laporan resmi** lengkap dengan kolom tanda tangan.
- Keamanan: middleware role, proteksi akun aktif, CSRF, validasi input, dan pembatasan akses.

### Teknis
- Laravel 10.50, PHP 8.1+ (diuji pada PHP 8.3).
- Bootstrap 5 + Bootstrap Icons via CDN (tanpa build npm).
- Chart.js untuk grafik dashboard.
- `simplesoftwareio/simple-qrcode` untuk QR SVG (tanpa butuh Imagick).
- `html5-qrcode` untuk pemindai kamera.
- Data contoh siap pakai (37 barang, 8 kategori, 8 lokasi, 5 supplier, 4 akun).

---

## 🔑 Akun Demo

| Role | Email | Password |
|------|-------|----------|
| Administrator | `admin@inventaris.test` | `admin123` |
| Pengguna | `user@inventaris.test` | `user123` |
| Pengguna | `sekretaris@inventaris.test` | `password123` |
| Pengguna | `bendahara@inventaris.test` | `password123` |

> Segera ganti password akun demo setelah dipakai di lingkungan nyata.

---

## 🚀 Menjalankan Aplikasi

### Prasyarat
- PHP 8.1 – 8.3 (ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `gd`, `fileinfo`, `zip`)
- Composer 2
- MySQL / MariaDB (proyek ini menggunakan MySQL 8 Laragon)
- Tidak perlu Node.js/npm (UI memakai CDN)

### Langkah cepat
```bash
cd D:\laravel10\web_inventaris_tegal
php artisan serve --host=127.0.0.1 --port=8000
```
Buka **http://localhost:8000**.

Atau klik dua kali file **`start.bat`** di folder proyek (menjalankan server + membuka browser otomatis).

### Instalasi ulang dari nol
```bash
# 1. Database (MySQL)
mysql -u root -e "CREATE DATABASE web_inventaris_tegal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 2. Dependency
composer install

# 3. Konfigurasi
copy .env.example .env      # Windows
php artisan key:generate

# 4. Tabel + data contoh
php artisan migrate:fresh --seed

# 5. Symlink penyimpanan foto
php artisan storage:link

# 6. Jalankan
php artisan serve
```

Konfigurasi penting di `.env`:
```env
APP_NAME="Web Inventaris Tegal"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=web_inventaris_tegal
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=public
```

---

## 📱 Alur QR Code

1. Admin menambahkan barang → sistem otomatis membuat **kode barang** (mis. `PC-0005`) dan **QR token** unik.
2. Buka **Data Barang → ikon QR** atau menu **Cetak Label QR** → cetak label (3 kolom per halaman A4) atau unduh SVG.
3. Tempel label pada unit barang.
4. Siapa pun dapat memindai QR dengan kamera HP → terbuka halaman `http://domain/p/{token}` berisi data resmi barang.
5. Admin juga dapat memakai menu **Scan QR** untuk memverifikasi lewat kamera laptop/HP (butuh HTTPS atau `localhost`).

> Karena halaman publik dibuka tanpa login, jangan mencantumkan informasi sensitif (harga perolehan, nomor seri lengkap, catatan internal) pada field yang ditampilkan publik. Sistem sudah menyembunyikan harga dan menyamarkan nomor seri.

---

## 🗂️ Struktur Penting

```
app/
├─ Http/Controllers/
│  ├─ Admin/                # CRUD barang, kategori, lokasi, supplier, pengguna,
│  │                        # riwayat, laporan, scan QR
│  ├─ AuthController.php    # login/logout manual (tanpa Breeze)
│  ├─ DashboardController.php
│  ├─ HomeController.php    # landing page + halaman publik QR
│  └─ ItemController.php    # daftar & detail barang untuk pengguna
├─ Http/Middleware/EnsureRole.php
├─ Models/                  # Item, Category, Location, Supplier, ItemMovement, User
└─ Support/helpers.php      # rupiah(), tanggal_id(), menu_aktif(), dll.

database/
├─ migrations/              # users, categories, locations, suppliers, items, item_movements
└─ seeders/                 # data contoh lengkap

resources/views/
├─ layouts/                 # app (dashboard), auth (login), public (landing/QR)
├─ admin/                   # halaman administrator
├─ items/                   # halaman pengguna
├─ public/                  # halaman data barang hasil scan QR
├─ partials/                # sidebar, topbar, flash message
├─ dashboard.blade.php
└─ home.blade.php

public/css/app.css          # tema kustom (sidebar, kartu, label QR, print)
public/js/app.js            # interaksi UI
routes/web.php
```

---

## 🧪 Pengujian

```bash
php artisan test
```

Tersedia **11 test / 74 assertion** yang mencakup:
- Halaman publik, login, dan proteksi role.
- Seluruh halaman admin (barang, QR, label, sampah, kategori, lokasi, supplier, pengguna, riwayat, laporan, scan).
- CRUD barang + soft delete/restore.
- Pengguna tidak bisa mengubah data.
- Scan QR dan ekspor CSV.

Pengujian memakai SQLite in-memory (lihat `phpunit.xml`) sehingga **tidak menghapus data MySQL** Anda.

---

## 🖨️ Tips Cetak Label

- Dari menu **Cetak Label QR**, pilih barang → tombol **Cetak Label**.
- Gunakan kertas **A4**, margin default, skala **100%**, opsi *Background graphics* aktif agar warna tercetak.
- Format label 3 kolom, ideal untuk kertas stiker A4.
- Untuk label satuan, buka detail barang → **Label QR** → **Cetak Label** / **Unduh SVG**.

---

## 🛠️ Troubleshooting

| Masalah | Solusi |
|---------|--------|
| `Access denied` saat membuat folder di root `D:\` | Folder proyek ini berada di `D:\laravel10\web_inventaris_tegal` (root drive butuh hak Administrator). |
| Foto tidak tampil | Jalankan `php artisan storage:link`. |
| Kamera scan tidak bisa dibuka | Akses lewat `http://localhost` atau HTTPS, dan izinkan kamera di browser. |
| Error 419 saat submit | Refresh halaman (token CSRF kedaluwarsa) lalu ulangi. |
| QR tampil sebagai teks | Pastikan ekstensi PHP `gd`/`dom` aktif dan package `simple-qrcode` terpasang. |
| Ubah data tidak tersimpan | Pastikan login sebagai **Administrator**, bukan pengguna. |

---

## 📄 Lisensi

Dibuat untuk kebutuhan internal inventaris kantor Kota Tegal. Laravel berlisensi MIT.
