@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0 text-body">Tambah Data Ruangan</h5>
                    <a href="{{ route('ruangan.index') }}" class="btn btn-secondary btn-sm rounded-3 px-3">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                <form action="{{ route('ruangan.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Ruangan</label>
                        <input type="text" name="nama_ruangan" class="form-control rounded-3 py-2 px-3" placeholder="Contoh: Lab RPL & PPLG" required>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label fw-semibold">Lokasi Ruangan</label>
                            <input type="text" name="lokasi" class="form-control rounded-3 py-2 px-3" placeholder="Contoh: Lantai 2 Gedung B">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status Ruangan</label>
                            <select name="status" class="form-select rounded-3 py-2 px-3" required>
                                <option value="tersedia" selected>Tersedia</option>
                                <option value="dipinjam">Dipinjam</option>
                            </select>
                        </div>
                    </div>

                    <!-- Daftar Barang dalam Ruangan -->
                    <div class="mb-4">
                        <label class="fw-semibold text-body mb-2 d-block">Daftar Barang dalam Ruangan</label>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle" id="table-barang">
                                <thead class="table-light text-center">
                                    <tr>
                                        <th style="width: 45%;">Nama Barang</th>
                                        <th style="width: 45%;">Jumlah</th>
                                        <th style="width: 10%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <select name="barang_id[]" class="form-select rounded-3">
                                                <option value="" selected disabled>Pilih Barang</option>
                                                @foreach($barangs as $b)
                                                    <option value="{{ $b->id }}">{{ $b->nama_barang }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <input type="number" name="jumlah_barang[]" class="form-control rounded-3" min="1" placeholder="1">
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-danger btn-sm rounded-3 remove-row"><i class="bi bi-trash-fill"></i></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <button type="button" class="btn btn-success btn-sm rounded-3" id="add-barang">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Barang
                        </button>
                    </div>

                    <!-- Daftar Komponen dalam Ruangan -->
                    <div class="mb-4">
                        <label class="fw-semibold text-body mb-2 d-block">Daftar Komponen dalam Ruangan</label>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle" id="table-komponen">
                                <thead class="table-light text-center">
                                    <tr>
                                        <th style="width: 45%;">Nama Komponen</th>
                                        <th style="width: 45%;">Jumlah</th>
                                        <th style="width: 10%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <select name="komponen_id[]" class="form-select rounded-3">
                                                <option value="" selected disabled>Pilih Komponen</option>
                                                @foreach($komponens as $k)
                                                    <option value="{{ $k->id }}">{{ $k->nama_komponen }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <input type="number" name="jumlah_komponen[]" class="form-control rounded-3" min="1" placeholder="1">
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-danger btn-sm rounded-3 remove-row"><i class="bi bi-trash-fill"></i></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <button type="button" class="btn btn-success btn-sm rounded-3" id="add-komponen">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Komponen
                        </button>
                    </div>

                    <button type="submit" class="btn btn-primary rounded-3 px-4">
                        <i class="bi bi-floppy me-1"></i> Simpan Data
                    </button>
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
                    <select name="barang_id[]" class="form-select rounded-3">
                        <option value="" selected disabled>Pilih Barang</option>
                        @foreach($barangs as $b)
                            <option value="{{ $b->id }}">{{ $b->nama_barang }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="number" name="jumlah_barang[]" class="form-control rounded-3" min="1" placeholder="1">
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm rounded-3 remove-row"><i class="bi bi-trash-fill"></i></button>
                </td>
            </tr>`;
        document.querySelector('#table-barang tbody').insertAdjacentHTML('beforeend', row);
    });

    document.getElementById('add-komponen').addEventListener('click', function () {
        let row = `
            <tr>
                <td>
                    <select name="komponen_id[]" class="form-select rounded-3">
                        <option value="" selected disabled>Pilih Komponen</option>
                        @foreach($komponens as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_komponen }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="number" name="jumlah_komponen[]" class="form-control rounded-3" min="1" placeholder="1">
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm rounded-3 remove-row"><i class="bi bi-trash-fill"></i></button>
                </td>
            </tr>`;
        document.querySelector('#table-komponen tbody').insertAdjacentHTML('beforeend', row);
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