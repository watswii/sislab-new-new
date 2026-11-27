<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Peminjaman - {{ $peminjaman->kode_peminjaman }}</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Times New Roman", Times, serif;
            color: #000;
            background-color: #fff;
            padding: 30px 50px;
            font-size: 13px;
            line-height: 1.4;
        }

        /* Styling Kop Surat Resmi UIN */
        .kop-surat {
            position: relative;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 25px;
            width: 100%;
        }

        .logo-uin {
            width: 85px;
            height: auto;
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
        }

        .kop-text {
            text-align: center;
            padding-left: 90px;
            padding-right: 10px;
        }

        .kop-text .instansi-1 {
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .kop-text .instansi-2 {
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .kop-text .instansi-3 {
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .kop-text .alamat {
            font-size: 9.5px;
            font-family: Arial, sans-serif;
            line-height: 1.3;
        }

        /* Judul Dokumen */
        .judul-dokumen {
            text-align: center;
            margin-bottom: 25px;
        }

        .judul-dokumen h4 {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            text-decoration: underline;
            margin-bottom: 4px;
        }

        .judul-dokumen .kode-bukti {
            font-size: 12px;
            font-family: Arial, sans-serif;
        }

        /* Table Information */
        .table-info {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }

        .table-info td {
            padding: 4px 0;
            vertical-align: top;
            font-size: 13px;
        }

        .fw-bold { font-weight: bold; }
        .text-uppercase { text-transform: uppercase; }

        /* Detail Table */
        .section-title {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .table-detail {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .table-detail th, .table-detail td {
            border: 1px solid #000;
            padding: 7px 10px;
            font-size: 12px;
        }

        .table-detail th {
            background-color: #f8f9fa;
            text-align: center;
            font-weight: bold;
        }

        .text-center { text-align: center; }

        /* Layout Tanda Tangan */
        .ttd-container {
            width: 100%;
            margin-top: 40px;
        }

        .ttd-table {
            width: 100%;
            border-collapse: collapse;
        }

        .ttd-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            font-size: 13px;
        }

        .space-ttd {
            height: 70px;
        }

        /* Tombol Aksi */
        .no-print {
            text-align: center;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 6px 14px;
            font-size: 12px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid transparent;
            margin: 0 4px;
        }

        .btn-secondary { background-color: #6c757d; color: white; }
        .btn-primary { background-color: #0d6efd; color: white; }

        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
        }
    </style>
</head>
<body>

    <!-- Tombol Aksi (Tidak Ikut Terprint) -->
    <div class="no-print">
        <button onclick="window.history.back()" class="btn btn-secondary">&larr; Kembali</button>
        <button onclick="window.print()" class="btn btn-primary">Cetak / Simpan PDF</button>
    </div>

    <!-- KOP SURAT UIN SUNAN GUNUNG DJATI BANDUNG -->
    <div class="kop-surat">
        <img src="{{ asset('images/logo-uin.png') }}" alt="Logo UIN" class="logo-uin" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/8/8e/Logo_UIN_Sunan_Gunung_Djati_Bandung.png'">
        
        <div class="kop-text">
            <div class="instansi-1">KEMENTERIAN AGAMA REPUBLIK INDONESIA</div>
            <div class="instansi-2">UNIVERSITAS ISLAM NEGERI</div>
            <div class="instansi-2">SUNAN GUNUNG DJATI BANDUNG</div>
            <div class="instansi-3">PUSAT TEKNOLOGI INFORMASI DAN PANGKALAN DATA</div>
            <p class="alamat">
                Jalan A.H. Nasution No. 105 Cipadung Bandung 40614 Telepon (022) 7800525 Fax. (022) 7803936<br>
                Website: www.uinsgd.ac.id e-mail: ptipd@uinsgd.ac.id
            </p>
        </div>
    </div>

    <!-- JUDUL DOKUMEN -->
    <div class="judul-dokumen">
        <h4>BUKTI PEMINJAMAN BARANG</h4>
        <div class="kode-bukti">
            Kode Transaksi : <strong>{{ $peminjaman->kode_peminjaman }}</strong>
        </div>
    </div>

    <!-- INFORMASI PEMINJAM -->
    <table class="table-info">
        <tr>
            <td width="22%" class="fw-bold">Nama Peminjam</td>
            <td width="2%">:</td>
            <td>{{ $peminjaman->nama_peminjam }}</td>
        </tr>
        <tr>
            <td class="fw-bold">Instansi / Unit</td>
            <td>:</td>
            <td>{{ $peminjaman->instansi ?? '-' }}</td>
        </tr>
        <tr>
            <td class="fw-bold">Tanggal Pinjam</td>
            <td>:</td>
            <td>{{ \Carbon\Carbon::parse($peminjaman->tgl_pinjam)->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td class="fw-bold">Rencana Kembali</td>
            <td>:</td>
            <td>{{ \Carbon\Carbon::parse($peminjaman->tgl_kembali_rencana)->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td class="fw-bold">Keperluan / Keterangan</td>
            <td>:</td>
            <td>{{ $peminjaman->keperluan ?? '-' }}</td>
        </tr>
        <tr>
            <td class="fw-bold">Status Transaksi</td>
            <td>:</td>
            <td><span class="fw-bold text-uppercase">{{ $peminjaman->status }}</span></td>
        </tr>
    </table>

    <!-- DAFTAR BARANG YANG DIPINJAM -->
    <div class="section-title">Daftar Barang Dipinjam:</div>
    <table class="table-detail">
        <thead>
            <tr>
                <th width="8%">No</th>
                <th width="35%">Asal Ruangan</th>
                <th>Nama Barang</th>
                <th width="15%">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjaman->details as $idx => $d)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>{{ $d->ruangan->nama_ruangan ?? $d->ruangan->nama ?? '-' }}</td>
                    <td>{{ $d->barang->nama_barang ?? $d->barang->nama ?? '-' }}</td>
                    <td class="text-center">{{ $d->jumlah }} Unit</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Tidak ada rincian barang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- BLOK TANDA TANGAN -->
    <div class="ttd-container">
        <table class="ttd-table">
            <tr>
                <td>
                    <p>Peminjam,</p>
                    <div class="space-ttd"></div>
                    <p class="fw-bold">( {{ $peminjaman->nama_peminjam }} )</p>
                </td>
                <td>
                    <p>Bandung, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                    <p>Petugas PTIPD,</p>
                    <div class="space-ttd"></div>
                    <p class="fw-bold">( {{ auth()->user()->name ?? 'Admin PTIPD' }} )</p>
                </td>
            </tr>
        </table>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>