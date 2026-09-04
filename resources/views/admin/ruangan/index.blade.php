@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Section -->
    <div class="row align-items-center mb-4">
        <div class="col-md-7">
            <h2 class="fw-bold text-body mb-1">
                <i class="bi bi-door-open text-primary me-2"></i>Data Ruangan
            </h2>
            <p class="text-body-secondary mb-0">Kelola daftar laboratorium, lokasi, status, serta detail isi barang/komponen</p>
        </div>
        <div class="col-md-5 text-end d-flex justify-content-end gap-2">
            <a href="{{ route('ruangan.create') }}" class="btn btn-primary rounded-3 px-4 shadow-sm">
                <i class="bi bi-plus-lg me-2"></i>Tambah Ruangan
            </a>
        </div>
    </div>

    <!-- Main Card -->
    <div class="card border-0 shadow-sm rounded-4 p-4 bg-body">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="table-dark">
                        <th class="text-center py-3" style="width: 5%; border-top-left-radius: 12px;">No</th>
                        <th class="py-3" style="width: 30%;">Nama Ruangan</th>
                        <th class="py-3" style="width: 25%;">Lokasi</th>
                        <th class="text-center py-3" style="width: 15%;">Status</th>
                        <th class="text-center py-3" style="width: 25%; border-top-right-radius: 12px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ruangans as $index => $item)
                        <!-- Baris Data Utama Ruangan -->
                        <tr>
                            <td class="text-center fw-bold text-body-secondary">{{ $index + 1 }}</td>
                            <td class="fw-semibold text-body">{{ $item->nama_ruangan }}</td>
                            <td class="text-body-secondary">{{ $item->lokasi_ruangan ?? '-' }}</td>
                            <td class="text-center">
                                @if(isset($item->status) && $item->status == 'dipinjam')
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-2">
                                        <i class="bi bi-x-circle me-1"></i> Dipinjam
                                    </span>
                                @else
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2">
                                        <i class="bi bi-check-circle me-1"></i> Tersedia
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <!-- Tombol Toggle Detail (Expand Row) -->
                                    <button type="button" class="btn btn-outline-info btn-sm rounded-3 px-3" data-bs-toggle="collapse" data-bs-target="#detailRow{{ $item->id }}" aria-expanded="false">
                                        <i class="bi bi-eye-fill me-1"></i> Detail
                                    </button>

                                    <!-- Tombol Edit -->
                                    <a href="{{ route('ruangan.edit', $item->id) }}" class="btn btn-outline-warning btn-sm rounded-3 px-3">
                                        <i class="bi bi-pencil-fill me-1"></i> Edit
                                    </a>
                                    
                                    <!-- Tombol Hapus -->
                                    <form action="{{ route('ruangan.destroy', $item->id) }}" method="POST" id="delete-ruangan-{{ $item->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDeleteRuangan('{{ $item->id }}')" class="btn btn-outline-danger btn-sm rounded-3 px-3">
                                            <i class="bi bi-trash-fill me-1"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <!-- Baris Detail (Nongol / Collapse di bawahnya) -->
                        <tr>
                            <td colspan="5" class="p-0 border-0">
                                <div class="collapse" id="detailRow{{ $item->id }}">
                                    <div class="p-4 bg-light bg-opacity-50 border-bottom">
                                        <!-- Tabel Barang -->
                                        <div class="mb-4">
                                            <table class="table table-sm table-bordered bg-white mb-0 align-middle">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th class="text-center py-2" style="width: 10%;">No</th>
                                                        <th class="py-2" style="width: 65%;">Nama Barang</th>
                                                        <th class="text-center py-2" style="width: 25%;">Jumlah Unit</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($item->barangs as $bIndex => $b)
                                                        <tr>
                                                            <td class="text-center">{{ $bIndex + 1 }}</td>
                                                            <td>{{ $b->nama_barang }}</td>
                                                            <td class="text-center fw-bold">{{ $b->pivot->jumlah ?? 0 }}</td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="3" class="text-center text-muted small py-3">
                                                                Tidak ada barang di ruangan ini.
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- Tabel Komponen -->
                                        <div class="mb-3">
                                            <h6 class="fw-bold text-body mb-2 d-flex align-items-center">
                                                <i class="bi bi-cpu text-success me-2"></i> Daftar Komponen dalam Ruangan
                                            </h6>
                                            <table class="table table-sm table-bordered bg-white mb-0 align-middle">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th class="text-center py-2" style="width: 10%;">No</th>
                                                        <th class="py-2" style="width: 65%;">Nama Komponen</th>
                                                        <th class="text-center py-2" style="width: 25%;">Jumlah Unit</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($item->komponens as $kIndex => $k)
                                                        <tr>
                                                            <td class="text-center">{{ $kIndex + 1 }}</td>
                                                            <td>{{ $k->nama_komponen }}</td>
                                                            <td class="text-center fw-bold">{{ $k->pivot->jumlah ?? 0 }}</td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="3" class="text-center text-muted small py-3">
                                                                Tidak ada komponen di ruangan ini.
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- Tombol Tutup -->
                                        <div class="text-end mt-3">
                                            <button type="button" class="btn btn-secondary btn-sm rounded-3 px-3" data-bs-toggle="collapse" data-bs-target="#detailRow{{ $item->id }}">
                                                Tutup
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-body-secondary">
                                <i class="bi bi-inbox fs-1 d-block mb-2 text-body-tertiary"></i>
                                Belum ada data ruangan tersimpan.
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

    function confirmDeleteRuangan(id) {
        Swal.fire({
            title: 'Apakah kamu yakin?',
            text: "Data ruangan ini akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            customClass: { popup: 'rounded-4' }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-ruangan-' + id).submit();
            }
        });
    }
</script>
@endsection