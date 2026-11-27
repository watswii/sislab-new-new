@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Section & Title -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-body">
                <i class="bi bi-box-seam text-primary me-2"></i>Data Peminjaman Barang
            </h4>
            <p class="text-body-secondary small mb-0">Kelola daftar transaksi peminjaman barang dan inventaris</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('peminjaman.cetakPdf') }}" target="_blank" class="btn btn-outline-danger rounded-3 px-3 shadow-sm">
                <i class="bi bi-file-earmark-pdf me-1"></i> Cetak Laporan
            </a>
            <a href="{{ route('peminjaman.create') }}" class="btn btn-primary rounded-3 px-4 shadow-sm">
                <i class="bi bi-plus-lg me-1"></i> Ajukan Peminjaman
            </a>
        </div>
    </div>

    <!-- Widget Ringkasan Card -->
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-lg-4">
            <div class="card border border-secondary-subtle rounded-4 shadow-sm p-3 bg-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-body-secondary small fw-medium">Total Peminjaman</span>
                        <h3 class="fw-bold text-primary mb-0 mt-1">{{ $totalPeminjaman ?? 0 }}</h3>
                    </div>
                    <div class="bg-primary-subtle text-primary p-3 rounded-4 fs-3">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="card border border-secondary-subtle rounded-4 shadow-sm p-3 bg-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-body-secondary small fw-medium">Sedang Dipinjam</span>
                        <h3 class="fw-bold text-warning mb-0 mt-1">{{ $totalSedangDipinjam ?? 0 }}</h3>
                    </div>
                    <div class="bg-warning-subtle text-warning p-3 rounded-4 fs-3">
                        <i class="bi bi-clock-history"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Container Utama Tabel -->
    <div class="card border border-secondary-subtle shadow-sm rounded-4 p-4 bg-body">
        <!-- Pencarian -->
        <div class="row mb-3">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-body border-secondary-subtle text-body-secondary">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" id="searchInput" class="form-control bg-body text-body border-secondary-subtle" placeholder="Cari peminjam, kode, atau status...">
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="peminjamanTable">
                <thead>
                    <tr class="border-bottom border-secondary-subtle">
                        <th class="py-3 text-body-secondary" width="12%">Kode</th>
                        <th class="py-3 text-body-secondary" width="18%">Nama Peminjam</th>
                        <th class="py-3 text-body-secondary" width="20%">Asal Ruangan</th>
                        <th class="py-3 text-body-secondary">Barang Dipinjam</th>
                        <th class="py-3 text-body-secondary" width="16%">Jadwal Pinjam</th>
                        <th class="py-3 text-center text-body-secondary" width="12%">Status</th>
                        <th class="py-3 text-center text-body-secondary" width="12%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamans as $item)
                        <tr>
                            <td>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 rounded-2 fw-bold">
                                    {{ $item->kode_peminjaman }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold text-body">{{ $item->nama_peminjam }}</div>
                                <div class="text-body-secondary small">{{ $item->instansi ?? '-' }}</div>
                            </td>
                            <td>
                                <ul class="list-unstyled mb-0 small">
                                    @foreach($item->details as $d)
                                        <li class="mb-1">
                                            <span class="badge border border-secondary-subtle text-body bg-body-tertiary">
                                                <i class="bi bi-door-open me-1 text-primary"></i>{{ $d->ruangan->nama_ruangan ?? $d->ruangan->nama ?? '-' }}
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td>
                                <ul class="mb-0 ps-3 small text-body-secondary">
                                    @foreach($item->details as $d)
                                        <li>
                                            <strong class="text-body">{{ $d->barang->nama_barang ?? $d->barang->nama ?? '-' }}</strong> 
                                            <span class="text-body-tertiary">({{ $d->jumlah }} Unit)</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="small">
                                <div><i class="bi bi-calendar-check text-success me-1"></i>{{ \Carbon\Carbon::parse($item->tgl_pinjam)->translatedFormat('d M Y') }}</div>
                                <div><i class="bi bi-calendar-x text-danger me-1"></i>{{ \Carbon\Carbon::parse($item->tgl_kembali_rencana)->translatedFormat('d M Y') }}</div>
                            </td>
                            <td class="text-center">
                                @if($item->status == 'Sedang Dipinjam')
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 rounded-2">Sedang Dipinjam</span>
                                @elseif($item->status == 'Dikembalikan' || $item->status == 'Selesai')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-2">Selesai</span>
                                @elseif($item->status == 'Bermasalah')
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-2">Bermasalah</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1 rounded-2">{{ $item->status }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <!-- Cetak Bukti -->
                                    <a href="{{ route('peminjaman.cetakBukti', $item->id) }}" target="_blank" class="btn btn-outline-secondary btn-sm rounded-2 px-2" title="Cetak Bukti">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                    
                                    <!-- Detail Modal -->
                                    <button type="button" class="btn btn-outline-info btn-sm rounded-2 px-2" data-bs-toggle="modal" data-bs-target="#detailModal{{ $item->id }}" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </button>

                                    <!-- Hapus -->
                                    <form action="{{ route('peminjaman.destroy', $item->id) }}" method="POST" id="delete-form-{{ $item->id }}" class="d-inline">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="button" class="btn btn-outline-danger btn-sm rounded-2 px-2" onclick="confirmDelete('{{ $item->id }}')" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-body-secondary">
                                <i class="bi bi-inbox fs-1 d-block mb-2 text-body-tertiary"></i>
                                Belum ada data peminjaman barang tersimpan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Detail Peminjaman -->
@foreach($peminjamans as $item)
    <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border border-secondary-subtle bg-body">
                <div class="modal-header border-bottom border-secondary-subtle py-3">
                    <h5 class="modal-title fw-bold text-body">
                        <i class="bi bi-info-circle text-primary me-2"></i>Detail Peminjaman Barang
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="p-3 border border-secondary-subtle rounded-3 bg-body-tertiary mb-3 small text-body">
                        <div class="row g-2">
                            <div class="col-6"><span class="fw-bold">Kode:</span> {{ $item->kode_peminjaman }}</div>
                            <div class="col-6"><span class="fw-bold">Status:</span> {{ $item->status }}</div>
                            <div class="col-6"><span class="fw-bold">Nama Peminjam:</span> {{ $item->nama_peminjam }}</div>
                            <div class="col-6"><span class="fw-bold">Instansi / Unit:</span> {{ $item->instansi ?? '-' }}</div>
                            <div class="col-6"><span class="fw-bold">Tgl Pinjam:</span> {{ \Carbon\Carbon::parse($item->tgl_pinjam)->translatedFormat('d F Y') }}</div>
                            <div class="col-6"><span class="fw-bold">Rencana Kembali:</span> {{ \Carbon\Carbon::parse($item->tgl_kembali_rencana)->translatedFormat('d F Y') }}</div>
                            <div class="col-12 mt-2"><span class="fw-bold">Keperluan / Keterangan:</span> <br>{{ $item->keperluan ?? '-' }}</div>
                        </div>
                    </div>

                    <h6 class="fw-bold text-body mb-2">Daftar Barang & Ruangan Dipinjam</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle small mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="8%" class="text-center">No</th>
                                    <th width="35%">Asal Ruangan</th>
                                    <th>Nama Barang</th>
                                    <th width="15%" class="text-center">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($item->details as $idx => $d)
                                    <tr>
                                        <td class="text-center">{{ $idx + 1 }}</td>
                                        <td>
                                            <span class="badge border border-secondary-subtle text-body bg-body-tertiary">
                                                {{ $d->ruangan->nama_ruangan ?? $d->ruangan->nama ?? '-' }}
                                            </span>
                                        </td>
                                        <td class="fw-semibold text-body">{{ $d->barang->nama_barang ?? $d->barang->nama ?? '-' }}</td>
                                        <td class="text-center fw-bold text-primary">{{ $d->jumlah }} Unit</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer border-top border-secondary-subtle">
                    <button type="button" class="btn btn-outline-secondary rounded-3 px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endforeach

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let searchValue = this.value.toLowerCase();
        let rows = document.querySelectorAll('#peminjamanTable tbody tr');
        rows.forEach(row => {
            let text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchValue) ? '' : 'none';
        });
    });

    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Data?',
            text: "Data peminjaman ini akan dihapus secara permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus',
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