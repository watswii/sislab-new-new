<?php

namespace App\Http\Controllers;

use App\Models\PengembalianBarang;
use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Tambahkan facade DB ini

class PengembalianBarangController extends Controller
{
    public function index(Request $request)
    {
        $query = PengembalianBarang::with(['peminjaman.details.barang', 'peminjaman.details.ruangan']);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('kode_peminjaman', 'like', "%{$search}%")
                  ->orWhere('nama_peminjam', 'like', "%{$search}%");
                  // Kolom 'email' dihapus dari pencarian untuk menghindari error kolom tidak ditemukan
        }

        $pengembalians = $query->latest()->get();

        return view('admin.pengembalian-barang.index', compact('pengembalians'));
    }

    public function create()
    {
        $peminjamans = Peminjaman::with(['details.barang', 'details.ruangan'])
            ->whereIn('status', ['Sedang Dipinjam', 'Disetujui', 'Dipinjam'])
            ->get(); 

        return view('admin.pengembalian-barang.create', compact('peminjamans'));
    }

    public function getDetailPeminjaman($id)
    {
        $peminjaman = Peminjaman::with(['details.barang', 'details.ruangan'])->find($id);
        
        if (!$peminjaman) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $peminjaman
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'peminjaman_id' => 'required|exists:peminjamans,id',
            'tgl_kembali'   => 'required|date',
            'kondisi'       => 'required',
        ]);

        $peminjaman = Peminjaman::with('details')->findOrFail($request->peminjaman_id);

        DB::beginTransaction();
        try {
            // Simpan data pengembalian (tanpa menyertakan field 'email' yang tidak ada di database)
            PengembalianBarang::create([
                'peminjaman_id'        => $peminjaman->id,
                'kode_peminjaman'      => $peminjaman->kode_peminjaman,
                'nama_peminjam'        => $peminjaman->nama_peminjam,
                'tgl_pinjam'           => $peminjaman->tgl_pinjam,
                'tgl_kembali_rencana'  => $peminjaman->tgl_kembali_rencana ?? $peminjaman->tgl_pinjam,
                'tgl_kembali'          => $request->tgl_kembali,
                'kondisi'              => $request->kondisi,
                'status_keterlambatan' => $request->status_keterlambatan ?? 'Tepat Waktu',
                'catatan'              => $request->catatan,
            ]);

            // Kembalikan Stok Barang Ke Database & Pulihkan Unit ke Ruangan Asal
            foreach ($peminjaman->details as $detail) {
                if ($detail->barang_id) {
                    // 1. Tambah stok global di tabel barangs
                    $barang = Barang::find($detail->barang_id);
                    if ($barang) {
                        $barang->increment('stok', $detail->jumlah);
                    }

                    // 2. Tambah kembali jumlah unit spesifik di tabel pivot barang_ruangan
                    if ($detail->ruangan_id) {
                        DB::table('barang_ruangan')
                            ->where('ruangan_id', $detail->ruangan_id)
                            ->where('barang_id', $detail->barang_id)
                            ->increment('jumlah', $detail->jumlah);
                    }
                }
            }

            // Update status transaksi peminjaman
            $peminjaman->update([
                'status' => 'Dikembalikan',
                'tgl_kembali_realisasi' => $request->tgl_kembali
            ]);

            DB::commit();
            return redirect()->route('pengembalian-barang.index')->with('success', 'Data pengembalian berhasil disimpan dan stok unit ruangan diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses pengembalian: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $pengembalian = PengembalianBarang::with(['peminjaman.details.barang', 'peminjaman.details.ruangan'])->findOrFail($id);
        return view('admin.pengembalian-barang.edit', compact('pengembalian'));
    }

    public function update(Request $request, $id)
    {
        $pengembalian = PengembalianBarang::findOrFail($id);
        
        $pengembalian->update([
            'tgl_kembali'          => $request->tgl_kembali,
            'kondisi'              => $request->kondisi,
            'status_keterlambatan' => $request->status_keterlambatan,
            'catatan'              => $request->catatan,
        ]);

        return redirect()->route('pengembalian-barang.index')->with('success', 'Data pengembalian berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pengembalian = PengembalianBarang::with('peminjaman.details')->findOrFail($id);
        
        DB::beginTransaction();
        try {
            // Kembalikan status peminjaman jika data hapus dibatalkan
            if ($pengembalian->peminjaman) {
                $pengembalian->peminjaman->update(['status' => 'Sedang Dipinjam']);

                // Revert / Kurangi stok kembali secara global dan di ruangan
                foreach ($pengembalian->peminjaman->details as $detail) {
                    if ($detail->barang_id) {
                        $barang = Barang::find($detail->barang_id);
                        if ($barang) {
                            $barang->decrement('stok', $detail->jumlah);
                        }

                        if ($detail->ruangan_id) {
                            DB::table('barang_ruangan')
                                ->where('ruangan_id', $detail->ruangan_id)
                                ->where('barang_id', $detail->barang_id)
                                ->decrement('jumlah', $detail->jumlah);
                        }
                    }
                }
            }

            $pengembalian->delete();
            DB::commit();

            return redirect()->route('pengembalian-barang.index')->with('success', 'Data pengembalian berhasil dihapus dan stok disesuaikan kembali!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    public function cetakLaporan()
    {
        $pengembalians = PengembalianBarang::with('peminjaman.details.barang')->latest()->get();

        return view('admin.pengembalian-barang.cetak', compact('pengembalians'));
    }
}