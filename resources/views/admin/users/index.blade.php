@extends('layouts.app')

@section('content')
<div class="container-fluid px-3 py-2">
    <div class="card border shadow-sm rounded-4 p-4">
        <h5 class="fw-bold mb-3 text-body"><i class="bi bi-people me-2"></i>Kelola Akun Pengguna</h5>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <form action="{{ route('users.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control border" placeholder="Cari nama atau email..." style="min-width: 300px;">
                <button type="submit" class="btn btn-primary px-3">
                    <i class="bi bi-search me-1"></i> Cari
                </button>
            </form>

            <a href="{{ route('users.create') }}" class="btn btn-primary px-3 rounded-2 fw-medium shadow-sm">
                <i class="bi bi-person-plus me-1"></i> Tambah Akun Baru
            </a>
        </div>

        <div class="table-responsive">
            <table class="table align-middle text-nowrap mb-0">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Pengguna</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Role / Hak Akses</th>
                        <th width="180" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold text-body">{{ $item->name }}</td>
                            <td>{{ $item->email }}</td>
                            <td>{{ $item->no_hp ?? '-' }}</td>
                            <td>
                                @if($item->role === 'super_admin')
                                    <span class="badge bg-danger px-2 py-1">Super Admin</span>
                                @else
                                    <span class="badge bg-primary px-2 py-1">Admin</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('users.edit', $item->id) }}" class="btn btn-outline-warning btn-sm px-2">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>

                                    @if(auth()->id() !== $item->id)
                                        <button type="button" class="btn btn-outline-danger btn-sm px-2" onclick="confirmDelete({{ $item->id }})">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                        <form id="delete-form-{{ $item->id }}" action="{{ route('users.destroy', $item->id) }}" method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-secondary">Belum ada akun terdaftar.</td>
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
            title: 'Hapus Akun?',
            text: "Data akun ini akan dihapus secara permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endsection