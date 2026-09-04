<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sanksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'peminjaman_id', 'jenis_sanksi', 'jumlah_hari_terlambat',
        'nominal_denda', 'kondisi_akhir_barang', 'deskripsi_kerusakan',
        'bukti_pembayaran_denda', 'foto_barang_pengganti',
        'status_sanksi', 'catatan_verifikasi'
    ];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id');
    }
}