@extends('layouts.app')

@section('content')
<div class="container-fluid px-3 py-2">
    <div class="card border shadow-sm rounded-4 p-4" style="max-width: 900px; margin: 0 auto;">
        <h6 class="fw-bold text-primary mb-4"><i class="bi bi-pencil-square me-2"></i>Edit Peminjaman Ruangan</h6>

        <form action="{{ route('peminjaman-ruangan.update', $peminjaman->id) }}" method="POST">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Nama Peminjam <span class="text-danger">*</span></label>
                    <input type="text" name="nama_peminjam" class="form-control" value="{{ old('nama_peminjam', $peminjaman->nama_peminjam) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Instansi Peminjam</label>
                    <input type="text" name="instansi" class="form-control" value="{{ old('instansi', $peminjaman->instansi) }}">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small">Pilih Ruangan <span class="text-danger">*</span></label>
                <select name="ruangan_id" class="form-select" required>
                    <option value="">-- Pilih Ruangan --</option>
                    @foreach($ruangans as $r)
                        <option value="{{ $r->id }}" {{ old('ruangan_id', $peminjaman->ruangan_id) == $r->id ? 'selected' : '' }}>
                            {{ $r->nama_ruangan ?? $r->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Tanggal Pinjam <span class="text-danger">*</span></label>
                    <input type="date" name="tgl_pinjam" class="form-control" value="{{ old('tgl_pinjam', $peminjaman->tgl_pinjam) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Tanggal Selesai <span class="text-danger">*</span></label>
                    <input type="date" name="tgl_selesai" class="form-control" value="{{ old('tgl_selesai', $peminjaman->tgl_selesai) }}" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small">Status Peminjaman <span class="text-danger">*</span></label>
                <select name="status" class="form-select" required>
                    <option value="Sedang Dipinjam" {{ old('status', $peminjaman->status) == 'Sedang Dipinjam' ? 'selected' : '' }}>Sedang Dipinjam</option>
                    <option value="Selesai" {{ old('status', $peminjaman->status) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="Dibatalkan" {{ old('status', $peminjaman->status) == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4">
                <button type="submit" class="btn btn-primary px-4 rounded-2 fw-bold">
                    <i class="bi bi-save me-1"></i> Update Peminjaman
                </button>
                <a href="{{ route('peminjaman-ruangan.index') }}" class="btn btn-outline-secondary px-4 rounded-2">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection