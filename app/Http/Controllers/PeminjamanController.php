<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\PeminjamanDetail;
use App\Models\Barang;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    /**
     * Tampilkan daftar seluruh transaksi peminjaman.
     */
    public function index()
    {
        $peminjamans = Peminjaman::with(['details.barang', 'details.ruangan'])->latest()->get();
        
        // Hitung total statistik peminjaman
        $totalPeminjaman = Peminjaman::count();
        $totalSedangDipinjam = Peminjaman::where('status', 'Sedang Dipinjam')->count();

        return view('admin.peminjaman.index', compact('peminjamans', 'totalPeminjaman', 'totalSedangDipinjam'));
    }

    /**
     * Tampilkan form tambah peminjaman barang.
     */
   public function create()
{
    // Ambil record peminjaman terakhir berdasarkan ID
    $lastPeminjaman = Peminjaman::orderBy('id', 'desc')->first();

    if (!$lastPeminjaman) {
        $autoKode = 'PNJ-0001';
    } else {
        // Ambil angka dari kode terakhir
        $lastNumber = (int) substr($lastPeminjaman->kode_peminjaman, 4);
        
        // Tambahkan 1 dan format dengan pad 4 digit
        $nextNumber = $lastNumber + 1;
        $autoKode = 'PNJ-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    // Ambil data pendukung
    $ruangans = Ruangan::all();

    // Kirim $autoKode ke view
    return view('admin.peminjaman.create', compact('autoKode', 'ruangans'));
}
    /**
     * Simpan data transaksi peminjaman baru (Multi-Item).
     */
    public function store(Request $request)
    {
        // 1. Validasi Input Form
        $request->validate([
            'nama_peminjam'       => 'required|string|max:255',
            'tgl_pinjam'          => 'required|date',
            'tgl_kembali_rencana' => 'required|date|after_or_equal:tgl_pinjam',
            'keperluan'           => 'required|string',
            'items'               => 'required|array|min:1',
            'items.*.barang_id'   => 'required|exists:barangs,id',
            'items.*.ruangan_id'  => 'required',
            'items.*.jumlah'      => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            // 2. Validasi Stok Barang
            foreach ($request->items as $item) {
                $barang = Barang::find($item['barang_id']);
                $jumlahPinjam = $item['jumlah'];
                $stokTersedia = $barang ? ($barang->stok ?? 0) : 0;

                if (!$barang || $stokTersedia < $jumlahPinjam) {
                    $namaBarang = $barang ? $barang->nama_barang : 'Barang';
                    return redirect()->back()
                        ->withInput()
                        ->with('error', "Stok barang '{$namaBarang}' tidak mencukupi! (Sisa stok: {$stokTersedia})");
                }
            }

            $kode = $request->kode_peminjaman ?? 'PNJ-' . date('Ymd') . '-' . rand(100, 999);

            // 3. Simpan Header Peminjaman
            $peminjaman = Peminjaman::create([
                'kode_peminjaman'     => $kode,
                'nama_peminjam'       => $request->nama_peminjam,
                'instansi'            => $request->instansi,
                'tgl_pinjam'          => $request->tgl_pinjam,
                'tgl_kembali_rencana' => $request->tgl_kembali_rencana,
                'keperluan'           => $request->keperluan,
                'status'              => 'Sedang Dipinjam',
            ]);

           // 4. Simpan Detail Peminjaman & Potong Stok Barang (Global & di Ruangan)
            foreach ($request->items as $item) {
                PeminjamanDetail::create([
                    'peminjaman_id' => $peminjaman->id,
                    'ruangan_id'    => $item['ruangan_id'],
                    'barang_id'     => $item['barang_id'],
                    'jumlah'        => $item['jumlah'],
                ]);

                // A. Potong stok global di tabel barangs (jika kolom stok digunakan)
                Barang::where('id', $item['barang_id'])->decrement('stok', $item['jumlah']);

                // B. Potong jumlah unit barang spesifik di ruangan tersebut (tabel pivot barang_ruangan)
                DB::table('barang_ruangan')
                    ->where('ruangan_id', $item['ruangan_id'])
                    ->where('barang_id', $item['barang_id'])
                    ->decrement('jumlah', $item['jumlah']);
            }

            DB::commit();
            return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil diajukan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Tampilkan detail transaksi peminjaman.
     */
    public function show($id)
    {
        $peminjaman = Peminjaman::with(['details.barang', 'details.ruangan'])->findOrFail($id);
        return view('admin.peminjaman.show', compact('peminjaman'));
    }

   
    /**
     * Memproses Pengembalian Barang & Mengembalikan Stok.
     */
    public function kembalikan($id)
    {
        DB::beginTransaction();
        try {
            $peminjaman = Peminjaman::with('details')->findOrFail($id);

            if ($peminjaman->status === 'Selesai' || $peminjaman->status === 'Dikembalikan') {
                return back()->with('error', 'Barang ini sudah dikembalikan!');
            }

            // Pulihkan stok barang dan unit ruangan sesuai detail peminjaman
            foreach ($peminjaman->details as $detail) {
                // 1. Pulihkan stok global di tabel barangs
                Barang::where('id', $detail->barang_id)->increment('stok', $detail->jumlah);

                // 2. Pulihkan jumlah unit spesifik di tabel pivot barang_ruangan
                DB::table('barang_ruangan')
                    ->where('ruangan_id', $detail->ruangan_id)
                    ->where('barang_id', $detail->barang_id)
                    ->increment('jumlah', $detail->jumlah);
            }

            // Perbarui status peminjaman menjadi Selesai / Dikembalikan
            $peminjaman->update([
                'status'                => 'Selesai',
                'tgl_kembali_realisasi' => now(),
            ]);

            DB::commit();
            return redirect()->route('peminjaman.index')->with('success', 'Barang berhasil dikembalikan & stok ruangan berhasil dipulihkan!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses pengembalian: ' . $e->getMessage());
        }
    }
    /**
     * Hapus transaksi peminjaman.
     */
    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->delete();

        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil dihapus!');
    }

  /**
     * Ambil data barang berdasarkan lokasi ruangan (via AJAX API).
     */
    public function getBarangByRuangan($ruangan_id)
    {
        try {
            $barangs = DB::table('barang_ruangan')
                ->join('barangs', 'barang_ruangan.barang_id', '=', 'barangs.id')
                ->where('barang_ruangan.ruangan_id', $ruangan_id)
                ->select(
                    'barangs.id', 
                    'barangs.nama_barang', 
                    'barangs.kode_barang',
                    'barang_ruangan.jumlah' // Mengambil jumlah unit yang ada di ruangan tersebut
                )
                ->get();

            return response()->json($barangs);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Cetak Laporan Peminjaman (PDF / Print View).
     */
    public function cetakPdf(Request $request)
    {
        $query = Peminjaman::with(['details.barang', 'details.ruangan']);

        if ($request->filled('tgl_mulai') && $request->filled('tgl_selesai')) {
            $query->whereBetween('tgl_pinjam', [$request->tgl_mulai, $request->tgl_selesai]);
        }

        $peminjamans = $query->latest()->get();

        return view('admin.peminjaman.cetak_laporan', compact('peminjamans'));
    }

    /**
     * Cetak Bukti Peminjaman Per Transaksi.
     */
    public function cetakBukti($id)
    {
        $peminjaman = Peminjaman::with(['details.barang', 'details.ruangan'])->findOrFail($id);
        return view('admin.peminjaman.cetak_bukti', compact('peminjaman'));
    }
}