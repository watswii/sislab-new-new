<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KomponenController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PeminjamanRuanganController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PengembalianBarangController;
use App\Http\Controllers\PengembalianRuanganController;
use App\Http\Controllers\MaintenanceRuanganController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\CheckRole;

// Redirect Halaman Utama
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Auth Route
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Proteksi Autentikasi
Route::middleware(['auth'])->group(function () {
    
    // Dashboard & Profile (Bisa diakses Semua Role)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');

    // AKSES PEMINJAMAN & PENGEMBALIAN (Super Admin & Admin)
    Route::middleware([CheckRole::class . ':super_admin,admin'])->group(function () {
        // Peminjaman Barang & Cetak
        Route::get('/peminjaman/cetak-pdf', [PeminjamanController::class, 'cetakPdf'])->name('peminjaman.cetakPdf');
        Route::get('/peminjaman/cetak-bukti/{id}', [PeminjamanController::class, 'cetakBukti'])->name('peminjaman.cetakBukti');
        Route::get('/admin/peminjaman/get-barang/{ruangan_id}', [PeminjamanController::class, 'getBarangByRuangan'])->name('peminjaman.getBarang');
        Route::get('/peminjaman/pengembalian/{id}', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.pengembalian');
        Route::resource('peminjaman', PeminjamanController::class);

        // Pengembalian Barang
        Route::get('/pengembalian-barang/get-detail/{id}', [PengembalianBarangController::class, 'getDetailPeminjaman'])->name('pengembalian-barang.getDetail');
        Route::get('/admin/pengembalian-barang/cetak-laporan', [PengembalianBarangController::class, 'cetakLaporan'])->name('admin.pengembalian-barang.cetak');
        Route::resource('pengembalian-barang', PengembalianBarangController::class);

        // Peminjaman Ruangan
        Route::get('/peminjaman-ruangan/check', [PeminjamanRuanganController::class, 'checkKetersediaan'])->name('peminjaman-ruangan.check');
        Route::get('/peminjaman-ruangan/cetak', [PeminjamanRuanganController::class, 'cetakPrint'])->name('peminjaman-ruangan.cetak');
        Route::get('/peminjaman-ruangan/{id}/cetak-bukti', [PeminjamanRuanganController::class, 'cetakBukti'])->name('peminjaman-ruangan.cetakBukti');
        Route::resource('peminjaman-ruangan', PeminjamanRuanganController::class);

        // Pengembalian Ruangan
        Route::get('/pengembalian-ruangan/cetak-laporan', [PengembalianRuanganController::class, 'cetakLaporan'])->name('pengembalian-ruangan.cetak');
        Route::resource('pengembalian-ruangan', PengembalianRuanganController::class);
    });

    // KHUSUS SUPER ADMIN (Master Data, Kelola Akun, Maintenance)
    Route::middleware([CheckRole::class . ':super_admin'])->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('kategori', KategoriController::class);
        Route::resource('barang', BarangController::class);
        Route::resource('ruangan', RuanganController::class);
        Route::resource('komponen', KomponenController::class);
        Route::resource('maintenance-ruangan', MaintenanceRuanganController::class);
    });
});