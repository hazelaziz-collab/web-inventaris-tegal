# Deploy ke Railway

Railway otomatis mendeteksi proyek ini sebagai aplikasi Laravel (Railpack).
Versi PHP dikunci ke **8.3** lewat `composer.json` (`"php": "^8.3"`) agar
Railpack memakai image FrankenPHP PHP 8.3 dan tidak memilih PHP 8.6 yang belum
didukung Laravel 10. Saat container start, Railpack menjalankan
`php artisan migrate --force`, `php artisan storage:link`, dan
`php artisan optimize`.

## 1. Siapkan layanan

1. Buat project di Railway lalu **Deploy from GitHub repo** → pilih
   `hazelaziz-collab/web-inventaris-tegal`.
2. Tambahkan database **MySQL** ke project (`+ New` → Database → MySQL).
3. Di service aplikasi, buka tab **Variables**. Hubungkan database memakai
   referensi variabel Railway (sesuaikan `MySQL` dengan nama service database
   Anda):

   ```env
   APP_NAME=ARTEGA
   APP_ENV=production
   APP_DEBUG=false
   APP_KEY=base64:...          # hasil `php artisan key:generate --show`
   APP_URL=https://domain-railway-anda

   LOG_CHANNEL=stderr
   LOG_LEVEL=warning

   DB_CONNECTION=mysql
   DB_URL=${{MySQL.MYSQL_URL}}
   # Alternatif jika tidak memakai DB_URL:
   # DB_HOST=${{MySQL.MYSQLHOST}}
   # DB_PORT=${{MySQL.MYSQLPORT}}
   # DB_DATABASE=${{MySQL.MYSQLDATABASE}}
   # DB_USERNAME=${{MySQL.MYSQLUSER}}
   # DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}

   FILESYSTEM_DISK=public
   SESSION_DRIVER=file
   CACHE_DRIVER=file
   QUEUE_CONNECTION=sync
   ```

   `config/database.php` juga sudah membaca variabel bawaan Railway
   (`MYSQL_URL`, `MYSQL_PUBLIC_URL`, `MYSQLHOST`, `MYSQLPORT`,
   `MYSQLDATABASE`, `MYSQLUSER`, `MYSQLPASSWORD`, `DB_URL`, `DATABASE_URL`)
   bila `DB_*` tidak diisi.

   **Jika muncul `SQLSTATE[HY000] [2002] Connection refused` padahal database
   `railway` sudah terbaca:** jaringan internal `*.railway.internal` kadang
   bermasalah untuk PDO MySQL (IPv6). Aktifkan **Public Networking / TCP Proxy**
   di service MySQL (Settings → Networking), lalu gunakan URL publik:
   ```env
   DB_URL=${{MySQL.MYSQL_PUBLIC_URL}}
   ```
   (sesuaikan `MySQL` dengan nama service database).

4. Buka **Settings → Networking → Generate Domain**, lalu isi `APP_URL` dengan
   domain HTTPS tersebut dan redeploy.
5. Health check dapat diarahkan ke path `/up`.

## 2. Buat akun administrator

Seeder demo sengaja tidak berjalan di `APP_ENV=production`, jadi tidak ada akun
bawaan. Buat admin pertama lewat Railway CLI atau Railway Shell:

```bash
railway run php artisan inventaris:buat-admin
```

atau tanpa interaktif:

```bash
railway run php artisan inventaris:buat-admin \
  --username=artega.admin \
  --name="Administrator Inventaris" \
  --email=admin@example.com \
  --password="password-panjang-anda"
```

Password minimal 10 karakter. Setelah itu login di `/login` memakai username
tersebut.

## 3. Penyimpanan foto

Filesystem Railway bersifat sementara (hilang saat redeploy). Agar foto barang
dan avatar tidak hilang:

- Tambahkan **Volume** di service aplikasi dengan mount path
  `/app/storage/app/public`, **atau**
- Gunakan disk S3 (`FILESYSTEM_DISK=s3` beserta variabel `AWS_*`).

## 4. Catatan

- Jangan menaruh `APP_KEY` atau password database di repository.
- `LOG_CHANNEL=stderr` membuat error Laravel terlihat di tab **Deploy Logs**
  Railway.
- Jika build/deploy masih gagal, periksa log build (tahap Composer/Railpack)
  dan log runtime (tahap start container) di dashboard Railway.
