<?php

namespace App\Http\Controllers;

use App\Models\PeminjamanRuangan;
use App\Models\Ruangan;
use App\Models\User;
use Illuminate\Http\Request;

class PeminjamanRuanganController extends Controller
{
    public function index()
    {
        $peminjamans = PeminjamanRuangan::with(['ruangan', 'user'])->latest()->get();
        return view('admin.peminjaman-ruangan.index', compact('peminjamans'));
    }

    public function create()
    {
        $ruangans = Ruangan::all();
        $users = User::all();

        $latest = PeminjamanRuangan::latest()->first();
        $nextId = $latest ? $latest->id + 1 : 1;
        $autoKode = 'PRG-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        return view('admin.peminjaman-ruangan.create', compact('ruangans', 'users', 'autoKode'));
    }

   public function store(Request $request)
{
    $request->validate([
        'kode_peminjaman' => 'required',
        'user_id'         => 'required',
        'ruangan_id'      => 'required',
        'tgl_pinjam'      => 'required|date',
        'tgl_selesai'     => 'required|date|after_or_equal:tgl_pinjam',
        'jam_mulai'       => 'required',
        'jam_selesai'     => 'required',
        'keperluan'       => 'required|string',
    ]);

    try {
        PeminjamanRuangan::create([
            'kode_peminjaman' => $request->kode_peminjaman,
            'user_id'         => $request->user_id,
            'ruangan_id'      => $request->ruangan_id,
            'tgl_pinjam'      => $request->tgl_pinjam,
            'tgl_selesai'     => $request->tgl_selesai,
            'jam_mulai'       => $request->jam_mulai,
            'jam_selesai'     => $request->jam_selesai,
            'surat_pengantar' => '-',
            'keperluan'       => $request->keperluan,
            'status'          => 'Dipinjam',
        ]);

        return redirect()->route('peminjaman-ruangan.index')->with('success', 'Data peminjaman ruangan berhasil disimpan!');
    } catch (\Exception $e) {
        return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
    }
}

    public function setujui($id)
    {
        $peminjaman = PeminjamanRuangan::findOrFail($id);
        $peminjaman->update(['status' => 'Disetujui']);

        return redirect()->route('peminjaman-ruangan.index')->with('success', 'Peminjaman ruangan disetujui!');
    }

    public function tolak(Request $request, $id)
    {
        $request->validate(['alasan_penolakan' => 'required|string']);

        $peminjaman = PeminjamanRuangan::findOrFail($id);
        $peminjaman->update([
            'status'           => 'Ditolak',
            'alasan_penolakan' => $request->alasan_penolakan
        ]);

        return redirect()->route('peminjaman-ruangan.index')->with('success', 'Peminjaman ruangan ditolak.');
    }

    public function selesai($id)
{
    try {
        $peminjaman = PeminjamanRuangan::findOrFail($id);
        $peminjaman->update([
            'status' => 'Selesai'
        ]);

        return redirect()->back()->with('success', 'Peminjaman ruangan telah diselesaikan!');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Gagal memperbarui status: ' . $e->getMessage());
    }
}
}