@extends('layouts.app')

@section('content')
<div class="container-fluid px-3 py-2 d-flex justify-content-center">
    <div class="card border shadow-sm rounded-4 p-4" style="width: 100%; max-width: 900px;">
        <h5 class="fw-bold mb-4 text-primary"><i class="bi bi-pencil-square me-2"></i>Edit Pengembalian Ruangan</h5>

        <form action="{{ route('pengembalian-ruangan.update', $pengembalian->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="p-3 border rounded-3 bg-body-tertiary mb-4">
                <h6 class="fw-bold text-primary mb-3"><i class="bi bi-info-circle me-1"></i> Informasi Transaksi</h6>
                <div class="row g-2 small">
                    <div class="col-md-6"><span class="fw-bold">Kode Peminjaman:</span> <span class="text-primary">{{ $pengembalian->kode_peminjaman }}</span></div>
                    <div class="col-md-6"><span class="fw-bold">Nama Peminjam:</span> {{ $pengembalian->nama_peminjam }}</div>
                    <div class="col-md-6"><span class="fw-bold">Ruangan:</span> <span class="fw-bold text-success">{{ $pengembalian->peminjamanRuangan->ruangan->nama_ruangan ?? '-' }}</span></div>
                    <div class="col-md-6"><span class="fw-bold">Tanggal Pinjam:</span> {{ \Carbon\Carbon::parse($pengembalian->tgl_pinjam)->translatedFormat('d M Y') }}</div>
                </div>
            </div>

            <div class="mb-4">
                <label for="tgl_kembali" class="form-label fw-semibold small">Tanggal Pengembalian <span class="text-danger">*</span></label>
                <input type="date" name="tgl_kembali" id="tgl_kembali" class="form-control" value="{{ $pengembalian->tgl_kembali }}" required>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="kondisi_ruangan" class="form-label fw-semibold small">Kondisi Ruangan</label>
                    <select name="kondisi_ruangan" id="kondisi_ruangan" class="form-select">
                        <option value="Bersih & Baik" {{ $pengembalian->kondisi_ruangan == 'Bersih & Baik' ? 'selected' : '' }}>Bersih & Baik</option>
                        <option value="Kotor" {{ $pengembalian->kondisi_ruangan == 'Kotor' ? 'selected' : '' }}>Kotor</option>
                        <option value="Ada Kerusakan Fasilitas" {{ $pengembalian->kondisi_ruangan == 'Ada Kerusakan Fasilitas' ? 'selected' : '' }}>Ada Kerusakan Fasilitas</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="status_keterlambatan" class="form-label fw-semibold small">Status Keterlambatan</label>
                    <select name="status_keterlambatan" class="form-select">
                        <option value="Tepat Waktu" {{ $pengembalian->status_keterlambatan == 'Tepat Waktu' ? 'selected' : '' }}>Tepat Waktu</option>
                        <option value="Terlambat" {{ $pengembalian->status_keterlambatan == 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label for="catatan" class="form-label fw-semibold small">Catatan / Keterangan</label>
                <textarea name="catatan" id="catatan" rows="3" class="form-control">{{ $pengembalian->catatan }}</textarea>
            </div>

            <div class="d-flex justify-content-between align-items-center pt-2">
                <button type="submit" class="btn btn-primary px-4 fw-bold">
                    <i class="bi bi-save me-1"></i> Update Data
                </button>
                <a href="{{ route('pengembalian-ruangan.index') }}" class="btn btn-outline-secondary px-4 fw-medium">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection