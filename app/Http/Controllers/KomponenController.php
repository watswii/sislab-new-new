<?php

namespace App\Http\Controllers;

use App\Models\Komponen;
use Illuminate\Http\Request;

class KomponenController extends Controller
{
    public function index()
    {
        $komponens = Komponen::all();
        return view('admin.komponen.index', compact('komponens'));
    }

    public function create()
    {
        return view('admin.komponen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_komponen' => 'required|string|max:255',
        ]);

        Komponen::create($request->all());

        return redirect()->route('komponen.index')->with('success', 'Komponen berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $komponen = Komponen::findOrFail($id);
        return view('admin.komponen.edit', compact('komponen'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_komponen' => 'required|string|max:255',
        ]);

        $komponen = Komponen::findOrFail($id);
        $komponen->update($request->all());

        return redirect()->route('komponen.index')->with('success', 'Komponen berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $komponen = Komponen::findOrFail($id);
        $komponen->delete();

        return redirect()->route('komponen.index')->with('success', 'Komponen berhasil dihapus!');
    }
}