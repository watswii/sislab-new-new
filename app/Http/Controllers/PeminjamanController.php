<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with('barang')->latest()->get();
        return view('admin.peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        // Ambil data barang
        $barangs = Barang::all();
        $autoKode = 'PNJ-' . str_pad(Peminjaman::count() + 1, 4, '0', STR_PAD_LEFT);

        return view('admin.peminjaman.create', compact('barangs', 'autoKode'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_peminjaman'     => 'required',
            'nama_peminjam'       => 'required|string|max:255',
            'barang_id'           => 'required|exists:barangs,id',
            'jumlah'              => 'required|integer|min:1',
            'tgl_pinjam'          => 'required|date',
            'tgl_kembali_rencana' => 'required|date|after_or_equal:tgl_pinjam',
            'keperluan'           => 'required|string',
        ]);

        try {
            Peminjaman::create([
                'kode_peminjaman'       => $request->kode_peminjaman,
                'nama_peminjam'         => $request->nama_peminjam,
                'barang_id'             => $request->barang_id,
                'jumlah'                => $request->jumlah,
                'tgl_pinjam'            => $request->tgl_pinjam,
                'tgl_kembali_rencana'   => $request->tgl_kembali_rencana,
                'tgl_kembali_realisasi' => null,
                'keperluan'             => $request->keperluan,
                'status'                => 'Sedang Dipinjam', // Menggunakan status dari pilihan ENUM
                'catatan_admin'         => null,
                'alasan_penolakan'      => null,
            ]);

            return redirect()->route('peminjaman.index')->with('success', 'Transaksi peminjaman berhasil diajukan!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update([
            'status'                => 'Selesai',
            'tgl_kembali_realisasi' => now()->toDateString()
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Barang berhasil dikembalikan!');
    }

    public function cetakPdf()
    {
        $peminjamans = Peminjaman::with('barang')->latest()->get();
        return view('admin.peminjaman.cetak_laporan', compact('peminjamans'));
    }

    public function cetakBukti($id)
    {
        $peminjaman = Peminjaman::with('barang')->findOrFail($id);
        return view('admin.peminjaman.cetak_bukti', compact('peminjaman'));
    }
}