@extends('layouts.app')

@section('content')
<div class="container-fluid px-3 py-2">
    <!-- Wrapper Card Utama -->
    <div class="card border-0 shadow-sm rounded-3 p-4 bg-body">
        <h5 class="fw-bold mb-3 text-body">Data Maintenance Ruangan</h5>

        <!-- Form Pencarian & Tombol Tambah -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <form action="{{ route('maintenance-ruangan.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control bg-body-tertiary border-secondary-subtle" placeholder="Cari nama ruangan atau perawatan..." style="min-width: 350px;">
                <button type="submit" class="btn btn-primary px-3">
                    <i class="bi bi-search me-1"></i> Cari
                </button>
            </form>
            <a href="{{ route('maintenance-ruangan.create') }}" class="btn btn-primary px-3 rounded-2 fw-medium shadow-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Maintenance
            </a>
        </div>

        <!-- Tabel Data -->
        <div class="table-responsive">
            <table class="table align-middle text-nowrap mb-0">
                <thead class="border-bottom border-secondary-subtle">
                    <tr>
                        <th width="50" class="text-body-secondary">No</th>
                        <th class="text-body-secondary">Ruangan</th>
                        <th class="text-body-secondary">Tanggal Maintenance</th>
                        <th class="text-body-secondary">Jenis Perawatan</th>
                        <th class="text-body-secondary">Bukti Foto</th>
                        <th class="text-body-secondary">Status</th>
                        <th width="160" class="text-body-secondary">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($maintenances as $item)
                        <tr class="border-bottom border-secondary-subtle">
                            <td class="text-body">{{ $loop->iteration }}</td>
                            <td class="fw-bold text-body">{{ $item->ruangan->nama_ruangan ?? '-' }}</td>
                            <td class="text-body">{{ \Carbon\Carbon::parse($item->tgl_maintenance)->translatedFormat('d M Y') }}</td>
                            <td class="text-body">{{ $item->jenis_perawatan }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    @if($item->foto_sebelum)
                                        <a href="{{ asset('storage/' . $item->foto_sebelum) }}" target="_blank" class="badge bg-secondary text-decoration-none">
                                            <i class="bi bi-image me-1"></i>Sebelum
                                        </a>
                                    @endif
                                    @if($item->foto_sesudah)
                                        <a href="{{ asset('storage/' . $item->foto_sesudah) }}" target="_blank" class="badge bg-success text-decoration-none">
                                            <i class="bi bi-image me-1"></i>Sesudah
                                        </a>
                                    @endif
                                    @if(!$item->foto_sebelum && !$item->foto_sesudah)
                                        <span class="text-body-secondary small">-</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($item->status == 'Selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @else
                                    <span class="badge bg-warning text-dark">Dalam Proses</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('maintenance-ruangan.edit', $item->id) }}" class="btn btn-warning btn-sm px-2 text-dark">
                                        <i class="bi bi-pencil me-1"></i> Edit
                                    </a>
                                    <button type="button" class="btn btn-danger btn-sm px-2" onclick="confirmDelete({{ $item->id }})">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </div>
                                <form id="delete-form-{{ $item->id }}" action="{{ route('maintenance-ruangan.destroy', $item->id) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-body-secondary">Belum ada data maintenance ruangan.</td>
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
            title: 'Hapus Data?',
            text: "Data maintenance ini akan dihapus!",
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