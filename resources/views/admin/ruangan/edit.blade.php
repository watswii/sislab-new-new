@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card border border-secondary-subtle shadow-sm rounded-4 p-4 p-md-5 bg-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0 text-body">
                        <i class="bi bi-pencil-square text-warning me-2"></i>Edit Data Ruangan
                    </h4>
                    <a href="{{ route('ruangan.index') }}" class="btn btn-outline-secondary rounded-3">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                <form action="{{ route('ruangan.update', $ruangan->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label fw-semibold text-body-secondary">Kode Ruangan</label>
                            <input type="text" name="kode_ruangan" class="form-control rounded-3 py-2 px-3 bg-body-tertiary text-body border-secondary-subtle fw-bold" value="{{ $ruangan->kode_ruangan }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-body">Nama Ruangan</label>
                            <input type="text" name="nama_ruangan" class="form-control rounded-3 py-2 px-3 bg-body text-body border-secondary-subtle @error('nama_ruangan') is-invalid @enderror" value="{{ old('nama_ruangan', $ruangan->nama_ruangan) }}" required>
                            @error('nama_ruangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label fw-semibold text-body">Lokasi Ruangan</label>
                            <input type="text" name="lokasi" class="form-control rounded-3 py-2 px-3 bg-body text-body border-secondary-subtle" value="{{ old('lokasi', $ruangan->lokasi) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-body">Status Ruangan</label>
                            <select name="status" class="form-select rounded-3 py-2 px-3 bg-body text-body border-secondary-subtle" required>
                                <option value="tersedia" {{ old('status', $ruangan->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="dipinjam" {{ old('status', $ruangan->status) == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                            </select>
                        </div>
                    </div>

                    <!-- Daftar Barang dalam Ruangan -->
                    <div class="mb-4">
                        <label class="fw-semibold text-body mb-2 d-block">Daftar Barang dalam Ruangan</label>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle border-secondary-subtle" id="table-barang">
                                <thead>
                                    <tr class="border-bottom border-secondary-subtle text-center">
                                        <th style="width: 45%;" class="text-body-secondary">Nama Barang</th>
                                        <th style="width: 45%;" class="text-body-secondary">Jumlah</th>
                                        <th style="width: 10%;" class="text-body-secondary">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($ruangan->barangs as $itemBarang)
                                        <tr>
                                            <td>
                                                <select name="barang_id[]" class="form-select rounded-3 bg-body text-body border-secondary-subtle">
                                                    <option value="" disabled>Pilih Barang</option>
                                                    @foreach($barangs as $b)
                                                        <option value="{{ $b->id }}" {{ $b->id == $itemBarang->id ? 'selected' : '' }}>{{ $b->nama_barang }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input type="number" name="jumlah_barang[]" class="form-control rounded-3 bg-body text-body border-secondary-subtle" value="{{ $itemBarang->pivot->jumlah ?? 1 }}" min="1">
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-outline-danger btn-sm rounded-3 remove-row"><i class="bi bi-trash-fill"></i></button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td>
                                                <select name="barang_id[]" class="form-select rounded-3 bg-body text-body border-secondary-subtle">
                                                    <option value="" selected disabled>Pilih Barang</option>
                                                    @foreach($barangs as $b)
                                                        <option value="{{ $b->id }}">{{ $b->nama_barang }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input type="number" name="jumlah_barang[]" class="form-control rounded-3 bg-body text-body border-secondary-subtle" min="1" placeholder="1">
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-outline-danger btn-sm rounded-3 remove-row"><i class="bi bi-trash-fill"></i></button>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm rounded-3" id="add-barang">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Barang
                        </button>
                    </div>

                    <!-- Daftar Komponen dalam Ruangan -->
                    <div class="mb-4">
                        <label class="fw-semibold text-body mb-2 d-block">Daftar Komponen dalam Ruangan</label>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle border-secondary-subtle" id="table-komponen">
                                <thead>
                                    <tr class="border-bottom border-secondary-subtle text-center">
                                        <th style="width: 45%;" class="text-body-secondary">Nama Komponen</th>
                                        <th style="width: 45%;" class="text-body-secondary">Jumlah</th>
                                        <th style="width: 10%;" class="text-body-secondary">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($ruangan->komponens as $itemKomponen)
                                        <tr>
                                            <td>
                                                <select name="komponen_id[]" class="form-select rounded-3 bg-body text-body border-secondary-subtle">
                                                    <option value="" disabled>Pilih Komponen</option>
                                                    @foreach($komponens as $k)
                                                        <option value="{{ $k->id }}" {{ $k->id == $itemKomponen->id ? 'selected' : '' }}>{{ $k->nama_komponen }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input type="number" name="jumlah_komponen[]" class="form-control rounded-3 bg-body text-body border-secondary-subtle" value="{{ $itemKomponen->pivot->jumlah ?? 1 }}" min="1">
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-outline-danger btn-sm rounded-3 remove-row"><i class="bi bi-trash-fill"></i></button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td>
                                                <select name="komponen_id[]" class="form-select rounded-3 bg-body text-body border-secondary-subtle">
                                                    <option value="" selected disabled>Pilih Komponen</option>
                                                    @foreach($komponens as $k)
                                                        <option value="{{ $k->id }}">{{ $k->nama_komponen }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input type="number" name="jumlah_komponen[]" class="form-control rounded-3 bg-body text-body border-secondary-subtle" min="1" placeholder="1">
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-outline-danger btn-sm rounded-3 remove-row"><i class="bi bi-trash-fill"></i></button>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm rounded-3" id="add-komponen">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Komponen
                        </button>
                    </div>

                    <!-- Daftar Barang Rusak / Mati dalam Ruangan -->
                    <div class="mb-4">
                        <label class="fw-semibold text-body mb-2 d-block text-danger">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> Daftar Barang Rusak / Mati dalam Ruangan
                        </label>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle border-secondary-subtle" id="table-barang-rusak">
                                <thead>
                                    <tr class="border-bottom border-secondary-subtle text-center">
                                        <th style="width: 45%;" class="text-body-secondary">Nama Barang Rusak</th>
                                        <th style="width: 45%;" class="text-body-secondary">Jumlah</th>
                                        <th style="width: 10%;" class="text-body-secondary">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($ruangan->barangRusaks as $itemRusak)
                                        <tr>
                                            <td>
                                                <select name="barang_rusak_id[]" class="form-select rounded-3 bg-body text-body border-secondary-subtle">
                                                    <option value="" disabled>Pilih Barang Rusak</option>
                                                    @foreach($barangs as $b)
                                                        <option value="{{ $b->id }}" {{ $b->id == $itemRusak->id ? 'selected' : '' }}>{{ $b->nama_barang }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input type="number" name="jumlah_barang_rusak[]" class="form-control rounded-3 bg-body text-body border-secondary-subtle" value="{{ $itemRusak->pivot->jumlah ?? 1 }}" min="1">
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-outline-danger btn-sm rounded-3 remove-row"><i class="bi bi-trash-fill"></i></button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td>
                                                <select name="barang_rusak_id[]" class="form-select rounded-3 bg-body text-body border-secondary-subtle">
                                                    <option value="" selected disabled>Pilih Barang Rusak</option>
                                                    @foreach($barangs as $b)
                                                        <option value="{{ $b->id }}">{{ $b->nama_barang }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input type="number" name="jumlah_barang_rusak[]" class="form-control rounded-3 bg-body text-body border-secondary-subtle" min="1" placeholder="1">
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-outline-danger btn-sm rounded-3 remove-row"><i class="bi bi-trash-fill"></i></button>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <button type="button" class="btn btn-outline-danger btn-sm rounded-3" id="add-barang-rusak">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Barang Rusak
                        </button>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('ruangan.index') }}" class="btn btn-outline-secondary rounded-3 px-4">Batal</a>
                        <button type="submit" class="btn btn-warning rounded-3 px-4 text-dark fw-bold">
                            <i class="bi bi-check-lg me-1"></i> Perbarui Ruangan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('add-barang').addEventListener('click', function () {
        let row = `
            <tr>
                <td>
                    <select name="barang_id[]" class="form-select rounded-3 bg-body text-body border-secondary-subtle">
                        <option value="" selected disabled>Pilih Barang</option>
                        @foreach($barangs as $b)
                            <option value="{{ $b->id }}">{{ $b->nama_barang }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="number" name="jumlah_barang[]" class="form-control rounded-3 bg-body text-body border-secondary-subtle" min="1" placeholder="1">
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-outline-danger btn-sm rounded-3 remove-row"><i class="bi bi-trash-fill"></i></button>
                </td>
            </tr>`;
        document.querySelector('#table-barang tbody').insertAdjacentHTML('beforeend', row);
    });

    document.getElementById('add-komponen').addEventListener('click', function () {
        let row = `
            <tr>
                <td>
                    <select name="komponen_id[]" class="form-select rounded-3 bg-body text-body border-secondary-subtle">
                        <option value="" selected disabled>Pilih Komponen</option>
                        @foreach($komponens as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_komponen }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="number" name="jumlah_komponen[]" class="form-control rounded-3 bg-body text-body border-secondary-subtle" min="1" placeholder="1">
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-outline-danger btn-sm rounded-3 remove-row"><i class="bi bi-trash-fill"></i></button>
                </td>
            </tr>`;
        document.querySelector('#table-komponen tbody').insertAdjacentHTML('beforeend', row);
    });

    document.getElementById('add-barang-rusak').addEventListener('click', function () {
        let row = `
            <tr>
                <td>
                    <select name="barang_rusak_id[]" class="form-select rounded-3 bg-body text-body border-secondary-subtle">
                        <option value="" selected disabled>Pilih Barang Rusak</option>
                        @foreach($barangs as $b)
                            <option value="{{ $b->id }}">{{ $b->nama_barang }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="number" name="jumlah_barang_rusak[]" class="form-control rounded-3 bg-body text-body border-secondary-subtle" min="1" placeholder="1">
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-outline-danger btn-sm rounded-3 remove-row"><i class="bi bi-trash-fill"></i></button>
                </td>
            </tr>`;
        document.querySelector('#table-barang-rusak tbody').insertAdjacentHTML('beforeend', row);
    });

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-row') || e.target.parentElement.classList.contains('remove-row')) {
            let btn = e.target.classList.contains('remove-row') ? e.target : e.target.parentElement;
            btn.closest('tr').remove();
        }
    });
});
</script>
@endsection