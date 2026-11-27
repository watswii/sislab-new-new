@extends('layouts.app')

@section('content')
<div class="container-fluid px-3 py-2 d-flex justify-content-center">
    <div class="card border shadow-sm rounded-4 p-4" style="width: 100%; max-width: 900px;">
        <h5 class="fw-bold mb-4 text-primary"><i class="bi bi-door-open me-2"></i>Form Pengembalian Ruangan</h5>

        <form action="{{ route('pengembalian-ruangan.store') }}" method="POST">
            @csrf

            <!-- Pilih Peminjaman Ruangan -->
            <div class="mb-4">
                <label for="peminjaman_ruangan_id" class="form-label fw-semibold small">Pilih Transaksi Peminjaman <span class="text-danger">*</span></label>
                <select name="peminjaman_ruangan_id" id="peminjaman_ruangan_id" class="form-select border-primary" required onchange="fillData()">
                    <option value="" selected disabled>-- Pilih Transaksi Peminjaman --</option>
                    @foreach($peminjamans as $p)
                        <option value="{{ $p->id }}" 
                                data-peminjam="{{ $p->nama_peminjam }}" 
                                data-ruangan="{{ $p->ruangan->nama_ruangan ?? '-' }}"
                                data-tgl-pinjam="{{ $p->tgl_pinjam }}"
                                data-tgl-rencana="{{ $p->tgl_kembali_rencana ?? $p->tgl_pinjam }}">
                            {{ $p->kode_peminjaman }} - {{ $p->nama_peminjam }} ({{ $p->ruangan->nama_ruangan ?? 'Ruangan' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Block Detail Peminjaman -->
            <div id="infoBlock" class="p-3 border rounded-3 bg-body-tertiary mb-4" style="display: none;">
                <h6 class="fw-bold text-primary mb-3"><i class="bi bi-info-circle me-1"></i> Informasi Peminjaman</h6>
                <div class="row g-2 small">
                    <div class="col-md-6"><span class="fw-bold">Peminjam:</span> <span id="nama_peminjam_text">-</span></div>
                    <div class="col-md-6"><span class="fw-bold">Ruangan:</span> <span id="nama_ruangan_text" class="fw-bold text-success">-</span></div>
                    <div class="col-md-6"><span class="fw-bold">Tanggal Pinjam:</span> <span id="tgl_pinjam_text">-</span></div>
                    <div class="col-md-6"><span class="fw-bold">Rencana Tanggal Kembali:</span> <span id="tgl_rencana_text">-</span></div>
                </div>
            </div>

            <!-- Tanggal Pengembalian -->
            <div class="mb-4">
                <label for="tgl_kembali" class="form-label fw-semibold small">Tanggal Selesai / Dikembalikan <span class="text-danger">*</span></label>
                <input type="date" name="tgl_kembali" id="tgl_kembali" class="form-control" value="{{ date('Y-m-d') }}" required onchange="cekKeterlambatan()">
            </div>

            <!-- Kondisi & Status -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="kondisi_ruangan" class="form-label fw-semibold small">Kondisi Ruangan <span class="text-danger">*</span></label>
                    <select name="kondisi_ruangan" id="kondisi_ruangan" class="form-select" required>
                        <option value="Bersih & Baik" selected>Bersih & Baik</option>
                        <option value="Kotor">Kotor (Perlu Pembersihan Khusus)</option>
                        <option value="Ada Kerusakan Fasilitas">Ada Kerusakan Fasilitas</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="status_keterlambatan" class="form-label fw-semibold small">Status Keterlambatan</label>
                    <select name="status_keterlambatan" id="status_keterlambatan" class="form-select">
                        <option value="Tepat Waktu" selected>Tepat Waktu</option>
                        <option value="Terlambat">Terlambat</option>
                    </select>
                </div>
            </div>

            <!-- Catatan Pengembalian -->
            <div class="mb-4">
                <label for="catatan" class="form-label fw-semibold small">Catatan / Keterangan</label>
                <textarea name="catatan" id="catatan" rows="3" class="form-control" placeholder="Contoh: AC & Lampu sudah dimatikan, kunci ruangan sudah dikembalikan."></textarea>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex justify-content-between align-items-center pt-2">
                <button type="submit" class="btn btn-primary px-4 fw-bold">
                    <i class="bi bi-check-lg me-1"></i> Simpan Pengembalian
                </button>
                <a href="{{ route('pengembalian-ruangan.index') }}" class="btn btn-outline-secondary px-4 fw-medium">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    let tglRencanaVal = '';

    function fillData() {
        let select = document.getElementById('peminjaman_ruangan_id');
        let selectedOption = select.options[select.selectedIndex];

        if (select.value) {
            document.getElementById('infoBlock').style.display = 'block';
            document.getElementById('nama_peminjam_text').innerText = selectedOption.getAttribute('data-peminjam') || '-';
            document.getElementById('nama_ruangan_text').innerText = selectedOption.getAttribute('data-ruangan') || '-';
            document.getElementById('tgl_pinjam_text').innerText = selectedOption.getAttribute('data-tgl-pinjam') || '-';
            
            tglRencanaVal = selectedOption.getAttribute('data-tgl-rencana') || '';
            document.getElementById('tgl_rencana_text').innerText = tglRencanaVal || '-';

            cekKeterlambatan();
        }
    }

    function cekKeterlambatan() {
        let tglKembaliVal = document.getElementById('tgl_kembali').value;

        if (tglRencanaVal && tglKembaliVal) {
            let tglRencana = new Date(tglRencanaVal);
            let tglReal = new Date(tglKembaliVal);

            let diffTime = tglReal - tglRencana;
            let selisihHari = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

            let statusSelect = document.getElementById('status_keterlambatan');
            if (selisihHari > 0) {
                statusSelect.value = 'Terlambat';
            } else {
                statusSelect.value = 'Tepat Waktu';
            }
        }
    }
</script>
@endsection