@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Nav Sub Tab -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <ul class="nav nav-tabs border-0">
            <li class="nav-item">
                <a class="nav-link text-body-secondary border-0" href="{{ route('barang.index') }}">Data Barang</a>
            </li>
            <li class="nav-item">
                <a class="nav-link active fw-bold text-body border-0 border-bottom border-2 border-primary" href="{{ route('komponen.index') }}">Data Komponen</a>
            </li>
        </ul>
        <a href="{{ route('komponen.create') }}" class="btn btn-primary rounded-3 px-4 shadow-sm">
            <i class="bi bi-plus-lg me-2"></i>Tambah Komponen
        </a>
    </div>

    <!-- Table Section -->
    <div class="card border border-secondary-subtle shadow-sm rounded-4 p-4 bg-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="border-bottom border-secondary-subtle">
                        <th class="py-3 text-center text-body-secondary" width="10%">No</th>
                        <th class="py-3 text-body-secondary">Nama Komponen</th>
                        <th class="text-center py-3 text-body-secondary" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($komponens as $index => $k)
                        <tr>
                            <td class="text-center fw-bold text-body-secondary">{{ $index + 1 }}</td>
                            <td class="fw-semibold text-body">{{ $k->nama_komponen }}</td>
                            <td class="text-center">
                                <form action="{{ route('komponen.destroy', $k->id) }}" method="POST" id="delete-komponen-{{ $k->id }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDeleteKomponen('{{ $k->id }}')" class="btn btn-outline-danger btn-sm rounded-3 px-3">
                                        <i class="bi bi-trash-fill me-1"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-5 text-body-secondary">
                                <i class="bi bi-inbox fs-1 d-block mb-2 text-body-tertiary"></i>
                                Belum ada data komponen tersimpan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- SweetAlert Script -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 2000,
            customClass: { popup: 'rounded-4' }
        });
    @endif

    function confirmDeleteKomponen(id) {
        Swal.fire({
            title: 'Apakah kamu yakin?',
            text: "Komponen ini akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            customClass: { popup: 'rounded-4' }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-komponen-' + id).submit();
            }
        });
    }
</script>
@endsection