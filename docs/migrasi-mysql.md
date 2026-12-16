# Uji Migrasi di MySQL (sebelum menyentuh database asli)

Migrasi `2026_12_10_000000_preserve_item_history_and_soft_delete_users.php`
dan `2026_12_10_000001_preserve_report_and_opname_history.php` memakai
perintah khusus MySQL (`ALTER TABLE ... DROP FOREIGN KEY`, `MODIFY`,
`ON DELETE SET NULL`). Test SQLite tidak menjalankan perintah tersebut, jadi
keduanya harus diuji pada salinan database.

## 1. Cadangkan database asli

```powershell
# Ganti root dengan user MySQL Anda bila berbeda.
mysqldump -u root -p web_inventaris_tegal > backup-2026-12-11.sql
```

## 2. Buat database uji dari cadangan

```powershell
mysql -u root -p -e "DROP DATABASE IF EXISTS inventaris_uji; CREATE DATABASE inventaris_uji CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
mysql -u root -p inventaris_uji < backup-2026-12-11.sql
```

## 3. Arahkan aplikasi ke database uji

Ubah sementara `.env`:

```dotenv
DB_DATABASE=inventaris_uji
```

Lalu lihat SQL yang akan dijalankan, migrasikan, uji jalur mundur, dan
migrasikan lagi:

```powershell
php artisan config:clear
php artisan migrate --pretend
php artisan migrate
php artisan migrate:rollback --step=2
php artisan migrate
```

## 4. Periksa skema hasil migrasi

```sql
USE inventaris_uji;

SHOW CREATE TABLE item_movements;
SHOW CREATE TABLE damage_reports;
SHOW CREATE TABLE stock_opname_items;
```

Yang harus terlihat:

- `item_id` bertipe `bigint unsigned NULL`;
- foreign key `item_id` memakai `ON DELETE SET NULL`;
- kolom `item_nama` dan `item_kode` ada pada ketiga tabel.

## 5. Uji perilaku aplikasi di database uji

1. Buka aplikasi, hapus satu barang (masuk sampah), lalu hapus permanen dari
   menu Sampah.
2. Buka menu Riwayat: baris riwayat barang tersebut harus tetap ada dengan
   nama dan kode barang terisi, meskipun `item_id` sudah `NULL`.
3. Buka laporan kerusakan dan hasil opname yang terkait: keduanya harus tetap
   menampilkan nama barang.

## 6. Setelah semua lolos

Kembalikan `.env` ke database asli, lalu:

```powershell
php artisan config:clear
php artisan migrate
```

## Menjalankan seluruh test terhadap MySQL

Test memakai `RefreshDatabase`, yang menjalankan `migrate:fresh`. **Jangan
pernah** mengarahkan `phpunit.mysql.xml` ke database asli.

```powershell
mysql -u root -p -e "DROP DATABASE IF EXISTS web_inventaris_tegal_test; CREATE DATABASE web_inventaris_tegal_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
php artisan test --configuration=phpunit.mysql.xml
```

`phpunit.mysql.xml` sudah menetapkan `DB_CONNECTION=mysql` dan
`DB_DATABASE=web_inventaris_tegal_test`. Kredensial (`DB_USERNAME`,
`DB_PASSWORD`, `DB_HOST`, `DB_PORT`) mengikuti `.env`.
