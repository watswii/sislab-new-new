<?php

namespace App\Http\Controllers;

use App\Models\Ruangan;
use App\Models\Barang;
use App\Models\Komponen;
use Illuminate\Http\Request;

class RuanganController extends Controller
{
    public function index()
    {
        $ruangans = Ruangan::with(['barangs', 'komponens', 'barangRusaks'])->latest()->get();
        return view('admin.ruangan.index', compact('ruangans'));
    }

    public function create()
    {
        $barangs = Barang::all();
        $komponens = Komponen::all();

        return view('admin.ruangan.create', compact('barangs', 'komponens'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_ruangan' => 'required|string|max:255',
            'lokasi'       => 'nullable|string|max:255',
            'status'       => 'required|in:tersedia,dipinjam',
        ]);

        $latest = Ruangan::latest('id')->first();
        $nextId = $latest ? $latest->id + 1 : 1;
        $kodeRuangan = 'RGN-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);

        $ruangan = Ruangan::create([
            'kode_ruangan' => $kodeRuangan,
            'nama_ruangan' => $request->nama_ruangan,
            'lokasi'       => $request->lokasi,
            'status'       => $request->status ?? 'tersedia',
        ]);

        // Simpan pivot barang normal
        if ($request->has('barang_id')) {
            $syncBarang = [];
            foreach ($request->barang_id as $index => $barangId) {
                if ($barangId) {
                    $jumlah = $request->jumlah_barang[$index] ?? 1;
                    $syncBarang[$barangId] = ['jumlah' => $jumlah];
                }
            }
            $ruangan->barangs()->attach($syncBarang);
        }

        // Simpan pivot komponen
        if ($request->has('komponen_id')) {
            $syncKomponen = [];
            foreach ($request->komponen_id as $index => $komponenId) {
                if ($komponenId) {
                    $jumlah = $request->jumlah_komponen[$index] ?? 1;
                    $syncKomponen[$komponenId] = ['jumlah' => $jumlah];
                }
            }
            $ruangan->komponens()->attach($syncKomponen);
        }

        // Simpan relasi pivot barang rusak / mati
        if ($request->has('barang_rusak_id')) {
            $syncRusak = [];
            foreach ($request->barang_rusak_id as $index => $barangId) {
                if ($barangId) {
                    $jumlah = $request->jumlah_barang_rusak[$index] ?? 1;
                    $syncRusak[$barangId] = ['jumlah' => $jumlah];
                }
            }
            $ruangan->barangRusaks()->attach($syncRusak);
        }

        return redirect()->route('ruangan.index')->with('success', 'Data ruangan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $ruangan = Ruangan::with(['barangs', 'komponens', 'barangRusaks'])->findOrFail($id);
        $barangs = Barang::all();
        $komponens = Komponen::all();

        return view('admin.ruangan.edit', compact('ruangan', 'barangs', 'komponens'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_ruangan' => 'required|string|max:20|unique:ruangans,kode_ruangan,' . $id,
            'nama_ruangan' => 'required|string|max:255',
            'lokasi'       => 'nullable|string|max:255',
            'status'       => 'required|in:tersedia,dipinjam',
        ]);

        $ruangan = Ruangan::findOrFail($id);
        $ruangan->update([
            'kode_ruangan' => $request->kode_ruangan,
            'nama_ruangan' => $request->nama_ruangan,
            'lokasi'       => $request->lokasi,
            'status'       => $request->status,
        ]);

        // Sync relasi pivot barang normal
        $syncBarang = [];
        if ($request->has('barang_id')) {
            foreach ($request->barang_id as $index => $barangId) {
                if ($barangId) {
                    $jumlah = $request->jumlah_barang[$index] ?? 1;
                    $syncBarang[$barangId] = ['jumlah' => $jumlah];
                }
            }
        }
        $ruangan->barangs()->sync($syncBarang);

        // Sync relasi pivot komponen
        $syncKomponen = [];
        if ($request->has('komponen_id')) {
            foreach ($request->komponen_id as $index => $komponenId) {
                if ($komponenId) {
                    $jumlah = $request->jumlah_komponen[$index] ?? 1;
                    $syncKomponen[$komponenId] = ['jumlah' => $jumlah];
                }
            }
        }
        $ruangan->komponens()->sync($syncKomponen);

        // Sync relasi pivot barang rusak / mati
        $syncRusak = [];
        if ($request->has('barang_rusak_id')) {
            foreach ($request->barang_rusak_id as $index => $barangId) {
                if ($barangId) {
                    $jumlah = $request->jumlah_barang_rusak[$index] ?? 1;
                    $syncRusak[$barangId] = ['jumlah' => $jumlah];
                }
            }
        }
        $ruangan->barangRusaks()->sync($syncRusak);

        return redirect()->route('ruangan.index')->with('success', 'Data ruangan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $ruangan = Ruangan::findOrFail($id);
        $ruangan->delete();

        return redirect()->route('ruangan.index')->with('success', 'Data ruangan berhasil dihapus!');
    }
}