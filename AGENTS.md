# AGENTS.md

Laravel 10 inventory app (PHP 8.1+) for Tegal city office assets. UI, routes, validation messages, and domain terms are Indonesian. Two roles: `admin` (full CRUD) and `user` (read-only); public QR pages need no login.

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
- Auth is hand-written (`AuthController` + `resources/views/auth/login.blade.php`), not Breeze/Jetstream. Admin routes use `auth` + `role:admin`.
- Views: `layouts/{app,auth,public}.blade.php`; admin pages under `resources/views/admin`; user pages under `resources/views/items`. `items.show` is shared by admin and user via `isAdminView`.

## Frontend / assets

- No Vite/npm in the running app. Bootstrap, Bootstrap Icons, Chart.js, html5-qrcode, and fonts come from CDNs; app styles/scripts are `public/css/app.css` and `public/js/app.js`, loaded with `asset()`.
- `package.json`, `vite.config.js`, `resources/css/app.css`, and `resources/js/*` are unused Laravel defaults. Do not expect `npm run build` to change the UI; edit `public/` assets directly.

## Domain rules

- `Item::booted()` generates `kode_barang` (category prefix + 4-digit sequence, includes trashed rows) and `qr_token` (UUID). Never require or overwrite these in forms; the public QR URL is `/p/{qr_token}`.
- `kode_barang` format is `strtoupper(category.kode) . '-' . '0001'`, e.g. `PC-0005`. `Item::generateKode()` is also used by the AJAX endpoint `admin.barang.kode`.
- `Item` uses SoftDeletes. `destroy` moves to trash; restore/force-delete live under `/admin/barang/sampah` with dedicated routes. `ItemMovement` audit rows are written on create, delete, restore, and location change — preserve them when changing those flows.
- Enum values and labels are constants: `Item::KONDISI`, `Item::STATUS`, `ItemMovement::TIPE`, `User::ROLE_ADMIN` / `ROLE_USER`. Use these instead of duplicating strings.
- Non-admins hitting `/admin/*` are redirected to their dashboard with a flash error, not sent 403. Inactive users are logged out by `EnsureRole`. Tests assert redirects, so keep that behavior.
- The public item page must not expose `harga` or the full `serial_number` (currently masked); keep it that way when editing `resources/views/public/item.blade.php`.
- All user-facing strings and validation messages are Indonesian. Keep new UI copy consistent.

## Data / environment

- Live app uses MySQL database `web_inventaris_tegal` (`.env` / `.env.example`); `phpunit.xml` overrides `DB_CONNECTION=sqlite` and `DB_DATABASE=:memory:`.
- Photos use the `public` disk (`FILESYSTEM_DISK=public`), stored under `storage/app/public/items`; `php artisan storage:link` is required or images 404.
- Helpers `rupiah()`, `rupiah_short()`, `tanggal_id()`, `nama_bulan()`, `singkatan()`, and `menu_aktif()` are globally autoloaded via composer `files` from `app/Support/helpers.php`.
- `tests/Feature/InventoryTest.php` uses `RefreshDatabase` + `DatabaseSeeder` and expects demo users `admin@inventaris.test` / `user@inventaris.test` plus seeded category/location/supplier/item. Changing seeders can break tests.
- Camera scanning only works on `localhost` or HTTPS. QR SVG generation needs PHP `gd`/`dom` (`simplesoftwareio/simple-qrcode`).
