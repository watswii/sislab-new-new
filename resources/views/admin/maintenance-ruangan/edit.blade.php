@extends('layouts.app')

@section('content')
<div class="container-fluid px-3 py-2">
    <div class="card border-0 shadow-sm rounded-3 p-4 bg-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold text-body mb-0">Edit Data Maintenance Ruangan</h5>
            <a href="{{ route('maintenance-ruangan.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <form action="{{ route('maintenance-ruangan.update', $maintenance->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-body">Pilih Ruangan <span class="text-danger">*</span></label>
                    <select name="ruangan_id" class="form-select bg-body-tertiary border-secondary-subtle text-body" required>
                        @foreach($ruangans as $r)
                            <option value="{{ $r->id }}" {{ $maintenance->ruangan_id == $r->id ? 'selected' : '' }}>{{ $r->nama_ruangan }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold text-body">Tanggal Maintenance <span class="text-danger">*</span></label>
                    <input type="date" name="tgl_maintenance" class="form-control bg-body-tertiary border-secondary-subtle text-body" value="{{ $maintenance->tgl_maintenance }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold text-body">Jenis Perawatan / Perbaikan <span class="text-danger">*</span></label>
                    <input type="text" name="jenis_perawatan" class="form-control bg-body-tertiary border-secondary-subtle text-body" value="{{ $maintenance->jenis_perawatan }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold text-body">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select bg-body-tertiary border-secondary-subtle text-body" required>
                        <option value="Proses" {{ $maintenance->status == 'Proses' ? 'selected' : '' }}>Proses</option>
                        <option value="Selesai" {{ $maintenance->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold text-body">Foto Kondisi Sebelum Maintenance</label>
                    <input type="file" name="foto_sebelum" class="form-control bg-body-tertiary border-secondary-subtle text-body" accept="image/*">
                    @if($maintenance->foto_sebelum)
                        <small class="text-muted mt-1 d-block">Foto saat ini: <a href="{{ asset('storage/' . $maintenance->foto_sebelum) }}" target="_blank">Lihat Foto</a></small>
                    @endif
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold text-body">Foto Kondisi Sesudah Maintenance</label>
                    <input type="file" name="foto_sesudah" class="form-control bg-body-tertiary border-secondary-subtle text-body" accept="image/*">
                    @if($maintenance->foto_sesudah)
                        <small class="text-muted mt-1 d-block">Foto saat ini: <a href="{{ asset('storage/' . $maintenance->foto_sesudah) }}" target="_blank">Lihat Foto</a></small>
                    @endif
                </div>

                <div class="col-md-12">
                    <label class="form-label fw-semibold text-body">Catatan Tambahan</label>
                    <textarea name="catatan" class="form-control bg-body-tertiary border-secondary-subtle text-body" rows="3">{{ $maintenance->catatan }}</textarea>
                </div>

                <div class="col-12 mt-4 text-end">
                    <button type="submit" class="btn btn-primary px-4 fw-medium">
                        <i class="bi bi-save me-1"></i> Perbarui Data Maintenance
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection