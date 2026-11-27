@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Nav Sub Tab -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <ul class="nav nav-tabs border-0">
            <li class="nav-item">
                <a class="nav-link active fw-bold text-body border-0 border-bottom border-2 border-primary" href="{{ route('barang.index') }}">Data Barang</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-body-secondary border-0" href="{{ route('komponen.index') }}">Data Komponen</a>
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
                <span class="input-group-text bg-body border-secondary-subtle text-body-secondary"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control bg-body text-body border-secondary-subtle" placeholder="Cari Barang...">
            </div>
        </div>
    </div>

    <!-- Table Barang -->
    <div class="card border border-secondary-subtle shadow-sm rounded-4 p-3 bg-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="border-bottom border-secondary-subtle">
                        <th class="py-3 text-center text-body-secondary" width="5%">No</th>
                        <th class="py-3 text-body-secondary">Nama Barang</th>
                        <th class="py-3 text-body-secondary">Kategori</th>
                        <th class="py-3 text-body-secondary">Merk</th>
                        <th class="py-3 text-center text-body-secondary" width="10%">Stok</th>
                        <th class="py-3 text-body-secondary">Spesifikasi</th>
                        <th class="text-center py-3 text-body-secondary" width="15%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangs as $index => $item)
                        <tr>
                            <td class="text-center fw-bold text-body-secondary">{{ $index + 1 }}</td>
                            <td class="fw-semibold text-body">{{ $item->nama_barang }}</td>
                            <td class="text-body">{{ $item->kategori->nama_kategori ?? '-' }}</td>
                            <td class="text-body">{{ $item->merk ?? '-' }}</td>
                            <td class="text-center">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 rounded-2">
                                    {{ $item->stok ?? 0 }} Unit
                                </span>
                            </td>
                            <td class="text-body small">{{ $item->spesifikasi ?? '-' }}</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('barang.edit', $item->id) }}" class="btn btn-outline-warning btn-sm rounded-2 px-2">
                                        <i class="bi bi-pencil-fill me-1"></i> Edit
                                    </a>
                                    <form action="{{ route('barang.destroy', $item->id) }}" method="POST" id="delete-form-{{ $item->id }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete('{{ $item->id }}')" class="btn btn-outline-danger btn-sm rounded-2 px-2">
                                            <i class="bi bi-trash-fill me-1"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-body-secondary">Belum ada data barang.</td>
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
            cancelButtonText: 'Batal',
            customClass: { popup: 'rounded-4' }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endsection