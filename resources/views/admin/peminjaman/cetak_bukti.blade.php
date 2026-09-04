<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Peminjaman - {{ $peminjaman->kode_peminjaman }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; margin: 30px; }
        .box { border: 2px solid #333; padding: 25px; border-radius: 8px; max-width: 650px; margin: 0 auto; }
        .header { text-align: center; border-bottom: 2px dashed #666; padding-bottom: 15px; margin-bottom: 20px; }
        .row { margin-bottom: 10px; display: flex; }
        .label { font-weight: bold; width: 180px; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="margin-bottom: 15px; text-align: center;">
        <button onclick="window.print()" style="padding: 8px 15px; cursor: pointer;">Cetak / Simpan PDF</button>
        <button onclick="window.close()" style="padding: 8px 15px; cursor: pointer;">Tutup</button>
    </div>

    <div class="box">
        <div class="header">
            <h3 style="margin:0;">BUKTI PEMINJAMAN BARANG</h3>
            <p style="margin:5px 0 0 0;">Kode: <strong>{{ $peminjaman->kode_peminjaman }}</strong></p>
        </div>

        <div class="row"><div class="label">Nama Peminjam</div>: {{ $peminjaman->nama_peminjam }}</div>
        <div class="row"><div class="label">Nama Barang</div>: {{ $peminjaman->barang->nama_barang ?? $peminjaman->barang->nama ?? '-' }}</div>
        <div class="row"><div class="label">Jumlah Pinjam</div>: {{ $peminjaman->jumlah }} Unit</div>
        <div class="row"><div class="label">Tanggal Pinjam</div>: {{ $peminjaman->tgl_pinjam }}</div>
        <div class="row"><div class="label">Rencana Kembali</div>: {{ $peminjaman->tgl_kembali_rencana }}</div>
        <div class="row"><div class="label">Keperluan</div>: {{ $peminjaman->keperluan }}</div>
        <div class="row"><div class="label">Status</div>: <strong>{{ $peminjaman->status }}</strong></div>

        <br><br>
        <table width="100%" style="text-align: center; margin-top: 40px;">
            <tr>
                <td>Peminjam,<br><br><br><br>( <u>{{ $peminjaman->nama_peminjam }}</u> )</td>
                <td>Petugas / Admin,<br><br><br><br>( ............................ )</td>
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