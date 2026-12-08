<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ItemController as AdminItemController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\MovementController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ScanController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/p/{token}', [HomeController::class, 'publicItem'])->name('public.item');
Route::get('/publik/cari', [HomeController::class, 'lookup'])->name('public.lookup');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Area Pengguna (login, hanya baca)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/barang', [ItemController::class, 'index'])->name('items.index');
    Route::get('/barang/{item}', [ItemController::class, 'show'])->name('items.show');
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
    Route::post('barang/{id}/restore', [AdminItemController::class, 'restore'])->whereNumber('id')->name('barang.restore');
    Route::delete('barang/{id}/force', [AdminItemController::class, 'forceDelete'])->whereNumber('id')->name('barang.force-delete');
    Route::get('barang/label', [AdminItemController::class, 'labels'])->name('barang.label');
    Route::get('barang/kode', [AdminItemController::class, 'kode'])->name('barang.kode');
    Route::get('barang/{item}/qr', [AdminItemController::class, 'qr'])->name('barang.qr');
    Route::get('barang/{item}/qr/download', [AdminItemController::class, 'qrDownload'])->name('barang.qr.download');

    Route::resource('barang', AdminItemController::class)->parameters(['barang' => 'item']);
    Route::resource('kategori', CategoryController::class)->except(['show'])->parameters(['kategori' => 'category']);
    Route::resource('lokasi', LocationController::class)->except(['show'])->parameters(['lokasi' => 'location']);
    Route::resource('supplier', SupplierController::class)->except(['show'])->parameters(['supplier' => 'supplier']);
    Route::resource('pengguna', UserController::class)->except(['show'])->parameters(['pengguna' => 'user']);
    Route::resource('riwayat', MovementController::class)
        ->only(['index', 'create', 'store', 'destroy'])
        ->parameters(['riwayat' => 'movement']);

    Route::get('laporan', [ReportController::class, 'index'])->name('laporan.index');
    Route::get('laporan/export', [ReportController::class, 'export'])->name('laporan.export');
    Route::get('laporan/cetak', [ReportController::class, 'print'])->name('laporan.print');

    Route::get('pindai', [ScanController::class, 'index'])->name('pindai.index');
    Route::post('pindai', [ScanController::class, 'resolve'])->name('pindai.resolve');
});
