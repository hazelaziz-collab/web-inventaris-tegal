# ARTEGA — Web Inventaris Tegal

Sistem inventaris barang kantor berbasis **Laravel 10** untuk Dinas Kebudayaan dan Pendidikan Kabupaten Tegal. Setiap unit barang (PC, laptop, printer, AC, proyektor, perangkat jaringan, furnitur, dan lainnya) tercatat lengkap dengan **QR code unik** yang dapat dipindai siapa saja untuk membuka halaman data resmi barang.

Aplikasi memiliki **dua level pengguna**:

| Role | Hak Akses |
|------|-----------|
| **Administrator** | Kelola penuh: tambah/edit/hapus barang, scan QR, cetak label, master data, pengguna, riwayat, laporan & ekspor. |
| **Pengguna** | Hanya memantau: melihat dashboard, daftar barang, dan detail barang. Tidak dapat mengubah data. |

---

## Fitur Utama

### Publik (tanpa login)
- Landing page berisi statistik inventaris dan barang terbaru.
- **Halaman data barang publik** yang terbuka dari hasil scan QR (`/p/{token}`).
- Pencarian barang berdasarkan kode barang atau menempel URL hasil scan.
- Informasi publik aman: kode, kategori, lokasi, kondisi, status, dan tahun pengadaan. Harga, serial number, nama penanggung jawab, serta catatan internal transaksi disamarkan.
- **Pelaporan kerusakan publik**: siapa pun yang memindai QR dapat mengirim laporan tanpa login (dibatasi 5 laporan/menit dan dilengkapi honeypot anti-spam).

### Administrator
- Dashboard statistik: total unit, nilai aset, kondisi, status, grafik per kategori, sebaran lokasi, aktivitas terakhir, dan peringatan peminjaman terlambat.
- **CRUD Barang** lengkap dengan unggah foto, kode barang otomatis per kategori, soft delete + halaman sampah (pulihkan / hapus permanen).
- **Hapus massal** lewat tombol **Hapus Barang** di Data Barang: kotak ceklis muncul di setiap baris, bisa centang satu per satu, pilih semua di halaman, atau pilih semua sesuai filter; barang masuk sampah dan dapat dipulihkan. Halaman **Sampah** punya mode serupa untuk **Pulihkan Terpilih** dan **Hapus Permanen** massal (tanpa kolom aksi per baris).
- **Total nilai inventaris presisi**: dashboard, Data Barang, dan laporan memakai satu sumber angka (rupiah bulat) sehingga total unit dan nilai aset selalu sama dan tidak terpengaruh barang di sampah.
- **QR Code per unit**: pratinjau label, unduh SVG, cetak label tunggal, dan **cetak label massal**.
- **Scan QR via kamera** (khusus admin) + input kode manual.
- Master data: **Kategori** (dengan ikon), **Lokasi/ruangan**, dan **Supplier**.
- **Profil ARTEGA**: pengaturan akun pribadi (identitas, kepegawaian, keamanan) sekaligus tab **Manajemen Pengguna** bagi administrator.
- **Riwayat transaksi**: barang masuk, keluar, peminjaman, pengembalian, perbaikan, dan pemindahan. Status/lokasi barang ikut diperbarui, perubahan lewat form edit juga tercatat, dan riwayat bersifat *append-only*.
- **Peminjaman**: nama peminjam, jatuh tempo, penanda keterlambatan, serta validasi agar barang yang sedang dipinjam tidak dapat dipinjam ganda.
- **Impor CSV**: unggah banyak barang sekaligus dengan template resmi; kategori/lokasi/supplier baru dibuat otomatis. Harga dengan format Indonesia (`8.500.000,50`) dibaca dengan benar.
- **Stock opname**: sesi verifikasi fisik per lokasi, pemindaian QR, penandaan barang tidak ditemukan/selisih, dan penguncian hasil.
- **Laporan kerusakan**: antrean laporan dari halaman publik/pengguna beserta status tindak lanjut dan catatan admin.
- **Laporan**: filter kategori/lokasi/kondisi/status/tahun, rekap nilai aset, **ekspor CSV** yang aman dari formula injection, dan **cetak laporan resmi** dengan kolom tanda tangan.
- Keamanan: middleware role, pengecekan akun aktif di semua route `auth`, CSRF, security headers (CSP, X-Frame-Options, nosniff), pembatasan login per username + IP, password minimal 10 karakter, serta pembatasan pencarian publik (30/menit). Sesi berakhir setelah **30 menit tanpa aktivitas** dengan peringatan 5 menit sebelumnya (tombol **Tetap Masuk**), dan **logout otomatis saat browser ditutup** (`SESSION_LIFETIME=30`, `SESSION_EXPIRE_ON_CLOSE=true`). Panduan lupa password menampilkan **nama lengkap dan nomor WhatsApp administrator** yang diambil dari Profil → Identitas.

### Teknis
- Laravel 10.50, PHP 8.1+ (diuji pada PHP 8.3).
- Bootstrap 5, Bootstrap Icons, Chart.js, jQuery/Select2, `html5-qrcode`, dan font Plus Jakarta Sans **di-host sendiri** di `public/vendor` sehingga aplikasi tetap tampil normal tanpa internet.
- Tanpa build npm/Vite. Aset kustom ada di `public/css/app.css` dan `public/js/app.js`.
- `simplesoftwareio/simple-qrcode` untuk QR SVG (butuh ekstensi `gd`/`dom`).
- Catatan keamanan: `composer audit` masih melaporkan advisory pada Laravel 10.x. Perbaikannya baru tersedia di Laravel 12, jadi perlu rencana upgrade mayor tersendiri (ikuti panduan upgrade resmi dan jalankan ulang seluruh tes).
- Data contoh siap pakai (37 barang, 8 kategori, 8 lokasi, 5 supplier, 4 akun).

---

## Akun Demo

| Role | Username ARTEGA | Password |
|------|-----------------|----------|
| Administrator | `artega.admin.4821` | `admin123` |
| Pengguna | `artega.user.4822` | `user123` |
| Pengguna | `artega.sekretaris.4823` | `password123` |
| Pengguna | `artega.bendahara.4824` | `password123` |

> Login memakai **username**, bukan email. Akun demo hanya dibuat saat `APP_ENV` bukan `production`. Segera ganti password setelah dipakai di lingkungan nyata.

---

## Menjalankan Aplikasi

### Prasyarat
- PHP 8.1 – 8.3 (ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `gd`, `dom`, `fileinfo`, `zip`)
- Composer 2
- MySQL / MariaDB (proyek ini menggunakan MySQL 8 Laragon)
- Tidak perlu Node.js/npm

### Langkah cepat
```bat
cd D:\laravel10\web_inventaris_tegal
php artisan serve --host=127.0.0.1 --port=8000
```
Buka **http://localhost:8000**.

Atau klik dua kali **`start.bat`** di folder proyek (menjalankan server + membuka browser otomatis).

### Instalasi ulang dari nol
```bat
:: 1. Database (MySQL)
mysql -u root -e "CREATE DATABASE web_inventaris_tegal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

:: 2. Dependency
composer install

:: 3. Konfigurasi
copy .env.example .env
php artisan key:generate

:: 4. Tabel + data contoh (HANYA untuk database baru)
php artisan migrate:fresh --seed

:: 5. Symlink penyimpanan foto
php artisan storage:link

:: 6. Jalankan
php artisan serve
```

> Pada database yang sudah berisi data, **jangan** memakai `migrate:fresh`. Gunakan `php artisan migrate` agar data tidak terhapus.

Konfigurasi penting di `.env`:
```env
APP_NAME="ARTEGA"
APP_ENV=local          # production saat dipasang di server
APP_DEBUG=true         # false saat production
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=web_inventaris_tegal
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=public
```

> `.env.example` sengaja memakai `APP_ENV=production`, `APP_DEBUG=false`, dan `LOG_LEVEL=warning` agar aman dipasang di server. Untuk pengembangan lokal, ubah `APP_ENV=local` dan `APP_DEBUG=true`; akun demo hanya tampil di halaman login saat `APP_ENV=local`.

---

## Deploy ke Railway

Panduan lengkap variabel environment, database MySQL, dan pembuatan akun admin
produksi ada di [`docs/deploy-railway.md`](docs/deploy-railway.md).

---

## Alur QR Code

1. Admin menambahkan barang → sistem otomatis membuat **kode barang** (mis. `PC-0005`) dan **QR token** unik.
2. Buka **Data Barang → ikon QR** atau menu **Cetak Label QR** → cetak label (2 kolom per halaman A4) atau unduh SVG.
3. Tempel label pada unit barang.
4. Siapa pun dapat memindai QR dengan kamera HP → terbuka halaman `http://domain/p/{token}` berisi data resmi barang.
5. Admin juga dapat memakai menu **Scan QR** untuk memverifikasi lewat kamera laptop/HP (butuh HTTPS atau `localhost`).

> Karena halaman publik dibuka tanpa login, jangan mencantumkan informasi sensitif (harga perolehan, nomor seri lengkap, catatan internal, nama lengkap penanggung jawab) pada field yang ditampilkan publik. Sistem sudah menyembunyikan informasi tersebut.

---

## Struktur Penting

```
app/
├── Enums/                    # ItemStatus, ItemKondisi, MovementType
├── Http/Controllers/
│   ├── Admin/                # CRUD barang, kategori, lokasi, supplier, pengguna,
│   │                         # riwayat, laporan, scan QR, opname, laporan kerusakan
│   ├── AuthController.php    # login/logout manual (tanpa Breeze)
│   ├── DamageReportController.php
│   ├── DashboardController.php
│   ├── HomeController.php    # landing page + halaman publik QR
│   └── ItemController.php    # daftar & detail barang untuk pengguna
├── Http/Middleware/          # EnsureRole, Authenticate, SecurityHeaders
├── Http/Requests/            # FormRequest validasi pengguna & profil
├── Models/                   # Item, Category, Location, Supplier, ItemMovement,
│                             # User, StockOpname, DamageReport
├── Services/                 # ItemImporter, InventoryStats
└── Support/helpers.php       # rupiah(), tanggal_id(), menu_aktif(), dll.

database/
├── migrations/               # users, categories, locations, suppliers, items,
│                             # item_movements, stock_opnames, damage_reports
└── seeders/                  # data contoh lengkap

resources/views/
├── errors/                   # halaman 403, 404, 419, 429, 500, 503
├── layouts/                  # app (dashboard), auth (login), public (landing/QR)
├── admin/                    # halaman administrator
├── items/                    # halaman pengguna
├── public/                   # halaman data barang hasil scan QR
├── partials/                 # sidebar, topbar, flash message, modal
├── dashboard.blade.php
└── home.blade.php

public/css/app.css            # tema kustom (sidebar, kartu, label QR, print)
public/js/app.js              # interaksi UI, konfirmasi modal, kompres foto
public/vendor/                # Bootstrap, ikon, Chart.js, Select2, html5-qrcode, font
routes/web.php
```

---

## Pengujian

```bat
php artisan test
```

Saat ini tersedia **38 test / 245 assertion** yang mencakup:
- Halaman publik, login, dan proteksi role.
- Seluruh halaman admin (barang, QR, label, sampah, kategori, lokasi, supplier, pengguna, profil, riwayat, opname, laporan kerusakan, laporan, scan).
- CRUD barang + soft delete/restore, serta pemulihan akun yang dihapus.
- Pengguna tidak bisa mengubah data.
- Sinkronisasi status/lokasi dari transaksi, validasi peminjaman, peminjaman terlambat, dan penyamaran data publik.
- Impor CSV, stock opname, pelaporan kerusakan, scan QR, dan ekspor CSV.
- Riwayat barang, laporan kerusakan, dan hasil opname tetap utuh setelah barang dihapus permanen.

Pengujian memakai SQLite in-memory (lihat `phpunit.xml`) sehingga **tidak menghapus data MySQL** Anda.

Format kode PHP:

```bat
php vendor/bin/pint
```

---

## Tips Cetak Label

- Dari menu **Cetak Label QR**, pilih barang → tombol **Cetak Label**.
- Gunakan kertas **A4**, margin default, skala **100%**, opsi *Background graphics* aktif agar warna tercetak.
- Format label 2 kolom berukuran ±85 × 65 mm: header navy tipis, logo ARTEGA, QR besar, kode barang, dan lokasi. Ideal untuk kertas stiker A4.
- Untuk label satuan, buka detail barang → **Label QR** → **Cetak Label** / **Unduh SVG**.

---

## Troubleshooting

| Masalah | Solusi |
|---------|--------|
| `Access denied` saat membuat folder di root `D:\` | Folder proyek ini berada di `D:\laravel10\web_inventaris_tegal` (root drive butuh hak Administrator). |
| Foto tidak tampil | Jalankan `php artisan storage:link`. |
| Kamera scan tidak bisa dibuka | Akses lewat `http://localhost` atau HTTPS, dan izinkan kamera di browser. |
| Error 419 saat submit | Refresh halaman (token CSRF kedaluwarsa) lalu ulangi. |
| QR tampil sebagai teks | Pastikan ekstensi PHP `gd`/`dom` aktif dan package `simple-qrcode` terpasang. |
| Ubah data tidak tersimpan | Pastikan login sebagai **Administrator**, bukan pengguna. |
| Tampilan/CSS lama setelah pembaruan | Lakukan hard refresh browser (`Ctrl+F5`). |
| Angka dashboard tidak berubah | Cache ringkasan berumur 5 menit dan otomatis dibersihkan saat data berubah; muat ulang halaman. |

---

## Lisensi

Dibuat untuk kebutuhan internal inventaris Dinas Kebudayaan dan Pendidikan Kabupaten Tegal. Laravel berlisensi MIT.
