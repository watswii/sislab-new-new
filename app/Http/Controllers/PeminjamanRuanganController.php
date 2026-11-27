<?php

namespace App\Http\Controllers;

use App\Models\PeminjamanRuangan;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanRuanganController extends Controller
{
    public function index()
    {
        $totalPeminjaman = PeminjamanRuangan::count();
        $peminjamans = PeminjamanRuangan::with('ruangan')->latest()->get();

        return view('admin.peminjaman-ruangan.index', compact(
            'peminjamans', 'totalPeminjaman'
        ));
    }

    public function create()
    {
        $ruangans = Ruangan::all();
        return view('admin.peminjaman-ruangan.create', compact('ruangans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_peminjam' => 'required|string|max:255',
            'instansi'      => 'nullable|string|max:255',
            'ruangan_id'    => 'required|exists:ruangans,id',
            'tgl_pinjam'    => 'required|date',
            'tgl_selesai'   => 'required|date|after_or_equal:tgl_pinjam',
        ]);

        // FIX: Hanya cek bentrok dengan transaksi yang statusnya MASIH AKTIF
        $bentrok = PeminjamanRuangan::where('ruangan_id', $request->ruangan_id)
            ->whereNotIn('status', ['Selesai', 'Ditolak', 'Batal'])
            ->where(function ($query) use ($request) {
                $query->whereBetween('tgl_pinjam', [$request->tgl_pinjam, $request->tgl_selesai])
                      ->orWhereBetween('tgl_selesai', [$request->tgl_pinjam, $request->tgl_selesai])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('tgl_pinjam', '<=', $request->tgl_pinjam)
                            ->where('tgl_selesai', '>=', $request->tgl_selesai);
                      });
            })
            ->exists();

        if ($bentrok) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['ruangan_id' => 'Ruangan ini sedang dipinjam/terpakai pada rentang tanggal yang kamu pilih!']);
        }

        DB::transaction(function () use ($request) {
            PeminjamanRuangan::create([
                'kode_peminjaman' => 'PRJ-' . date('Ymd') . '-' . rand(100, 999),
                'nama_peminjam'   => $request->nama_peminjam,
                'instansi'        => $request->instansi,
                'ruangan_id'      => $request->ruangan_id,
                'tgl_pinjam'      => $request->tgl_pinjam,
                'tgl_selesai'     => $request->tgl_selesai,
                'status'          => 'Sedang Dipinjam',
            ]);

            // Update status fisik ruangan menjadi Dipinjam
            Ruangan::where('id', $request->ruangan_id)->update(['status' => 'Dipinjam']);
        });

        return redirect()->route('peminjaman-ruangan.index')->with('success', 'Data peminjaman ruangan berhasil disimpan!');
    }

    public function edit($id)
    {
        $peminjaman = PeminjamanRuangan::findOrFail($id);
        $ruangans   = Ruangan::all();

        return view('admin.peminjaman-ruangan.edit', compact('peminjaman', 'ruangans'));
    }

    public function update(Request $request, $id)
    {
        $peminjaman = PeminjamanRuangan::findOrFail($id);

        $request->validate([
            'nama_peminjam' => 'required|string|max:255',
            'instansi'      => 'nullable|string|max:255',
            'ruangan_id'    => 'required|exists:ruangans,id',
            'tgl_pinjam'    => 'required|date',
            'tgl_selesai'   => 'required|date|after_or_equal:tgl_pinjam',
            'status'        => 'required|string',
        ]);

        // FIX: Hanya cek bentrok jika status BARU bukan Selesai/Ditolak/Batal
        if (!in_array($request->status, ['Selesai', 'Ditolak', 'Batal'])) {
            $bentrok = PeminjamanRuangan::where('ruangan_id', $request->ruangan_id)
                ->where('id', '!=', $id)
                ->whereNotIn('status', ['Selesai', 'Ditolak', 'Batal'])
                ->where(function ($query) use ($request) {
                    $query->whereBetween('tgl_pinjam', [$request->tgl_pinjam, $request->tgl_selesai])
                          ->orWhereBetween('tgl_selesai', [$request->tgl_pinjam, $request->tgl_selesai])
                          ->orWhere(function ($q) use ($request) {
                              $q->where('tgl_pinjam', '<=', $request->tgl_pinjam)
                                ->where('tgl_selesai', '>=', $request->tgl_selesai);
                          });
                })
                ->exists();

            if ($bentrok) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['ruangan_id' => 'Ruangan ini sedang dipinjam oleh peminjaman lain pada rentang tanggal tersebut!']);
            }
        }

        DB::transaction(function () use ($request, $peminjaman) {
            // Update data peminjaman
            $peminjaman->update([
                'nama_peminjam' => $request->nama_peminjam,
                'instansi'      => $request->instansi,
                'ruangan_id'    => $request->ruangan_id,
                'tgl_pinjam'    => $request->tgl_pinjam,
                'tgl_selesai'   => $request->tgl_selesai,
                'status'        => $request->status,
            ]);

            // Sync status tabel master Ruangan otomatis
            if (in_array($request->status, ['Selesai', 'Ditolak', 'Batal'])) {
                Ruangan::where('id', $request->ruangan_id)->update(['status' => 'Tersedia']);
            } else {
                Ruangan::where('id', $request->ruangan_id)->update(['status' => 'Dipinjam']);
            }
        });

        return redirect()->route('peminjaman-ruangan.index')->with('success', 'Data peminjaman ruangan berhasil diperbarui!');
    }

    public function checkKetersediaan(Request $request)
    {
        $tglPinjam  = $request->tgl_pinjam;
        $tglSelesai = $request->tgl_selesai;
        $ruanganId  = $request->ruangan_id;

        if (!$tglPinjam || !$tglSelesai || !$ruanganId) {
            return response()->json(['status' => 'Pilih tanggal terlebih dahulu']);
        }

        // FIX: Hanya cek bentrok dari transaksi yang belum selesai
        $bentrok = PeminjamanRuangan::where('ruangan_id', $ruanganId)
            ->whereNotIn('status', ['Selesai', 'Ditolak', 'Batal'])
            ->where(function ($query) use ($tglPinjam, $tglSelesai) {
                $query->whereBetween('tgl_pinjam', [$tglPinjam, $tglSelesai])
                      ->orWhereBetween('tgl_selesai', [$tglPinjam, $tglSelesai]);
            })->exists();

        if ($bentrok) {
            return response()->json(['status' => 'Tidaksedia', 'message' => 'Ruangan terpakai']);
        }

        return response()->json(['status' => 'Tersedia', 'message' => 'Tersedia']);
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $peminjaman = PeminjamanRuangan::findOrFail($id);
            $ruanganId = $peminjaman->ruangan_id;

            $peminjaman->delete();

            // Kembalikan status ruangan ke 'Tersedia' jika tidak ada peminjaman aktif lainnya
            $masihAdaPinjaman = PeminjamanRuangan::where('ruangan_id', $ruanganId)
                ->whereNotIn('status', ['Selesai', 'Ditolak', 'Batal'])
                ->exists();

            if (!$masihAdaPinjaman) {
                Ruangan::where('id', $ruanganId)->update(['status' => 'Tersedia']);
            }
        });

        return redirect()->route('peminjaman-ruangan.index')->with('success', 'Data peminjaman berhasil dihapus!');
    }

    public function cetakPrint()
    {
        $peminjamans = PeminjamanRuangan::with('ruangan')->latest()->get();
        return view('admin.peminjaman-ruangan.cetak', compact('peminjamans'));
    }

    public function cetakBukti($id)
    {
        $peminjaman = PeminjamanRuangan::with('ruangan')->findOrFail($id);
        return view('admin.peminjaman-ruangan.cetak_bukti', compact('peminjaman'));
    }
}