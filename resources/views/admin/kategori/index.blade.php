@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Section -->
    <div class="row align-items-center mb-4">
        <div class="col-md-7">
            <h2 class="fw-bold text-body mb-1">
                <i class="bi bi-tags text-primary me-2"></i>Kategori Barang
            </h2>
            <p class="text-body-secondary mb-0">Kelola kategori untuk pengelompokan inventaris</p>
        </div>
        <div class="col-md-5 text-end d-flex justify-content-end gap-2">
            <a href="{{ route('kategori.create') }}" class="btn btn-primary rounded-3 px-4 shadow-sm">
                <i class="bi bi-plus-lg me-2"></i>Tambah Kategori
            </a>
        </div>
    </div>

    <!-- Table Section -->
    <div class="card border-0 shadow-sm rounded-4 p-4 bg-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="table-dark">
                        <th class="text-center py-3" style="width: 10%; border-top-left-radius: 12px;">No</th>
                        <th class="py-3" style="width: 65%;">Nama Kategori</th>
                        <th class="text-center py-3" style="width: 25%; border-top-right-radius: 12px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategoris as $index => $item)
                        <tr>
                            <td class="text-center fw-bold text-body-secondary">{{ $index + 1 }}</td>
                            <td class="fw-semibold text-body">{{ $item->nama_kategori }}</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('kategori.edit', $item->id) }}" class="btn btn-outline-warning btn-sm rounded-3 px-3">
                                        <i class="bi bi-pencil-fill me-1"></i> Edit
                                    </a>
                                    
                                    <form action="{{ route('kategori.destroy', $item->id) }}" method="POST" id="delete-kategori-{{ $item->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDeleteKategori('{{ $item->id }}')" class="btn btn-outline-danger btn-sm rounded-3 px-3">
                                            <i class="bi bi-trash-fill me-1"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-5 text-body-secondary">
                                <i class="bi bi-inbox fs-1 d-block mb-2 text-body-tertiary"></i>
                                Belum ada data kategori tersimpan.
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

    function confirmDeleteKategori(id) {
        Swal.fire({
            title: 'Apakah kamu yakin?',
            text: "Kategori ini akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            customClass: { popup: 'rounded-4' }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-kategori-' + id).submit();
            }
        });
    }
</script>
@endsection