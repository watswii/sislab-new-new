<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman Barang - PTIPD UIN SGD</title>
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
            padding: 25px 35px;
            font-size: 11pt;
            line-height: 1.3;
        }

        /* Hilangkan Header & Footer Otomatis Browser (URL, Tanggal, Jam) */
        @page {
            size: A4 landscape; /* Orientasi lanskap untuk laporan tabel lebar */
            margin: 10mm;
        }

        /* Styling Kop Surat Resmi UIN SGD Bandung */
        .kop-surat {
            position: relative;
            border-bottom: 3px double #000;
            padding-bottom: 8px;
            margin-bottom: 20px;
            width: 100%;
        }

        .logo-uin {
            width: 80px;
            height: auto;
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
        }

        .kop-text {
            text-align: center;
            padding-left: 90px;
            padding-right: 10px;
        }

        .kop-text .instansi-1 {
            font-size: 12pt;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .kop-text .instansi-2 {
            font-size: 13pt;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .kop-text .instansi-3 {
            font-size: 12pt;
            font-weight: bold;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }

        .kop-text .alamat {
            font-size: 8.5pt;
            font-family: Arial, sans-serif;
            line-height: 1.2;
        }

        /* Judul Laporan */
        .judul-laporan {
            text-align: center;
            margin-bottom: 20px;
        }

        .judul-laporan h3 {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            text-decoration: underline;
            margin-bottom: 4px;
        }

        .judul-laporan p {
            font-size: 10pt;
            font-family: Arial, sans-serif;
            color: #333;
        }

        /* Styling Tabel Laporan */
        table.laporan-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 25px;
        }

        table.laporan-table th, 
        table.laporan-table td {
            border: 1px solid #000;
            padding: 6px 8px;
            font-size: 9.5pt;
            vertical-align: top;
        }

        table.laporan-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            font-size: 9pt;
        }

        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }

        ul.item-list {
            margin: 0;
            padding-left: 14px;
        }

        ul.item-list-none {
            list-style-type: none;
            margin: 0;
            padding-left: 0;
        }

        ul li {
            margin-bottom: 2px;
        }

        /* Area Tanda Tangan */
        .ttd-container {
            width: 100%;
            margin-top: 30px;
            page-break-inside: avoid;
        }

        .ttd-table {
            width: 100%;
            border-collapse: collapse;
        }

        .ttd-table td {
            border: none !important;
            padding: 0;
            text-align: center;
            vertical-align: top;
            font-size: 10pt;
        }

        .space-ttd {
            height: 60px;
        }

        /* Tombol Navigasi / Cetak */
        .no-print {
            text-align: center;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 6px 16px;
            font-size: 12px;
            font-family: Arial, sans-serif;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid transparent;
            margin: 0 4px;
        }

        .btn-secondary { background-color: #6c757d; color: #fff; }
        .btn-primary { background-color: #0d6efd; color: #fff; }

        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
        }
    </style>
</head>
<body>

    <!-- Tombol Aksi (Tidak ikut ter-print) -->
    <div class="no-print">
        <button onclick="window.print()" class="btn btn-primary">Cetak / Simpan PDF</button>
        <button onclick="window.close()" class="btn btn-secondary">Tutup</button>
    </div>

    <!-- KOP SURAT RESMI UIN SGD BANDUNG -->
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

    <!-- JUDUL LAPORAN -->
    <div class="judul-laporan">
        <h3>LAPORAN PEMINJAMAN BARANG</h3>
        <p>Sistem Informasi Inventaris & Peminjaman PTIPD</p>
    </div>

    <!-- TABEL REKAPITULASI -->
    <table class="laporan-table">
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="11%">Kode</th>
                <th width="15%">Peminjam</th>
                <th>Nama Barang</th>
                <th width="6%">Qty</th>
                <th width="18%">Asal Ruangan</th>
                <th width="10%">Tgl Pinjam</th>
                <th width="10%">Rencana Kembali</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjamans as $index => $p)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="fw-bold">{{ $p->kode_peminjaman }}</td>
                    <td>{{ $p->nama_peminjam }}</td>
                    <td>
                        <ul class="item-list">
                            @foreach($p->details as $d)
                                <li>{{ $d->barang->nama_barang ?? '-' }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="text-center">
                        <ul class="item-list-none">
                            @foreach($p->details as $d)
                                <li>{{ $d->jumlah }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td>
                        <ul class="item-list-none">
                            @foreach($p->details as $d)
                                <li>{{ $d->ruangan->nama_ruangan ?? '-' }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($p->tgl_pinjam)->translatedFormat('d/m/Y') }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($p->tgl_kembali_rencana)->translatedFormat('d/m/Y') }}</td>
                    <td class="text-center fw-bold">
                        {{ ($p->status == 'Dikembalikan') ? 'Selesai' : $p->status }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center py-3">Tidak ada data peminjaman barang.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- TANDA TANGAN PENANGGUNG JAWAB -->
    <div class="ttd-container">
        <table class="ttd-table">
            <tr>
                <td width="65%"></td>
                <td width="35%">
                    <p>Bandung, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                    <p>Kepala / Admin PTIPD,</p>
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