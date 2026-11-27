@extends('layouts.app')

@section('content')
<div class="container-fluid px-3 py-2">
    <div class="card border shadow-sm rounded-4 p-4">
        <h5 class="fw-bold mb-3 text-body">Data Pengembalian Barang</h5>

        <!-- Baris Pencarian & Tombol Tambah -->
      <div class="d-flex justify-content-between align-items-center mb-4">
    <form action="{{ route('pengembalian-barang.index') }}" method="GET" class="d-flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control border" placeholder="Cari kode peminjaman atau nama peminjam..." style="min-width: 320px;">
        <button type="submit" class="btn btn-primary px-3">
            <i class="bi bi-search me-1"></i> Cari
        </button>
    </form>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.pengembalian-barang.cetak') }}" class="btn btn-outline-danger px-3 rounded-2 fw-medium shadow-sm" target="_blank">
            <i class="bi bi-printer me-1"></i> Cetak Laporan
        </a>
        <a href="{{ route('pengembalian-barang.create') }}" class="btn btn-primary px-3 rounded-2 fw-medium shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Pengembalian
        </a>
    </div>
</div>

        <!-- Tabel Data -->
        <div class="table-responsive">
            <table class="table align-middle text-nowrap mb-0">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Kode Peminjaman</th>
                        <th>Nama Peminjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Kondisi</th>
                        <th width="180" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengembalians as $idx => $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><span class="badge bg-primary px-2 py-1">{{ $item->kode_peminjaman }}</span></td>
                            <td>
                                <div class="fw-semibold text-body">{{ $item->nama_peminjam }}</div>
                            </td>
                            <td class="small text-body-secondary">{{ \Carbon\Carbon::parse($item->tgl_kembali)->translatedFormat('d M Y') }}</td>
                            <td>
                                @if($item->kondisi == 'Rusak' || $item->kondisi == 'Hilang')
                                    <span class="badge bg-warning text-dark px-2 py-1"><i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $item->kondisi }}</span>
                                @else
                                    <span class="badge bg-success px-2 py-1">Baik</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <button type="button" class="btn btn-outline-info btn-sm px-2" data-bs-toggle="modal" data-bs-target="#detailModal{{ $item->id }}">
                                        <i class="bi bi-eye"></i> Detail
                                    </button>
                                    <a href="{{ route('pengembalian-barang.edit', $item->id) }}" class="btn btn-outline-warning btn-sm px-2">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <button type="button" class="btn btn-outline-danger btn-sm px-2" onclick="confirmDelete({{ $item->id }})">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                    <form id="delete-form-{{ $item->id }}" action="{{ route('pengembalian-barang.destroy', $item->id) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-secondary">Belum ada data pengembalian barang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Detail -->
@foreach($pengembalians as $item)
    <div class="modal fade" id="detailModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0">
                <div class="modal-header bg-primary text-white rounded-top-4 py-2">
                    <h6 class="modal-title fw-bold"><i class="bi bi-info-circle me-1"></i> Detail Pengembalian Barang</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="p-3 border rounded-3 bg-body-tertiary mb-4 small">
                        <div class="row g-2">
                            <div class="col-6"><span class="fw-bold">Kode Peminjaman:</span> <span class="text-primary">{{ $item->kode_peminjaman }}</span></div>
                            <div class="col-6"><span class="fw-bold">Tanggal Pinjam:</span> {{ \Carbon\Carbon::parse($item->tgl_pinjam)->translatedFormat('d M Y') }}</div>
                            <div class="col-6"><span class="fw-bold">Nama Peminjam:</span> {{ $item->nama_peminjam }}</div>
                            <div class="col-6"><span class="fw-bold">Tanggal Dikembalikan:</span> {{ \Carbon\Carbon::parse($item->tgl_kembali)->translatedFormat('d M Y') }}</div>
                            <div class="col-6"><span class="fw-bold">Kondisi:</span> <span class="badge bg-warning text-dark">{{ $item->kondisi }}</span></div>
                            <div class="col-6"><span class="fw-bold">Status:</span> <span class="badge bg-info text-white">{{ $item->status_keterlambatan }}</span></div>
                        </div>
                    </div>

                    <h6 class="fw-bold text-body mb-2"><i class="bi bi-box-seam me-1"></i> Barang yang Dikembalikan</h6>
                    <div class="border rounded-3 p-3 mb-4 small">
                        @if(isset($item->peminjaman->details) && count($item->peminjaman->details) > 0)
                            <table class="table align-middle text-center mb-0">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Barang</th>
                                        <th>Ruangan</th>
                                        <th>Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($item->peminjaman->details as $d)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td class="text-start fw-semibold">{{ $d->barang->nama_barang ?? '-' }}</td>
                                            <td class="text-start">{{ $d->ruangan->nama_ruangan ?? '-' }}</td>
                                            <td><span class="badge bg-primary px-2 py-1">{{ $d->jumlah }} Unit</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="text-center py-2 text-secondary">Tidak ada detail barang</div>
                        @endif
                    </div>

                    <div class="border rounded-3 p-3 bg-body-tertiary small">
                        <strong class="text-warning"><i class="bi bi-sticky me-1"></i> Catatan:</strong>
                        <p class="mb-0 text-body-secondary mt-1">{{ $item->catatan ?? 'Tidak ada catatan.' }}</p>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-secondary rounded-2 btn-sm px-3" data-bs-dismiss="modal">Tutup</button>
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
            text: "Data pengembalian akan dihapus dan stok barang akan direvert!",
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