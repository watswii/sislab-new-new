@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Transaksi Peminjaman Ruangan</h3>
            <p class="text-muted mb-0">Kelola peminjaman dan penggunaan ruang laboratorium</p>
        </div>
        <a href="{{ route('peminjaman-ruangan.create') }}" class="btn btn-primary rounded-pill px-4">
            + Tambah Pinjam Ruangan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Kode</th>
                            <th>Peminjam</th>
                            <th>Ruangan</th>
                            <th>Rentang Tanggal</th>
                            <th>Waktu</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjamans as $index => $p)
                        <tr>
                            <td class="ps-4">{{ $index + 1 }}</td>
                            <td><span class="badge bg-light text-primary border">{{ $p->kode_peminjaman }}</span></td>
                            <td class="fw-bold">{{ $p->user->name ?? '-' }}</td>
                            <td>{{ $p->ruangan->nama_ruangan ?? '-' }}</td>
                            <td>{{ $p->tgl_pinjam }} s/d {{ $p->tgl_selesai ?? $p->tgl_pinjam }}</td>
                            <td><small class="text-muted">{{ $p->jam_mulai }} - {{ $p->jam_selesai }}</small></td>
                            <td>
                                @if($p->status == 'Selesai')
                                    <span class="badge bg-secondary px-3 py-2 rounded-pill">Selesai</span>
                                @else
                                    <span class="badge bg-success px-3 py-2 rounded-pill">Dipinjam</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                @if($p->status == 'Dipinjam')
                                    <form action="{{ route('peminjaman-ruangan.selesai', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tandai peminjaman ruangan ini sebagai selesai?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-success">
                                            Selesai
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada data peminjaman ruangan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection