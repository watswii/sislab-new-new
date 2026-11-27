@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card border border-secondary-subtle shadow-sm rounded-4 p-4 p-md-5 bg-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0 text-body">
                        <i class="bi bi-pencil-square text-warning me-2"></i>Edit Data Barang
                    </h4>
                    <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary rounded-3">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                <form action="{{ route('barang.update', $barang->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <!-- Kode Barang (Readonly - Otomatis) -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-body-secondary">Kode Barang</label>
                        <input type="text" name="kode_barang" class="form-control bg-body-tertiary fw-bold text-body rounded-3 border-secondary-subtle" value="{{ $barang->kode_barang }}" readonly>
                        <small class="text-body-secondary fs-7">*Kode barang tidak dapat diubah secara manual.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-body">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control rounded-3 py-2 px-3 bg-body text-body border-secondary-subtle @error('nama_barang') is-invalid @enderror" value="{{ old('nama_barang', $barang->nama_barang) }}" required>
                        @error('nama_barang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-body">Stok Barang</label>
                        <input type="number" name="stok" class="form-control rounded-3 py-2 px-3 bg-body text-body border-secondary-subtle" value="{{ old('stok', $barang->stok) }}" min="0" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-body">Kategori</label>
                        <select name="kategori_id" class="form-select rounded-3 py-2 px-3 bg-body text-body border-secondary-subtle @error('kategori_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('kategori_id', $barang->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-body">Merk (Opsional)</label>
                        <input type="text" name="merk" class="form-control rounded-3 py-2 px-3 bg-body text-body border-secondary-subtle" value="{{ old('merk', $barang->merk) }}">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-body">Spesifikasi (Opsional)</label>
                        <textarea name="spesifikasi" rows="3" class="form-control rounded-3 py-2 px-3 bg-body text-body border-secondary-subtle">{{ old('spesifikasi', $barang->spesifikasi) }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary rounded-3 px-4">Batal</a>
                        <button type="submit" class="btn btn-warning rounded-3 px-4 text-dark fw-bold">
                            <i class="bi bi-check-lg me-1"></i> Perbarui Barang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection