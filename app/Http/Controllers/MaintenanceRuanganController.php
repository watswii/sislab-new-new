<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRuangan;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MaintenanceRuanganController extends Controller
{
    public function index(Request $request)
    {
        $query = MaintenanceRuangan::with('ruangan');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('ruangan', function($q) use ($search) {
                $q->where('nama_ruangan', 'like', "%{$search}%");
            })->orWhere('jenis_perawatan', 'like', "%{$search}%");
        }

        $maintenances = $query->latest()->get();

        return view('admin.maintenance-ruangan.index', compact('maintenances'));
    }

    public function create()
    {
        $ruangans = Ruangan::all();
        return view('admin.maintenance-ruangan.create', compact('ruangans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ruangan_id'      => 'required',
            'tgl_maintenance' => 'required|date',
            'jenis_perawatan' => 'required|string',
            'foto_sebelum'    => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'foto_sesudah'    => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $fotoSebelumPath = null;
        if ($request->hasFile('foto_sebelum')) {
            $fotoSebelumPath = $request->file('foto_sebelum')->store('maintenance', 'public');
        }

        $fotoSesudahPath = null;
        if ($request->hasFile('foto_sesudah')) {
            $fotoSesudahPath = $request->file('foto_sesudah')->store('maintenance', 'public');
        }

        MaintenanceRuangan::create([
            'ruangan_id'      => $request->ruangan_id,
            'tgl_maintenance' => $request->tgl_maintenance,
            'jenis_perawatan' => $request->jenis_perawatan,
            'status'          => $request->status ?? 'Proses',
            'foto_sebelum'    => $fotoSebelumPath,
            'foto_sesudah'    => $fotoSesudahPath,
            'catatan'         => $request->catatan,
        ]);

        return redirect()->route('maintenance-ruangan.index')->with('success', 'Data maintenance berhasil disimpan!');
    }

    public function edit($id)
    {
        $maintenance = MaintenanceRuangan::findOrFail($id);
        $ruangans = Ruangan::all();
        return view('admin.maintenance-ruangan.edit', compact('maintenance', 'ruangans'));
    }

    public function update(Request $request, $id)
    {
        $maintenance = MaintenanceRuangan::findOrFail($id);

        $request->validate([
            'ruangan_id'      => 'required',
            'tgl_maintenance' => 'required|date',
            'jenis_perawatan' => 'required|string',
            'status'          => 'required|string',
            'foto_sebelum'    => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'foto_sesudah'    => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'ruangan_id'      => $request->ruangan_id,
            'tgl_maintenance' => $request->tgl_maintenance,
            'jenis_perawatan' => $request->jenis_perawatan,
            'status'          => $request->status,
            'catatan'         => $request->catatan,
        ];

        if ($request->hasFile('foto_sebelum')) {
            if ($maintenance->foto_sebelum) {
                Storage::disk('public')->delete($maintenance->foto_sebelum);
            }
            $data['foto_sebelum'] = $request->file('foto_sebelum')->store('maintenance', 'public');
        }

        if ($request->hasFile('foto_sesudah')) {
            if ($maintenance->foto_sesudah) {
                Storage::disk('public')->delete($maintenance->foto_sesudah);
            }
            $data['foto_sesudah'] = $request->file('foto_sesudah')->store('maintenance', 'public');
        }

        $maintenance->update($data);

        return redirect()->route('maintenance-ruangan.index')->with('success', 'Data maintenance berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $maintenance = MaintenanceRuangan::findOrFail($id);

        if ($maintenance->foto_sebelum) {
            Storage::disk('public')->delete($maintenance->foto_sebelum);
        }
        if ($maintenance->foto_sesudah) {
            Storage::disk('public')->delete($maintenance->foto_sesudah);
        }

        $maintenance->delete();

        return redirect()->route('maintenance-ruangan.index')->with('success', 'Data maintenance berhasil dihapus!');
    }
}