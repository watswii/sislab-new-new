@extends('layouts.app')

@section('content')
<div class="container-fluid px-3 py-2">
    <div class="card border shadow-sm rounded-4 p-4" style="max-width: 900px; margin: 0 auto;">
        <h6 class="fw-bold text-primary mb-4"><i class="bi bi-bookmark me-2"></i>Form Peminjaman Ruangan</h6>

        <form action="{{ route('peminjaman-ruangan.store') }}" method="POST">
            @csrf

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
                    <input type="text" name="nama_peminjam" class="form-control" placeholder="Masukkan nama peminjam *" value="{{ old('nama_peminjam') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Instansi Peminjam</label>
                    <input type="text" name="instansi" class="form-control" placeholder="Masukkan instansi / unit" value="{{ old('instansi') }}">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small">Pilih Ruangan <span class="text-danger">*</span></label>
                <div class="table-responsive border rounded-3">
                    <table class="table align-middle mb-0" id="ruanganFormTable">
                        <thead>
                            <tr>
                                <th style="width: 50%;">Nama Ruangan</th>
                                <th style="width: 50%;">Status Ketersediaan</th>
                            </tr>
                        </thead>
                        <tbody id="ruanganRows">
                            <tr>
                                <td>
                                    <select name="ruangan_id" class="form-select select-ruangan" required>
                                        <option value="">-- Pilih Ruangan --</option>
                                        @foreach($ruangans as $r)
                                            <option value="{{ $r->id }}" {{ old('ruangan_id') == $r->id ? 'selected' : '' }}>
                                                {{ $r->nama_ruangan ?? $r->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <span class="badge bg-secondary rounded-pill px-3 py-2 status-badge">Pilih tanggal terlebih dahulu</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Tanggal Pinjam <span class="text-danger">*</span></label>
                    <input type="date" name="tgl_pinjam" id="tgl_pinjam" class="form-control" value="{{ old('tgl_pinjam') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Tanggal Selesai <span class="text-danger">*</span></label>
                    <input type="date" name="tgl_selesai" id="tgl_selesai" class="form-control" value="{{ old('tgl_selesai') }}" required>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4">
                <button type="submit" class="btn btn-primary px-4 rounded-2 fw-bold">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Simpan Peminjaman
                </button>
                <a href="{{ route('peminjaman-ruangan.index') }}" class="btn btn-outline-secondary px-4 rounded-2">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tglPinjam = document.getElementById('tgl_pinjam');
        const tglSelesai = document.getElementById('tgl_selesai');
        const ruanganContainer = document.getElementById('ruanganRows');

        function checkKetersediaanAll() {
            const rows = ruanganContainer.querySelectorAll('tr');
            rows.forEach(row => {
                const select = row.querySelector('.select-ruangan');
                const badge = row.querySelector('.status-badge');

                if (tglPinjam.value && tglSelesai.value && select.value) {
                    badge.className = 'badge bg-info text-dark rounded-pill px-3 py-2 status-badge';
                    badge.innerText = 'Mengecek...';

                    fetch(`{{ route('peminjaman-ruangan.check') }}?tgl_pinjam=${tglPinjam.value}&tgl_selesai=${tglSelesai.value}&ruangan_id=${select.value}`)
                        .then(res => res.json())
                        .then(data => {
                            if (data.status === 'Tersedia') {
                                badge.className = 'badge bg-success rounded-pill px-3 py-2 status-badge';
                                badge.innerText = 'Tersedia';
                            } else if (data.status === 'Tidaksedia') {
                                badge.className = 'badge bg-danger rounded-pill px-3 py-2 status-badge';
                                badge.innerText = 'Tidak Tersedia';
                            } else {
                                badge.className = 'badge bg-secondary rounded-pill px-3 py-2 status-badge';
                                badge.innerText = data.status || 'Pilih tanggal terlebih dahulu';
                            }
                        })
                        .catch(() => {
                            badge.className = 'badge bg-secondary rounded-pill px-3 py-2 status-badge';
                            badge.innerText = 'Gagal memuat status';
                        });
                } else {
                    badge.className = 'badge bg-secondary rounded-pill px-3 py-2 status-badge';
                    badge.innerText = 'Pilih tanggal & ruangan terlebih dahulu';
                }
            });
        }

        tglPinjam.addEventListener('change', checkKetersediaanAll);
        tglSelesai.addEventListener('change', checkKetersediaanAll);
        ruanganContainer.addEventListener('change', function(e) {
            if (e.target.classList.contains('select-ruangan')) {
                checkKetersediaanAll();
            }
        });

        // Panggil langsung saat halaman pertama diproses (bermanfaat jika old() value terisi)
        if (tglPinjam.value && tglSelesai.value) {
            checkKetersediaanAll();
        }
    });
</script>
@endsection