<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Barang;
use App\Models\Ruangan;
use App\Models\Peminjaman;

class ProfileController extends Controller
{
    public function index()
    {
        return view('admin.profile', [
            'totalPengguna'  => User::count() ?? 2,
            'totalRuangan'   => Ruangan::count() ?? 0,
            'totalBarang'    => Barang::count() ?? 1,
            'totalTransaksi' => Peminjaman::count() ?? 2,
        ]);
    }
}