<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DamageReportController as AdminDamageReportController;
use App\Http\Controllers\Admin\ItemController as AdminItemController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\MovementController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ScanController;
use App\Http\Controllers\Admin\StockOpnameController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DamageReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/

Route::get('/up', fn () => response('ok', 200))->name('health');
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/p/{token}', [HomeController::class, 'publicItem'])->name('public.item');
Route::post('/p/{token}/lapor', [DamageReportController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('public.item.report');
Route::get('/publik/cari', [HomeController::class, 'lookup'])
    ->middleware('throttle:30,1')
    ->name('public.lookup');
Route::get('/tentang', [PageController::class, 'about'])->name('about');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    // Longgar per IP agar satu pegawai yang salah password tidak mengunci
    // seluruh kantor yang berbagi satu IP. Batas ketat (5 percobaan/menit)
    // tetap berlaku per username + IP di AuthController.
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:30,1')
        ->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Area Pengguna (login, hanya baca)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::post('/sesi/perbarui', [SessionController::class, 'refresh'])->name('sesi.refresh');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/barang', [ItemController::class, 'index'])->name('items.index');
    Route::get('/barang/{item}', [ItemController::class, 'show'])->name('items.show');

    Route::get('/pengaturan-akun', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/pengaturan-akun', [ProfileController::class, 'update'])->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| Area Administrator
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Rute khusus barang (harus di atas resource agar tidak tertukar).
    Route::get('barang/sampah', [AdminItemController::class, 'trash'])->name('barang.trash');
    Route::delete('barang/hapus-terpilih', [AdminItemController::class, 'bulkDestroy'])->name('barang.bulk-destroy');
    Route::delete('barang/hapus-permanen-terpilih', [AdminItemController::class, 'bulkForceDelete'])->name('barang.bulk-force-delete');
    Route::post('barang/pulihkan-terpilih', [AdminItemController::class, 'bulkRestore'])->name('barang.bulk-restore');
    Route::post('barang/{id}/restore', [AdminItemController::class, 'restore'])->whereNumber('id')->name('barang.restore');
    Route::delete('barang/{id}/force', [AdminItemController::class, 'forceDelete'])->whereNumber('id')->name('barang.force-delete');
    Route::post('pengguna/{id}/pulihkan', [UserController::class, 'restore'])->whereNumber('id')->name('pengguna.restore');
    Route::get('barang/label', [AdminItemController::class, 'labels'])->name('barang.label');
    Route::get('barang/kode', [AdminItemController::class, 'kode'])->name('barang.kode');
    Route::get('barang/impor', [AdminItemController::class, 'importForm'])->name('barang.import.form');
    Route::post('barang/impor', [AdminItemController::class, 'import'])->name('barang.import');
    Route::get('barang/impor/template', [AdminItemController::class, 'importTemplate'])->name('barang.import.template');
    Route::get('barang/{item}/qr', [AdminItemController::class, 'qr'])->name('barang.qr');
    Route::get('barang/{item}/qr/download', [AdminItemController::class, 'qrDownload'])->name('barang.qr.download');

    Route::resource('barang', AdminItemController::class)->parameters(['barang' => 'item']);
    Route::resource('kategori', CategoryController::class)->except(['show'])->parameters(['kategori' => 'category']);
    Route::resource('lokasi', LocationController::class)->except(['show'])->parameters(['lokasi' => 'location']);
    Route::resource('supplier', SupplierController::class)->parameters(['supplier' => 'supplier']);
    Route::resource('pengguna', UserController::class)->except(['show'])->parameters(['pengguna' => 'user']);
    Route::resource('riwayat', MovementController::class)
        ->only(['index', 'create', 'store'])
        ->parameters(['riwayat' => 'movement']);

    Route::get('laporan', [ReportController::class, 'index'])->name('laporan.index');
    Route::get('laporan/export', [ReportController::class, 'export'])->name('laporan.export');
    Route::get('laporan/cetak', [ReportController::class, 'print'])->name('laporan.print');

    Route::get('opname', [StockOpnameController::class, 'index'])->name('opname.index');
    Route::get('opname/create', [StockOpnameController::class, 'create'])->name('opname.create');
    Route::post('opname', [StockOpnameController::class, 'store'])->name('opname.store');
    Route::get('opname/{opname}', [StockOpnameController::class, 'show'])->name('opname.show');
    Route::post('opname/{opname}/scan', [StockOpnameController::class, 'scan'])->name('opname.scan');
    Route::post('opname/{opname}/item/{item}', [StockOpnameController::class, 'mark'])->name('opname.item');
    Route::post('opname/{opname}/selesai', [StockOpnameController::class, 'finalize'])->name('opname.finalize');
    Route::delete('opname/{opname}', [StockOpnameController::class, 'destroy'])->name('opname.destroy');

    Route::get('laporan-kerusakan', [AdminDamageReportController::class, 'index'])->name('laporan-kerusakan.index');
    Route::put('laporan-kerusakan/{report}', [AdminDamageReportController::class, 'update'])->name('laporan-kerusakan.update');
    Route::delete('laporan-kerusakan/{report}', [AdminDamageReportController::class, 'destroy'])->name('laporan-kerusakan.destroy');

    Route::get('pindai', [ScanController::class, 'index'])->name('pindai.index');
    Route::post('pindai', [ScanController::class, 'resolve'])->name('pindai.resolve');
});
