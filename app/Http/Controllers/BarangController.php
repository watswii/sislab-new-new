<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        // Eager load relasi kategori dan ruangans untuk kalkulasi stok otomatis
        $barangs = Barang::with(['kategori', 'ruangans'])->latest()->get();
        return view('admin.barang.index', compact('barangs'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        
        $latest = Barang::latest()->first();
        $nextId = $latest ? $latest->id + 1 : 1;
        $autoKode = 'BRG-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        return view('admin.barang.create', compact('kategoris', 'autoKode'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang'  => 'required|unique:barangs,kode_barang',
            'nama_barang'  => 'required|string|max:255',
            'kategori_id'  => 'required|exists:kategoris,id',
            'merk'         => 'nullable|string|max:255',
            'spesifikasi'  => 'nullable|string',
        ]);

        Barang::create($request->all());

        return redirect()->route('barang.index')->with('success', 'Barang baru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $barang = Barang::with('ruangans')->findOrFail($id);
        $kategoris = Kategori::all();
        return view('admin.barang.edit', compact('barang', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'nama_barang'  => 'required|string|max:255',
            'kategori_id'  => 'required|exists:kategoris,id',
            'merk'         => 'nullable|string|max:255',
            'spesifikasi'  => 'nullable|string',
        ]);

        $barang->update($request->all());

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus!');
    }
}