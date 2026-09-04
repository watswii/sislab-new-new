@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0 text-body">
                        <i class="bi bi-box-seam text-primary me-2"></i>Tambah Barang Baru
                    </h4>
                    <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary rounded-3">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                <form action="{{ route('barang.store') }}" method="POST">
                    @csrf
                    
                    <!-- Kode Barang (Otomatis & Readonly) -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-body-secondary">Kode Barang (Otomatis)</label>
                        <input type="text" name="kode_barang" class="form-control bg-body-tertiary fw-bold text-primary rounded-3 border-secondary-subtle" value="{{ $autoKode }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-body">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control rounded-3 py-2 px-3 bg-body text-body border-secondary-subtle" placeholder="Contoh: Laptop Asus ROG" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-body">Kategori</label>
                        <select name="kategori_id" class="form-select rounded-3 py-2 px-3 bg-body text-body border-secondary-subtle" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-body">Merk (Opsional)</label>
                        <input type="text" name="merk" class="form-control rounded-3 py-2 px-3 bg-body text-body border-secondary-subtle" placeholder="Contoh: Asus">
                    </div>

           <div class="row">
         <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold text-body">Denda Ringan (Rp)</label>
        <input type="number" name="denda_ringan" class="form-control rounded-3 py-2 px-3 bg-body text-body border-secondary-subtle" placeholder="Contoh: 30000" min="0">
         </div>

           <div class="col-md-6 mb-3">
                 <label class="form-label fw-semibold text-body">Denda Berat (Rp)</label>
              <input type="number" name="denda_berat" class="form-control rounded-3 py-2 px-3 bg-body text-body border-secondary-subtle" placeholder="Contoh: 300000" min="0">
                 </div>
                </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-body">Spesifikasi (Opsional)</label>
                        <textarea name="spesifikasi" rows="3" class="form-control rounded-3 py-2 px-3 bg-body text-body border-secondary-subtle" placeholder="Tuliskan spesifikasi ringkas..."></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary rounded-3 px-4">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-3 px-4">Simpan Barang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection