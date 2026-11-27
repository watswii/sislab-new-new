<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Barang;
use App\Models\Ruangan;
use App\Models\Peminjaman;
use App\Models\PeminjamanRuangan;
use App\Models\PengembalianBarang;
use App\Models\PengembalianRuangan;
use App\Models\MaintenanceRuangan;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Total Master Data
        $totalKategori = Kategori::count();
        $totalBarang   = Barang::count();
        $totalRuangan  = Ruangan::count();
        $totalUser     = User::count();

        // Total Transaksi (Menggunakan count() biasa agar tidak error kolom status)
        $peminjamanBarang    = Peminjaman::count();
        $peminjamanRuangan   = PeminjamanRuangan::count();
        $pengembalianBarang  = PengembalianBarang::count();
        $pengembalianRuangan = PengembalianRuangan::count();
        $maintenanceRuangan  = MaintenanceRuangan::count();

        // Ambil 5 data peminjaman ruangan terbaru
        $peminjamanRuanganTerbaru = PeminjamanRuangan::with('ruangan')->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalKategori',
            'totalBarang',
            'totalRuangan',
            'totalUser',
            'peminjamanBarang',
            'peminjamanRuangan',
            'pengembalianBarang',
            'pengembalianRuangan',
            'maintenanceRuangan',
            'peminjamanRuanganTerbaru'
        ));
    }
}