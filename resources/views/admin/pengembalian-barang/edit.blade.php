@extends('layouts.app')

@section('content')
<div class="container-fluid px-3 py-2 d-flex justify-content-center">
    <div class="card border shadow-sm rounded-4 p-4 w-100" style="max-width: 900px;">
        <h5 class="fw-bold mb-4 text-primary">
            <i class="bi bi-pencil-square me-2"></i>Edit Pengembalian Barang
        </h5>

        <form action="{{ route('pengembalian-barang.update', $pengembalian->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Informasi Peminjaman -->
            <div class="p-3 border rounded-3 bg-body-tertiary mb-4">
                <h6 class="fw-bold text-primary mb-3">
                    <i class="bi bi-info-circle me-1"></i> Informasi Peminjaman
                </h6>
                <div class="row g-2 small">
                    <div class="col-md-6">
                        <span class="fw-bold">Kode Peminjaman:</span> 
                        <span class="text-primary">{{ $pengembalian->kode_peminjaman }}</span>
                    </div>
                    <div class="col-md-6">
                        <span class="fw-bold">Tanggal Pinjam:</span> 
                        {{ \Carbon\Carbon::parse($pengembalian->tgl_pinjam)->translatedFormat('d M Y') }}
                    </div>
                    <div class="col-md-6">
                        <span class="fw-bold">Nama Peminjam:</span> 
                        {{ $pengembalian->nama_peminjam }}
                    </div>
                    <div class="col-md-6">
                        <span class="fw-bold">Tanggal Harus Kembali:</span> 
                        {{ \Carbon\Carbon::parse($pengembalian->tgl_kembali_rencana)->translatedFormat('d M Y') }}
                    </div>
                    <div class="col-md-6">
                        <span class="fw-bold">Status:</span> 
                        <select name="status_keterlambatan" class="form-select form-select-sm d-inline-block w-auto py-0 text-xs">
                            <option value="Tepat Waktu" {{ $pengembalian->status_keterlambatan == 'Tepat Waktu' ? 'selected' : '' }}>Tepat Waktu</option>
                            <option value="Terlambat" {{ $pengembalian->status_keterlambatan == 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Tanggal Pengembalian & Kondisi Barang -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="tgl_kembali" class="form-label fw-semibold small">
                        Tanggal Pengembalian <span class="text-danger">*</span>
                    </label>
                    <input type="date" name="tgl_kembali" id="tgl_kembali" class="form-control" value="{{ $pengembalian->tgl_kembali }}" required>
                </div>
                <div class="col-md-6">
                    <label for="kondisi" class="form-label fw-semibold small">
                        Kondisi Barang <span class="text-danger">*</span>
                    </label>
                    <select name="kondisi" id="kondisi" class="form-select">
                        <option value="Baik" {{ $pengembalian->kondisi == 'Baik' ? 'selected' : '' }}>Baik</option>
                        <option value="Rusak" {{ $pengembalian->kondisi == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                        <option value="Hilang" {{ $pengembalian->kondisi == 'Hilang' ? 'selected' : '' }}>Hilang</option>
                    </select>
                </div>
            </div>

            <!-- Barang Dipinjam -->
            <div class="mb-4">
                <label class="form-label fw-semibold small">
                    <i class="bi bi-list-check me-1"></i> Barang yang Dipinjam
                </label>
                <div class="table-responsive border rounded-3">
                    <table class="table align-middle text-center small mb-0">
                        <thead class="bg-body-tertiary">
                            <tr>
                                <th width="50">No</th>
                                <th>Nama Barang</th>
                                <th>Ruangan</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pengembalian->peminjaman->details ?? [] as $d)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="fw-semibold text-start">{{ $d->barang->nama_barang ?? '-' }}</td>
                                    <td class="text-start">{{ $d->ruangan->nama_ruangan ?? '-' }}</td>
                                    <td><span class="badge bg-primary px-2 py-1">{{ $d->jumlah }}</span></td>
                                    <td><span class="badge bg-success">Dikembalikan</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-secondary py-3">Tidak ada detail barang</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Catatan Pengembalian -->
            <div class="mb-4">
                <label for="catatan" class="form-label fw-semibold small">Catatan Pengembalian</label>
                <textarea name="catatan" id="catatan" rows="3" class="form-control">{{ $pengembalian->catatan }}</textarea>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex justify-content-between align-items-center pt-2">
                <button type="submit" class="btn btn-primary px-4 fw-bold">
                    <i class="bi bi-save me-1"></i> Update Pengembalian
                </button>
                <a href="{{ route('pengembalian-barang.index') }}" class="btn btn-outline-secondary px-4 fw-medium">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection