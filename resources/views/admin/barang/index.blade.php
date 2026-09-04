@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Nav Sub Tab -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <ul class="nav nav-tabs border-0">
            <li class="nav-item">
                <a class="nav-link active fw-bold text-dark border-0 border-bottom border-2 border-primary" href="{{ route('barang.index') }}">Data Barang</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-muted border-0" href="{{ route('komponen.index') }}">Data Komponen</a>
            </li>
        </ul>
        <a href="{{ route('barang.create') }}" class="btn btn-primary rounded-3 px-4 shadow-sm">
            <i class="bi bi-plus-lg me-2"></i>Tambah
        </a>
    </div>

    <!-- Filter Search -->
    <div class="row mb-3">
        <div class="col-md-4">
            <div class="input-group">
                <span class="input-group-text bg-body border-secondary-subtle"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control bg-body border-secondary-subtle" placeholder="Cari Barang...">
            </div>
        </div>
    </div>

    <!-- Table Barang -->
    <div class="card border-0 shadow-sm rounded-4 p-3 bg-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="table-light border-bottom">
                        <th class="py-3 text-center" width="5%">No</th>
                        <th class="py-3">Nama Barang</th>
                        <th class="py-3">Kategori</th>
                        <th class="py-3">Merk</th>
                        <th class="py-3">Denda Ringan</th>
                        <th class="py-3">Denda Berat</th>
                        <th class="text-center py-3" width="15%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangs as $index => $item)
                        <tr>
                            <td class="text-center fw-bold text-body-secondary">{{ $index + 1 }}</td>
                            <td class="fw-semibold text-body">{{ $item->nama_barang }}</td>
                            <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                            <td>{{ $item->merk ?? '-' }}</td>
                            <td>Rp. {{ number_format($item->denda_ringan ?? 0, 0, ',', '.') }}</td>
                            <td>Rp. {{ number_format($item->denda_berat ?? 0, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('barang.edit', $item->id) }}" class="btn btn-warning btn-sm text-white rounded-2 px-2">
                                        <i class="bi bi-pencil-square"></i> Ubah
                                    </a>
                                    <form action="{{ route('barang.destroy', $item->id) }}" method="POST" id="delete-form-{{ $item->id }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete('{{ $item->id }}')" class="btn btn-danger btn-sm rounded-2 px-2">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada data barang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus data ini?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endsection