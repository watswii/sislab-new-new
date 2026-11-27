<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeminjamanRuangan extends Model
{
    use HasFactory;

    protected $table = 'peminjaman_ruangans';

    // Cukup gunakan $fillable saja ($guarded dihapus)
    protected $fillable = [
        'kode_peminjaman',
        'nama_peminjam',
        'instansi',
        'ruangan_id',
        'tgl_pinjam',
        'tgl_selesai',
        'status',
        'catatan',
    ];

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'ruangan_id');
    }
}