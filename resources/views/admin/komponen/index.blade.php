@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <ul class="nav nav-tabs border-0">
            <li class="nav-item">
                <a class="nav-link text-muted border-0" href="{{ route('barang.index') }}">Data Barang</a>
            </li>
            <li class="nav-item">
                <a class="nav-link active fw-bold text-dark border-0 border-bottom border-0 border-primary" href="{{ route('komponen.index') }}">Data Komponen</a>
            </li>
        </ul>
        <a href="{{ route('komponen.create') }}" class="btn btn-primary rounded-3 px-4 shadow-sm">
            <i class="bi bi-plus-lg me-2"></i>Tambah
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 p-3 bg-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="table-light border-bottom">
                        <th class="py-3 text-center" width="10%">No</th>
                        <th class="py-3">Nama Komponen</th>
                        <th class="text-center py-3" width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($komponens as $index => $k)
                        <tr>
                            <td class="text-center fw-bold text-body-secondary">{{ $index + 1 }}</td>
                            <td class="fw-semibold text-body">{{ $k->nama_komponen }}</td>
                            <td class="text-center">
                                <a href="{{ route('komponen.edit', $k->id) }}" class="btn btn-warning btn-sm text-white rounded-2 px-2">
                                    <i class="bi bi-pencil-square"></i> Ubah
                                </a>
                                <form action="{{ route('komponen.destroy', $k->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm rounded-2 px-2" onclick="return confirm('Hapus komponen ini?')">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted">Belum ada data komponen.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection