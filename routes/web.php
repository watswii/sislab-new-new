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

// Redirect Halaman Utama ke Dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Auth Route
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard & Profile
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/profile', [ProfileController::class, 'index'])->name('profile')->middleware('auth');

// Data Utama
Route::get('/pic', function() { return view('admin.dashboard'); })->name('pic.index'); // Route dummy PIC jika belum ada controller
Route::resource('kategori', KategoriController::class);
Route::resource('barang', BarangController::class);
Route::resource('ruangan', RuanganController::class);

// Data Komponen
Route::get('/komponen', [KomponenController::class, 'index'])->name('komponen.index');
Route::get('/komponen/create', [KomponenController::class, 'create'])->name('komponen.create');
Route::post('/komponen', [KomponenController::class, 'store'])->name('komponen.store');
Route::get('/komponen/{id}/edit', [KomponenController::class, 'edit'])->name('komponen.edit');
Route::put('/komponen/{id}', [KomponenController::class, 'update'])->name('komponen.update');
Route::delete('/komponen/{id}', [KomponenController::class, 'destroy'])->name('komponen.destroy');

// Peminjaman
Route::resource('peminjaman', PeminjamanController::class);

Route::get('/peminjaman-barang', [PeminjamanController::class, 'index'])->name('peminjaman.index');
Route::get('/peminjaman-barang/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
Route::post('/peminjaman-barang', [PeminjamanController::class, 'store'])->name('peminjaman.store');
Route::patch('/peminjaman-barang/{id}/kembalikan', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');
Route::get('/peminjaman-barang/cetak-pdf', [PeminjamanController::class, 'cetakPdf'])->name('peminjaman.cetak-pdf');
Route::get('/peminjaman-barang/{id}/cetak-bukti', [PeminjamanController::class, 'cetakBukti'])->name('peminjaman.cetak-bukti');

// Peminjaman Ruangan
Route::get('/peminjaman-ruangan', [PeminjamanRuanganController::class, 'index'])->name('peminjaman-ruangan.index');
Route::get('/peminjaman-ruangan/create', [PeminjamanRuanganController::class, 'create'])->name('peminjaman-ruangan.create');
Route::post('/peminjaman-ruangan', [PeminjamanRuanganController::class, 'store'])->name('peminjaman-ruangan.store');

// Pengembalian
Route::get('/pengembalian-barang', [PeminjamanController::class, 'index'])->name('pengembalian-barang.index');
Route::get('/pengembalian-ruangan', [PeminjamanRuanganController::class, 'index'])->name('pengembalian-ruangan.index');

// Maintenance Ruangan
Route::get('/maintenance-ruangan', function() { return view('admin.ruangan.index'); })->name('maintenance-ruangan.index');