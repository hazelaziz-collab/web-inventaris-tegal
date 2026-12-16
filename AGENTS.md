# AGENTS.md

Laravel 10 inventory app (PHP 8.1+) branded **ARTEGA** for Dinas Kebudayaan dan Pendidikan Kabupaten Tegal. UI, routes, validation messages, and domain terms are Indonesian. Two roles: `admin` (full CRUD) and `user` (read-only); public QR pages need no login. Global UI assets are `public/css/app.css`, `public/js/app.js`, and `public/images/logo-artega.png`.

## Commands

- Serve: `php artisan serve --host=127.0.0.1 --port=8000` (or `start.bat`, which also opens the browser).
- All tests: `php artisan test` (in-memory SQLite, fast).
- One test: `php artisan test --filter=test_nama_test` or `php artisan test tests/Feature/InventoryTest.php`.
- Format: `php vendor/bin/pint`. No PHPStan/Psalm or JS linter is configured.
- Fresh install: `composer install`, copy `.env.example` to `.env`, `php artisan key:generate`, `php artisan migrate:fresh --seed`, `php artisan storage:link`.
- `migrate:fresh` destroys the MySQL database. Do not run it on an existing DB unless the user explicitly asks; use tests for verification.

## Architecture

- Not the stock Laravel 10 skeleton: `app/Http/Kernel.php`, `app/Console/Kernel.php`, and `app/Exceptions/Handler.php` exist and are bound manually in `bootstrap/app.php`. Register middleware/aliases in `app/Http/Kernel.php` (`role` => `EnsureRole`); there is no `bootstrap/app.php` middleware config.
- Admin controllers live in `app/Http/Controllers/Admin`; read-only user controllers in `app/Http/Controllers`. `ItemController` exists in both namespaces and is aliased in routes — check the namespace before editing.
- Routes are in `routes/web.php`. URL segments, route names, and route parameter names are Indonesian. Resource params are remapped (`barang`→`item`, `kategori`→`category`, `lokasi`→`location`, `pengguna`→`user`, `riwayat`→`movement`); follow that pattern.
- Custom `/admin/barang/*` routes must stay above `Route::resource('barang', ...)` or they are swallowed by `{item}`.
- Auth is hand-written (`AuthController` + `resources/views/auth/login.blade.php`), not Breeze/Jetstream. Login uses the `username` column (e.g. `artega.admin.4821`), not email; `email` is kept only as a legacy/unique column. Admin routes use `auth` + `role:admin`. Users manage their own profile and avatar at `/pengaturan-akun` (`ProfileController`).
- Sessions use `SESSION_LIFETIME=30` and `SESSION_EXPIRE_ON_CLOSE=true` (idle timeout + logout when the browser closes). The app layout exposes `session-lifetime`, `session-warning`, `session-refresh-url`, and `session-login-url` metas; `public/js/app.js` shows `partials/session-timeout-modal` five minutes before expiry and POSTs `sesi.refresh` (`SessionController@refresh`) for "Tetap Masuk". Ignoring it redirects to `/login?timeout=1`, which renders the expiry notice. "Ingat saya di perangkat ini" still re-authenticates via the remember cookie, so keep the label explicit.
- The forgot-password modal on the public login page shows the first active admin's profile data (`name` + `telepon`) as a WhatsApp link via `User::whatsappUrl()` with a prefilled reset-password message; it prefers an admin who has filled `telepon`. Keep those fields updated in Profil → Identitas.
- Views: `layouts/{app,auth,public}.blade.php`; admin pages under `resources/views/admin`; user pages under `resources/views/items`. `items.show` is shared by admin and user via `isAdminView`.

## Frontend / assets

- No Vite/npm. Bootstrap, Bootstrap Icons, Chart.js, jQuery/Select2, html5-qrcode, and fonts are self-hosted under `public/vendor`; app styles/scripts are `public/css/app.css` and `public/js/app.js`, loaded with `asset()`.
- The Vite scaffolding (`package.json`, `vite.config.js`, `resources/css`, `resources/js`) has been removed — edit `public/` assets directly.

## Domain rules

- `Item::booted()` generates `kode_barang` (category prefix + 4-digit sequence, includes trashed rows) and `qr_token` (UUID). Never require or overwrite these in forms; the public QR URL is `/p/{qr_token}`.
- `kode_barang` format is `strtoupper(category.kode) . '-' . '0001'`, e.g. `PC-0005`. `Item::generateKode()` is also used by the AJAX endpoint `admin.barang.kode`.
- `Item` uses SoftDeletes. `destroy` moves to trash; restore/force-delete live under `/admin/barang/sampah` with dedicated routes. The Data Barang page hides its checkboxes until the user opens `?mode=hapus` (button "Hapus Barang"); bulk delete (`DELETE /admin/barang/hapus-terpilih`, `barang.bulk-destroy`) soft-deletes the checked rows or every row matching the current filters (`semua=1`) and writes one `keluar` movement per item in a transaction. The trash page has the same mode for bulk permanent delete (`DELETE /admin/barang/hapus-permanen-terpilih`, `barang.bulk-force-delete`) and bulk restore (`POST /admin/barang/pulihkan-terpilih`, `barang.bulk-restore`); the trash table has no per-row action column, so restore/delete go through those modes. Both pages use the shared `initBulkSelection()` helper in `public/js/app.js`. Totals (`InventoryStats`) store `value` as an integer rupiah sum and are the single source for the dashboard, Data Barang tiles, and report summaries — keep them in sync instead of summing again in views. `ItemMovement` audit rows are written on create, delete, restore, location change, and status/kondisi edits via the item form — preserve them when changing those flows. Items older than `Item::TRASH_RETENTION_DAYS` (7) in the trash are purged automatically by the scheduled `inventaris:purge-trash` command and opportunistically when the trash page is opened.
- Supplier (`App\Models\Supplier`, `/admin/supplier`) menyimpan penyedia barang (nama, kontak, telepon, email, alamat) dan tetap ada di sidebar. Halaman index menampilkan pencarian (nama/kontak/telepon/email/alamat), filter status pemakaian, jumlah unit, dan total nilai aset; halaman detail `admin.supplier.show` menampilkan kontak cepat (tautan `Supplier::whatsappUrl()`/email), ringkasan pengadaan, dan daftar barang supplier tersebut. `items.supplier_id` nullable, dan filter `supplier_id` dipakai di Data Barang, daftar barang pengguna, serta laporan (`admin.laporan.index` + rekap per supplier + kolom ekspor CSV). Impor CSV tetap mencocokkan kolom `supplier` berdasarkan nama.
- Enum values and labels live in `App\Enums\ItemStatus`, `App\Enums\ItemKondisi`, and `App\Enums\MovementType`; use `Item::statusEnum()`, `Item::kondisiEnum()`, and `ItemMovement::tipeEnum()` plus `User::ROLE_ADMIN` / `ROLE_USER` instead of duplicating strings.
- `Admin\MovementController@store` records the movement and syncs the item inside one DB transaction: `masuk`/`kembali`→`aktif`, `keluar`→`tidak_aktif`, `pinjam`→`dipinjam`, `perbaikan`→`maintenance`, `pindah`→new `location_id`. Loans carry `peminjam` and `jatuh_tempo`; overdue = `dipinjam` with `jatuh_tempo < today` (`ItemMovement::isOverdue()`). Movement history is append-only: `admin.riwayat.destroy` was removed, so do not re-add a delete action.
- Stock opname (`StockOpname`/`StockOpnameItem`, `/admin/opname`) verifies items per location by QR scan or manual marking; finalizing marks unchecked rows `tidak_ditemukan` and locks the session. Rows keep `item_nama`/`item_kode` snapshots and `item_id` is `nullOnDelete`, so results survive permanent item deletion; use `namaBarang()`/`kodeBarang()` in views.
- Public damage reports (`DamageReport`, `POST /p/{token}/lapor`, throttled) feed the admin queue at `/admin/laporan-kerusakan`. Reports also keep `item_nama`/`item_kode` snapshots and `item_id` is `nullOnDelete`; only link to the item page when `$report->item` still exists.
- CSV import lives in `App\Services\ItemImporter` (called by `Admin\ItemController@import`) and resolves or creates category/location/supplier by name; it writes a `masuk` movement per imported row. Use its decimal-aware price parser rather than stripping non-digits.
- Non-admins hitting `/admin/*` are redirected to their dashboard with a flash error, not sent 403. Inactive users are logged out by `EnsureRole`. Tests assert redirects, so keep that behavior.
- The public item page must not expose `harga`, the full `serial_number`, the real `penanggung_jawab` (`Item::maskedPenanggungJawab()`), or movement `keterangan`; keep it that way when editing `resources/views/public/item.blade.php`.
- `/login` POST is throttled `5,1`; `/publik/cari` is throttled `30,1`; public damage reports `5,1`. Demo credentials in the login view render only when `app()->environment('local')`.
- All user-facing strings and validation messages are Indonesian. Keep new UI copy consistent.

## Data / environment

- Live app uses MySQL database `web_inventaris_tegal` (`.env` / `.env.example`); `phpunit.xml` overrides `DB_CONNECTION=sqlite` and `DB_DATABASE=:memory:`.
- Photos use the `public` disk (`FILESYSTEM_DISK=public`), stored under `storage/app/public/items`; `php artisan storage:link` is required or images 404.
- Helpers `rupiah()`, `rupiah_short()`, `tanggal_id()`, `nama_bulan()`, `singkatan()`, and `menu_aktif()` are globally autoloaded via composer `files` from `app/Support/helpers.php`.
- `tests/Feature/InventoryTest.php` uses `RefreshDatabase` + `DatabaseSeeder` and expects demo users `admin@inventaris.test` / `user@inventaris.test` plus seeded category/location/supplier/item. Changing seeders can break tests.
- Camera scanning only works on `localhost` or HTTPS. QR SVG generation needs PHP `gd`/`dom` (`simplesoftwareio/simple-qrcode`).
