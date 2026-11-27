<?php

namespace App\Http\Controllers;

use App\Models\PengembalianRuangan;
use App\Models\PeminjamanRuangan;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengembalianRuanganController extends Controller
{
    public function index(Request $request)
    {
        $query = PengembalianRuangan::with(['peminjamanRuangan.ruangan']);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('kode_peminjaman', 'like', "%{$search}%")
                  ->orWhere('nama_peminjam', 'like', "%{$search}%");
        }

        $pengembalians = $query->latest()->get();

        return view('admin.pengembalian-ruangan.index', compact('pengembalians'));
    }

   public function create()
    {
        $peminjamans = PeminjamanRuangan::with('ruangan')
            ->whereIn('status', ['Sedang Dipinjam', 'Sedang Dipakai', 'Disetujui', 'Dipinjam'])
            ->get();

        return view('admin.pengembalian-ruangan.create', compact('peminjamans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'peminjaman_ruangan_id' => 'required|exists:peminjaman_ruangans,id',
            'tgl_kembali'           => 'required|date',
            'kondisi_ruangan'       => 'required',
        ]);

        DB::transaction(function () use ($request) {
            $peminjaman = PeminjamanRuangan::findOrFail($request->peminjaman_ruangan_id);

            // 1. Simpan data pengembalian
            PengembalianRuangan::create([
                'peminjaman_ruangan_id' => $peminjaman->id,
                'kode_peminjaman'       => $peminjaman->kode_peminjaman,
                'nama_peminjam'          => $peminjaman->nama_peminjam,
                'tgl_pinjam'             => $peminjaman->tgl_pinjam,
                'tgl_kembali_rencana'   => $peminjaman->tgl_selesai ?? $peminjaman->tgl_kembali_rencana ?? $peminjaman->tgl_pinjam,
                'tgl_kembali'           => $request->tgl_kembali,
                'kondisi_ruangan'       => $request->kondisi_ruangan,
                'status_keterlambatan'  => $request->status_keterlambatan ?? 'Tepat Waktu',
                'catatan'               => $request->catatan,
            ]);

            // 2. Ubah status ruangan menjadi 'Tersedia'
            if ($peminjaman->ruangan_id) {
                Ruangan::where('id', $peminjaman->ruangan_id)->update(['status' => 'Tersedia']);
            }

            // 3. Ubah status transaksi peminjaman menjadi 'Selesai'
            $peminjaman->update([
                'status' => 'Selesai'
            ]);
        });

        return redirect()->route('pengembalian-ruangan.index')
            ->with('success', 'Pengembalian ruangan berhasil dicatat dan status peminjaman menjadi Selesai!');
    }

    public function edit($id)
    {
        $pengembalian = PengembalianRuangan::with(['peminjamanRuangan.ruangan'])->findOrFail($id);
        return view('admin.pengembalian-ruangan.edit', compact('pengembalian'));
    }

    public function update(Request $request, $id)
    {
        $pengembalian = PengembalianRuangan::findOrFail($id);

        $pengembalian->update([
            'tgl_kembali'          => $request->tgl_kembali,
            'kondisi_ruangan'      => $request->kondisi_ruangan,
            'status_keterlambatan' => $request->status_keterlambatan,
            'catatan'              => $request->catatan,
        ]);

        return redirect()->route('pengembalian-ruangan.index')
            ->with('success', 'Data pengembalian ruangan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $pengembalian = PengembalianRuangan::findOrFail($id);

            if ($pengembalian->peminjaman_ruangan_id) {
                $peminjaman = PeminjamanRuangan::find($pengembalian->peminjaman_ruangan_id);
                if ($peminjaman) {
                    // Revert status peminjaman & ruangan jika pengembalian dihapus
                    $peminjaman->update(['status' => 'Sedang Dipakai']);
                    if ($peminjaman->ruangan_id) {
                        Ruangan::where('id', $peminjaman->ruangan_id)->update(['status' => 'Dipinjam']);
                    }
                }
            }

            $pengembalian->delete();
        });

        return redirect()->route('pengembalian-ruangan.index')
            ->with('success', 'Data pengembalian ruangan berhasil dihapus!');
    }

    public function cetakLaporan()
    {
        $pengembalians = PengembalianRuangan::with(['peminjamanRuangan.ruangan'])
            ->latest()
            ->get();

        return view('admin.pengembalian-ruangan.cetak', compact('pengembalians'));
    }
}