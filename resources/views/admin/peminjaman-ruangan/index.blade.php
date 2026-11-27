@extends('layouts.app')

@section('content')
<div class="container-fluid px-3 py-2">
    <h5 class="fw-bold mb-3 text-body">Data Peminjaman Ruangan</h5>

    <!-- Card Ringkasan Statistik -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border border-primary border-opacity-25 shadow-sm rounded-4 p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h3 class="fw-bold text-primary mb-0">{{ $totalPeminjaman }}</h3>
                        <small class="text-secondary fw-medium">Total Peminjaman Ruangan</small>
                    </div>
                    <i class="bi bi-door-open text-primary fs-2"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Container Tabel Data -->
    <div class="card border shadow-sm rounded-3 p-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="input-group style-search style-input" style="max-width: 350px;">
                <span class="input-group-text border-end-0"><i class="bi bi-search text-secondary"></i></span>
                <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Cari peminjaman...">
            </div>
            
            <div class="d-flex gap-2">
                <a href="{{ route('peminjaman-ruangan.cetak') }}" class="btn btn-outline-danger px-3 rounded-2 fw-medium shadow-sm" target="_blank">
                    <i class="bi bi-printer me-1"></i> Cetak Laporan / PDF
                </a>
                
                <a href="{{ route('peminjaman-ruangan.create') }}" class="btn btn-primary px-3 rounded-2 fw-medium shadow-sm">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Peminjaman
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle text-nowrap mb-0" id="ruanganTable">
                <thead>
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th>Kode Peminjaman</th>
                        <th>Nama Peminjam</th>
                        <th>Instansi</th>
                        <th>Ruangan</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Selesai</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamans as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><span class="badge bg-primary px-2 py-1">{{ $item->kode_peminjaman }}</span></td>
                            <td class="fw-semibold text-body">{{ $item->nama_peminjam }}</td>
                            <td class="text-body-secondary">{{ $item->instansi ?? '-' }}</td>
                            <td>
                                <span class="badge border text-body bg-body-tertiary">
                                    <i class="bi bi-door-open me-1 text-primary"></i>{{ $item->ruangan->nama_ruangan ?? '-' }}
                                </span>
                            </td>
                            <!-- Tanggal Pinjam -->
                            <td class="small text-body-secondary">{{ \Carbon\Carbon::parse($item->tgl_pinjam)->translatedFormat('d M Y') }}</td>
                            <!-- Tanggal Selesai -->
                            <td class="small text-body-secondary">{{ \Carbon\Carbon::parse($item->tgl_selesai)->translatedFormat('d M Y') }}</td>

                            <!-- Status Badge Fix -->
                            <td>
                                @if(in_array($item->status, ['Sedang Dipakai', 'Sedang Dipinjam', 'Dipinjam']))
                                    <span class="badge bg-danger text-white px-2 py-1">{{ $item->status }}</span>
                                @elseif(in_array($item->status, ['Selesai', 'Disetujui']))
                                    <span class="badge bg-success px-2 py-1">{{ $item->status }}</span>
                                @elseif($item->status == 'Pending')
                                    <span class="badge bg-warning text-dark px-2 py-1">Pending</span>
                                @else
                                    <span class="badge bg-secondary px-2 py-1">{{ $item->status ?? '-' }}</span>
                                @endif
                            </td>

                            <td class="text-center">
                                <!-- Tombol Cetak Bukti -->
                                <a href="{{ route('peminjaman-ruangan.cetakBukti', $item->id) }}" class="btn btn-outline-info btn-sm rounded-2 me-1" target="_blank">
                                    <i class="bi bi-printer me-1"></i> Bukti
                                </a>

                                <!-- Tombol Edit -->
                                <a href="{{ route('peminjaman-ruangan.edit', $item->id) }}" class="btn btn-outline-warning btn-sm rounded-2 me-1">
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </a>

                                <!-- Tombol Hapus -->
                                <form action="{{ route('peminjaman-ruangan.destroy', $item->id) }}" method="POST" id="delete-form-{{ $item->id }}" class="d-inline">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="button" class="btn btn-outline-danger btn-sm rounded-2" onclick="confirmDelete('{{ $item->id }}')">
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-secondary">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Tidak ada data peminjaman ruangan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let searchValue = this.value.toLowerCase();
        let rows = document.querySelectorAll('#ruanganTable tbody tr');
        rows.forEach(row => {
            let text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchValue) ? '' : 'none';
        });
    });

    function confirmDelete(id) {
        let isDarkMode = document.documentElement.getAttribute('data-bs-theme') === 'dark' || document.body.classList.contains('dark-mode');

        Swal.fire({
            title: 'Hapus Data?',
            text: "Data peminjaman ruangan akan dihapus secara permanen!",
            icon: 'warning',
            background: isDarkMode ? '#212529' : '#ffffff',
            color: isDarkMode ? '#ffffff' : '#000000',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Hapus'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endsection