@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold text-primary mb-0"><i class="bi bi-file-earmark-plus me-2"></i>Form Peminjaman Barang</h5>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary btn-sm rounded-2">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('peminjaman.store') }}" method="POST">
        @csrf
        <div class="card border shadow-sm rounded-3 p-4 mb-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kode Peminjaman</label>
                    <input type="text" name="kode_peminjaman" class="form-control bg-body-tertiary" value="{{ $autoKode }}" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Peminjam <span class="text-danger">*</span></label>
                    <input type="text" name="nama_peminjam" class="form-control" placeholder="Masukkan nama peminjam" value="{{ old('nama_peminjam') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Instansi / Unit</label>
                    <input type="text" name="instansi" class="form-control" placeholder="Contoh: Kelas XI PPLG / Umum" value="{{ old('instansi') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Tanggal Pinjam <span class="text-danger">*</span></label>
                    <input type="date" name="tgl_pinjam" class="form-control" value="{{ old('tgl_pinjam', date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Rencana Tanggal Kembali <span class="text-danger">*</span></label>
                    <input type="date" name="tgl_kembali_rencana" class="form-control" value="{{ old('tgl_kembali_rencana') }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Keperluan / Catatan <span class="text-danger">*</span></label>
                    <textarea name="keperluan" class="form-control" rows="2" placeholder="Tuliskan keperluan peminjaman..." required>{{ old('keperluan') }}</textarea>
                </div>
            </div>
        </div>

        <div class="card border shadow-sm rounded-3 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-body mb-0"><i class="bi bi-box-seam me-2"></i>Daftar Barang yang Akan Dipinjam</h6>
                <button type="button" id="addRow" class="btn btn-success btn-sm rounded-2">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Barang Lain
                </button>
            </div>

            <div class="table-responsive">
                <table class="table align-middle" id="itemsTable">
                    <thead>
                        <tr>
                            <th style="width: 35%;">Pilih Ruangan <span class="text-danger">*</span></th>
                            <th style="width: 40%;">Pilih Barang <span class="text-danger">*</span></th>
                            <th style="width: 15%;">Jumlah <span class="text-danger">*</span></th>
                            <th style="width: 10%;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="item-row">
                            <td>
                                <select name="items[0][ruangan_id]" class="form-select ruangan-select" required>
                                    <option value="">-- Pilih Ruangan --</option>
                                    @foreach($ruangans as $r)
                                        <option value="{{ $r->id }}">{{ $r->nama_ruangan ?? $r->nama }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select name="items[0][barang_id]" class="form-select barang-select" disabled required>
                                    <option value="">-- Pilih Ruangan Dahulu --</option>
                                </select>
                            </td>
                            <td>
                                <input type="number" name="items[0][jumlah]" class="form-control" value="1" min="1" required>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-outline-danger btn-sm remove-row" disabled>
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-3 text-end">
                <button type="submit" class="btn btn-primary px-4 fw-bold">
                    <i class="bi bi-send me-1"></i> Simpan Peminjaman
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Template Opsi Ruangan untuk JavaScript -->
<template id="ruanganOptionsTemplate">
    <option value="">-- Pilih Ruangan --</option>
    @foreach($ruangans as $r)
        <option value="{{ $r->id }}">{{ $r->nama_ruangan ?? $r->nama }}</option>
    @endforeach
</template>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let rowIndex = 1;
    const ruanganOptionsHtml = document.getElementById('ruanganOptionsTemplate').innerHTML;

    function loadBarangByRuangan(ruanganSelect, barangSelect) {
        let ruanganId = ruanganSelect.value;
        barangSelect.innerHTML = '<option value="">Memuat barang...</option>';
        barangSelect.disabled = true;

        if (!ruanganId) {
            barangSelect.innerHTML = '<option value="">-- Pilih Ruangan Dahulu --</option>';
            return;
        }

        fetch(`/admin/peminjaman/get-barang/${ruanganId}`)
            .then(response => response.json())
            .then(data => {
                barangSelect.innerHTML = '<option value="">-- Pilih Barang --</option>';
                if (data.length > 0) {
                    data.forEach(barang => {
                        let namaBarang = barang.nama_barang ?? barang.nama;
                        let kodeBarang = barang.kode_barang ?? '-';
                        let jumlahUnit = barang.jumlah ?? 0;

                        barangSelect.innerHTML += `<option value="${barang.id}">${namaBarang} (Kode: ${kodeBarang}) — [Tersedia: ${jumlahUnit} Unit]</option>`;
                    });
                    barangSelect.disabled = false;
                } else {
                    barangSelect.innerHTML = '<option value="">-- Tidak ada barang di ruangan ini --</option>';
                }
            })
            .catch(err => {
                console.error(err);
                barangSelect.innerHTML = '<option value="">Gagal memuat barang</option>';
            });
    }

    document.querySelector('.ruangan-select').addEventListener('change', function() {
        let barangSelect = this.closest('tr').querySelector('.barang-select');
        loadBarangByRuangan(this, barangSelect);
    });

    document.getElementById('addRow').addEventListener('click', function() {
        let tbody = document.querySelector('#itemsTable tbody');
        let newRow = document.createElement('tr');
        newRow.className = 'item-row';
        newRow.innerHTML = `
            <td>
                <select name="items[${rowIndex}][ruangan_id]" class="form-select ruangan-select" required>
                    ${ruanganOptionsHtml}
                </select>
            </td>
            <td>
                <select name="items[${rowIndex}][barang_id]" class="form-select barang-select" disabled required>
                    <option value="">-- Pilih Ruangan Dahulu --</option>
                </select>
            </td>
            <td>
                <input type="number" name="items[${rowIndex}][jumlah]" class="form-control" value="1" min="1" required>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-outline-danger btn-sm remove-row">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;

        tbody.appendChild(newRow);

        let newRuanganSelect = newRow.querySelector('.ruangan-select');
        let newBarangSelect = newRow.querySelector('.barang-select');

        newRuanganSelect.addEventListener('change', function() {
            loadBarangByRuangan(this, newBarangSelect);
        });

        rowIndex++;
        updateRemoveButtons();
    });

    document.querySelector('#itemsTable').addEventListener('click', function(e) {
        if (e.target.closest('.remove-row')) {
            let row = e.target.closest('tr');
            if (document.querySelectorAll('.item-row').length > 1) {
                row.remove();
                updateRemoveButtons();
            }
        }
    });

    function updateRemoveButtons() {
        let rows = document.querySelectorAll('.item-row');
        rows.forEach(row => {
            let btn = row.querySelector('.remove-row');
            btn.disabled = rows.length === 1;
        });
    }
});
</script>
@endsection