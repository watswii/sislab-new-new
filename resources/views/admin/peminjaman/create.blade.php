@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0 text-body">
                        <i class="bi bi-arrow-left-right text-primary me-2"></i>Tambah Peminjaman Barang
                    </h4>
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary rounded-3">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                @if(session('error'))
                    <div class="alert alert-danger rounded-3 mb-4">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger rounded-3 mb-4">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('peminjaman.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-body-secondary">Kode Peminjaman (Otomatis)</label>
                            <input type="text" class="form-control bg-body-tertiary fw-bold text-primary rounded-3 border-secondary-subtle" name="kode_peminjaman" value="{{ $autoKode }}" readonly>
                        </div>

                         <div class="col-md-6">
                            <label for="nama_peminjam" class="form-label fw-bold">Nama Peminjam</label>
                            <input type="text" name="nama_peminjam" id="nama_peminjam" class="form-control" placeholder="Masukkan nama peminjam..." required>
                        </div>

                       <div class="col-md-6">
                        <label class="form-label fw-semibold text-body">Barang</label>
                               <select name="barang_id" class="form-select rounded-3 bg-body text-body border-secondary-subtle @error('barang_id') is-invalid @enderror" required>
                                      <option value="">-- Pilih Barang --</option>
                       @foreach($barangs as $b)
                          <option value="{{ $b->id }}" {{ old('barang_id') == $b->id ? 'selected' : '' }}>
                                    {{ $b->nama_barang }} (Kode: {{ $b->kode_barang }})
                                  </option>
                                   @endforeach
                                </select>
                         @error('barang_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-body">Jumlah Pinjam</label>
                            <input type="number" name="jumlah" class="form-control rounded-3 bg-body text-body border-secondary-subtle @error('jumlah') is-invalid @enderror" value="{{ old('jumlah', 1) }}" min="1" required>
                            @error('jumlah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-body">Tanggal Pinjam</label>
                            <input type="date" name="tgl_pinjam" class="form-control rounded-3 bg-body text-body border-secondary-subtle @error('tgl_pinjam') is-invalid @enderror" value="{{ old('tgl_pinjam', date('Y-m-d')) }}" required>
                            @error('tgl_pinjam') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-body">Rencana Tanggal Kembali</label>
                            <input type="date" name="tgl_kembali_rencana" class="form-control rounded-3 bg-body text-body border-secondary-subtle @error('tgl_kembali_rencana') is-invalid @enderror" value="{{ old('tgl_kembali_rencana') }}" required>
                            @error('tgl_kembali_rencana') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-body">Keperluan Peminjaman</label>
                            <textarea name="keperluan" class="form-control rounded-3 bg-body text-body border-secondary-subtle @error('keperluan') is-invalid @enderror" rows="3" placeholder="Tuliskan alasan peminjaman..." required>{{ old('keperluan') }}</textarea>
                            @error('keperluan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary rounded-3 px-4">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-3 px-4">Simpan Peminjaman</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection