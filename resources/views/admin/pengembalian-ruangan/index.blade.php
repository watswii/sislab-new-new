@extends('layouts.app')

@section('content')
<div class="container-fluid px-3 py-2">
    <div class="card border shadow-sm rounded-4 p-4">
        <h5 class="fw-bold mb-3 text-body">Data Pengembalian Ruangan</h5>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <!-- Form Pencarian -->
            <form action="{{ route('pengembalian-ruangan.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control border" placeholder="Cari kode atau nama peminjam..." style="min-width: 320px;">
                <button type="submit" class="btn btn-primary px-3">
                    <i class="bi bi-search me-1"></i> Cari
                </button>
            </form>

            <div class="d-flex gap-2">
                <!-- Tombol Cetak Laporan -->
                <a href="{{ route('pengembalian-ruangan.cetak') }}" class="btn btn-outline-danger px-3 rounded-2 fw-medium shadow-sm" target="_blank">
                    <i class="bi bi-printer me-1"></i> Cetak Laporan
                </a>
                <!-- Tombol Pengembalian Baru -->
                <a href="{{ route('pengembalian-ruangan.create') }}" class="btn btn-primary px-3 rounded-2 fw-medium shadow-sm">
                    <i class="bi bi-plus-lg me-1"></i> Pengembalian Ruangan Baru
                </a>
            </div>
        </div>

        <!-- Tabel Data Pengembalian -->
        <div class="table-responsive">
            <table class="table align-middle text-nowrap mb-0">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Kode</th>
                        <th>Nama Peminjam</th>
                        <th>Ruangan</th>
                        <th>Tanggal Pengembalian</th>
                        <th>Kondisi Ruangan</th>
                        <th width="220" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengembalians as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><span class="badge bg-primary px-2 py-1">{{ $item->kode_peminjaman }}</span></td>
                            <td class="fw-semibold text-body">{{ $item->nama_peminjam }}</td>
                            <td><span class="badge bg-success bg-opacity-10 text-success fw-bold px-2 py-1">{{ $item->peminjamanRuangan->ruangan->nama_ruangan ?? '-' }}</span></td>
                            <td class="small text-body-secondary">{{ \Carbon\Carbon::parse($item->tgl_kembali)->translatedFormat('d M Y') }}</td>
                            <td>
                                @if($item->kondisi_ruangan == 'Ada Kerusakan Fasilitas' || $item->kondisi_ruangan == 'Kotor')
                                    <span class="badge bg-warning text-dark px-2 py-1">{{ $item->kondisi_ruangan }}</span>
                                @else
                                    <span class="badge bg-success px-2 py-1">Bersih & Baik</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <!-- Tombol Detail -->
                                    <button type="button" class="btn btn-outline-info btn-sm px-2" data-bs-toggle="modal" data-bs-target="#detailModal{{ $item->id }}">
                                        <i class="bi bi-eye"></i> Detail
                                    </button>

                                    <!-- Tombol Edit -->
                                    <a href="{{ route('pengembalian-ruangan.edit', $item->id) }}" class="btn btn-outline-warning btn-sm px-2">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>

                                    <!-- Tombol Hapus -->
                                    <button type="button" class="btn btn-outline-danger btn-sm px-2" onclick="confirmDelete({{ $item->id }})">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                    
                                    <form id="delete-form-{{ $item->id }}" action="{{ route('pengembalian-ruangan.destroy', $item->id) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-secondary">Belum ada data pengembalian ruangan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Detail Loop -->
@foreach($pengembalians as $item)
    <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1" aria-labelledby="detailModalLabel{{ $item->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-bottom px-4">
                    <h5 class="modal-title fw-bold text-primary" id="detailModalLabel{{ $item->id }}">
                        <i class="bi bi-info-circle me-2"></i>Detail Pengembalian Ruangan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 bg-body-tertiary rounded-3 border">
                                <span class="d-block text-secondary small fw-semibold">Kode Peminjaman</span>
                                <span class="badge bg-primary fs-6 mt-1">{{ $item->kode_peminjaman }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-body-tertiary rounded-3 border">
                                <span class="d-block text-secondary small fw-semibold">Nama Peminjam</span>
                                <span class="fw-bold text-body mt-1 d-block">{{ $item->nama_peminjam }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-body-tertiary rounded-3 border">
                                <span class="d-block text-secondary small fw-semibold">Ruangan</span>
                                <span class="fw-bold text-success mt-1 d-block">{{ $item->peminjamanRuangan->ruangan->nama_ruangan ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-body-tertiary rounded-3 border">
                                <span class="d-block text-secondary small fw-semibold">Tanggal Pinjam</span>
                                <span class="fw-medium text-body mt-1 d-block">{{ \Carbon\Carbon::parse($item->tgl_pinjam)->translatedFormat('d M Y') }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-body-tertiary rounded-3 border">
                                <span class="d-block text-secondary small fw-semibold">Rencana Kembali</span>
                                <span class="fw-medium text-body mt-1 d-block">{{ \Carbon\Carbon::parse($item->tgl_kembali_rencana)->translatedFormat('d M Y') }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-body-tertiary rounded-3 border">
                                <span class="d-block text-secondary small fw-semibold">Tanggal Dikembalikan</span>
                                <span class="fw-bold text-primary mt-1 d-block">{{ \Carbon\Carbon::parse($item->tgl_kembali)->translatedFormat('d M Y') }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-body-tertiary rounded-3 border">
                                <span class="d-block text-secondary small fw-semibold">Kondisi Ruangan</span>
                                @if($item->kondisi_ruangan == 'Ada Kerusakan Fasilitas' || $item->kondisi_ruangan == 'Kotor')
                                    <span class="badge bg-warning text-dark px-2 py-1 mt-1">{{ $item->kondisi_ruangan }}</span>
                                @else
                                    <span class="badge bg-success px-2 py-1 mt-1">Bersih & Baik</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-body-tertiary rounded-3 border">
                                <span class="d-block text-secondary small fw-semibold">Status Keterlambatan</span>
                                @if($item->status_keterlambatan == 'Terlambat')
                                    <span class="badge bg-danger px-2 py-1 mt-1">Terlambat</span>
                                @else
                                    <span class="badge bg-info text-dark px-2 py-1 mt-1">Tepat Waktu</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="p-3 bg-body-tertiary rounded-3 border">
                                <span class="d-block text-secondary small fw-semibold">Catatan / Keterangan</span>
                                <p class="mb-0 mt-1 small text-body">{{ $item->catatan ?? 'Tidak ada catatan.' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top px-4">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endforeach

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(id) {
        let isDarkMode = document.documentElement.getAttribute('data-bs-theme') === 'dark' || document.body.classList.contains('dark-mode');

        Swal.fire({
            title: 'Hapus Data?',
            text: "Data pengembalian ruangan ini akan dihapus dan status ruangan akan dikembalikan!",
            icon: 'warning',
            background: isDarkMode ? '#212529' : '#ffffff',
            color: isDarkMode ? '#ffffff' : '#000000',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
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