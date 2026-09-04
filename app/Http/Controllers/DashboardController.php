<?php


namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\PeminjamanRuangan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarangDipinjam = Peminjaman::where('status', 'Dipinjam')->count();
        $totalRuanganDipinjam = PeminjamanRuangan::where('status', 'Dipinjam')->count();
        $totalUser = User::count();
        $peminjamanRuanganTerbaru = PeminjamanRuangan::where('status', 'Dipinjam')->latest()->take(5)->get();

        return view('dashboard', compact('totalBarangDipinjam', 'totalRuanganDipinjam', 'totalUser', 'peminjamanRuanganTerbaru'));
    }
}