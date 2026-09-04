@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Section -->
    <div class="row align-items-center mb-4">
        <div class="col-md-7">
            <h2 class="fw-bold text-body mb-1">
                <i class="bi bi-arrow-left-right text-primary me-2"></i>Transaksi Peminjaman
            </h2>
            <p class="text-body-secondary mb-0">Kelola peminjaman dan pengembalian sarana laboratorium</p>
        </div>
        <div class="col-md-5 text-end d-flex justify-content-end gap-2">
            <a href="{{ route('peminjaman.cetak-pdf') }}" class="btn btn-outline-danger rounded-3 px-3" target="_blank">
                <i class="bi bi-printer me-1"></i> Cetak Rekap
            </a>
            <a href="{{ route('peminjaman.create') }}" class="btn btn-primary rounded-3 px-4 shadow-sm">
                <i class="bi bi-plus-lg me-2"></i>Tambah Pinjaman
            </a>
        </div>
    </div>

    <!-- Main Card -->
    <div class="card border-0 shadow-sm rounded-4 p-4 bg-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="table-dark">
                        <th class="text-center py-3" style="border-top-left-radius: 12px;">No</th>
                        <th class="py-3">Kode</th>
                        <th class="py-3">Peminjam</th>
                        <th class="py-3">Barang</th>
                        <th class="text-center py-3">Jumlah</th>
                        <th class="py-3">Tgl Pinjam</th>
                        <th class="text-center py-3">Status</th>
                        <th class="text-center py-3" style="border-top-right-radius: 12px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamans as $index => $p)
                        <tr>
                            <td class="text-center fw-bold text-body-secondary">{{ $index + 1 }}</td>
                            <td><span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-3">{{ $p->kode_peminjaman }}</span></td>
                            <td class="fw-semibold text-body">{{ $p->nama_peminjam }}</td>
                            <td class="text-body-secondary">{{ $p->barang->nama_barang ?? $p->barang->nama ?? '-' }}</td>
                            <td class="text-center fw-bold text-body">{{ $p->jumlah }}</td>
                            <td class="text-body-secondary">{{ $p->tgl_pinjam }}</td>
                            <td class="text-center">
                                @if($p->status == 'Dipinjam' || $p->status == 'Disetujui')
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-2 rounded-3">Dipinjam</span>
                                @else
                                    <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle px-3 py-2 rounded-3">Selesai / Dikembalikan</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('peminjaman.cetak-bukti', $p->id) }}" target="_blank" class="btn btn-outline-secondary btn-sm rounded-3 px-3" title="Cetak Bukti">
                                        <i class="bi bi-printer me-1"></i> Bukti
                                    </a>

                                    @if($p->status == 'Dipinjam' || $p->status == 'Disetujui')
                                        <form action="{{ route('peminjaman.kembalikan', $p->id) }}" method="POST" class="d-inline" id="kembali-form-{{ $p->id }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="button" onclick="confirmKembali('{{ $p->id }}')" class="btn btn-outline-success btn-sm rounded-3 px-3">
                                                <i class="bi bi-box-arrow-in-down me-1"></i> Kembalikan
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-body-secondary">
                                <i class="bi bi-inbox fs-1 d-block mb-2 text-body-tertiary"></i>
                                Belum ada data peminjaman tersimpan.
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

    function confirmKembali(id) {
        Swal.fire({
            title: 'Proses Pengembalian?',
            text: "Barang akan ditandai sudah dikembalikan ke inventaris.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#198754',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Kembalikan!',
            cancelButtonText: 'Batal',
            customClass: { popup: 'rounded-4' }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('kembali-form-' + id).submit();
            }
        });
    }
</script>
@endsection