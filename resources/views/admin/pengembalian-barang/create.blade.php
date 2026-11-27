@extends('layouts.app')

@section('content')
<div class="container-fluid px-3 py-2 d-flex justify-content-center">
    <div class="card border shadow-sm rounded-4 p-4" style="width: 100%; max-width: 900px;">
        <h5 class="fw-bold mb-4 text-primary"><i class="bi bi-box-seam me-2"></i>Form Pengembalian Barang</h5>

        <form action="{{ route('pengembalian-barang.store') }}" method="POST">
            @csrf

            <!-- Select Pilih Peminjaman -->
            <div class="mb-4">
                <label for="peminjaman_id" class="form-label fw-semibold small">Pilih Peminjaman <span class="text-danger">*</span></label>
                <select name="peminjaman_id" id="peminjaman_id" class="form-select border-primary" required onchange="loadPeminjamanDetail(this.value)">
                    <option value="">-- Pilih Peminjaman --</option>
                    @foreach($peminjamans as $p)
                        <option value="{{ $p->id }}">{{ $p->kode_peminjaman }} - {{ $p->nama_peminjam }} ({{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('d M Y') }})</option>
                    @endforeach
                </select>
            </div>

            <!-- Block Informasi Peminjaman -->
            <div id="infoPeminjamanBlock" class="p-3 border rounded-3 bg-body-tertiary mb-4" style="display: none;">
                <h6 class="fw-bold text-primary mb-3"><i class="bi bi-info-circle me-1"></i> Informasi Peminjaman</h6>
                <div class="row g-2 small">
                    <div class="col-md-6"><span class="fw-bold">Kode Peminjaman:</span> <span class="text-primary" id="infoKode">-</span></div>
                    <div class="col-md-6"><span class="fw-bold">Tanggal Pinjam:</span> <span id="infoTglPinjam">-</span></div>
                    <div class="col-md-6"><span class="fw-bold">Nama Peminjam:</span> <span id="infoNama">-</span></div>
                    <div class="col-md-6"><span class="fw-bold">Tanggal Harus Kembali:</span> <span id="infoTglHarusKembali">-</span></div>
                    <div class="col-md-6">
                        <span class="fw-bold">Status Ketepatan:</span> 
                        <span id="infoStatusKetepatan" class="badge bg-secondary">-</span>
                    </div>
                </div>
            </div>

            <!-- Tanggal Pengembalian -->
            <div class="mb-4">
                <label for="tgl_kembali" class="form-label fw-semibold small">Tanggal Pengembalian <span class="text-danger">*</span></label>
                <input type="date" name="tgl_kembali" id="tgl_kembali" class="form-control" value="{{ date('Y-m-d') }}" required>
                <small class="text-secondary">Tanggal dikembalikannya barang (default: hari ini)</small>
            </div>

            <!-- Tabel Barang yang Dipinjam -->
            <div class="mb-4">
                <label class="form-label fw-semibold small"><i class="bi bi-list-check me-1"></i> Barang yang Dipinjam</label>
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
                        <tbody id="barangTableBody">
                            <tr>
                                <td colspan="5" class="text-secondary py-3">Pilih data peminjaman terlebih dahulu</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="bg-primary bg-opacity-10 text-primary fw-bold text-center py-2 rounded-bottom-3 small border border-top-0 border-primary border-opacity-25">
                    Total: <span id="totalBarangCount">0</span> jenis barang
                </div>
            </div>

            <!-- Kondisi Barang -->
            <div class="row g-3 mb-4">
                <div class="col-md-12">
                    <label for="kondisi" class="form-label fw-semibold small">Kondisi Barang <span class="text-danger">*</span></label>
                    <select name="kondisi" id="kondisi" class="form-select" required>
                        <option value="Baik">Baik</option>
                        <option value="Rusak">Rusak / Ada Kerusakan</option>
                        <option value="Hilang">Hilang / Ada Kehilangan</option>
                    </select>
                </div>
            </div>

            <!-- Catatan Pengembalian -->
            <div class="mb-4">
                <label for="catatan" class="form-label fw-semibold small">Catatan Pengembalian</label>
                <textarea name="catatan" id="catatan" rows="3" class="form-control" placeholder="Tuliskan catatan pengembalian jika ada..."></textarea>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex justify-content-between align-items-center pt-2">
                <button type="submit" class="btn btn-primary px-4 fw-bold">
                    <i class="bi bi-check-lg me-1"></i> Proses Pengembalian
                </button>
                <a href="{{ route('pengembalian-barang.index') }}" class="btn btn-outline-secondary px-4 fw-medium">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    let currentPeminjaman = null;

    function loadPeminjamanDetail(id) {
        if(!id) {
            document.getElementById('infoPeminjamanBlock').style.display = 'none';
            document.getElementById('barangTableBody').innerHTML = '<tr><td colspan="5" class="text-secondary py-3">Pilih data peminjaman terlebih dahulu</td></tr>';
            document.getElementById('totalBarangCount').innerText = '0';
            currentPeminjaman = null;
            return;
        }

        fetch(`{{ url('/pengembalian-barang/get-detail') }}/${id}`)
            .then(res => res.json())
            .then(res => {
                if(res.status === 'success') {
                    currentPeminjaman = res.data;
                    document.getElementById('infoPeminjamanBlock').style.display = 'block';
                    document.getElementById('infoKode').innerText = currentPeminjaman.kode_peminjaman || '-';
                    document.getElementById('infoTglPinjam').innerText = currentPeminjaman.tgl_pinjam || '-';
                    document.getElementById('infoNama').innerText = currentPeminjaman.nama_peminjam || '-';
                    
                    let tglHarus = currentPeminjaman.tgl_kembali_rencana || currentPeminjaman.tgl_pinjam;
                    document.getElementById('infoTglHarusKembali').innerText = tglHarus;

                    // Cek Ketepatan Waktu
                    let today = new Date().toISOString().split('T')[0];
                    let badgeStatus = document.getElementById('infoStatusKetepatan');
                    if (tglHarus < today) {
                        badgeStatus.className = 'badge bg-danger';
                        badgeStatus.innerText = 'Terlambat';
                    } else {
                        badgeStatus.className = 'badge bg-success';
                        badgeStatus.innerText = 'Tepat Waktu';
                    }

                    // Isi Tabel Barang
                    let html = '';
                    let details = currentPeminjaman.details || [];
                    if(details.length > 0) {
                        details.forEach((item, index) => {
                            html += `
                                <tr>
                                    <td>${index + 1}</td>
                                    <td class="fw-semibold text-start">${item.barang ? item.barang.nama_barang : '-'}</td>
                                    <td class="text-start">${item.ruangan ? item.ruangan.nama_ruangan : '-'}</td>
                                    <td><span class="badge bg-primary px-2 py-1">${item.jumlah}</span></td>
                                    <td><span class="badge bg-warning text-dark">Dipinjam</span></td>
                                </tr>
                            `;
                        });
                    } else {
                        html = '<tr><td colspan="5" class="text-secondary py-3">Tidak ada barang terdaftar dalam peminjaman ini</td></tr>';
                    }
                    document.getElementById('barangTableBody').innerHTML = html;
                    document.getElementById('totalBarangCount').innerText = details.length;
                }
            });
    }
</script>
@endsection