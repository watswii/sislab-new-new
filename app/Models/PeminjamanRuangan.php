<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeminjamanRuangan extends Model
{
    use HasFactory;

    protected $table = 'peminjaman_ruangans';

    protected $fillable = [
        'kode_peminjaman',
        'user_id',
        'ruangan_id',
        'tgl_pinjam',
        'jam_mulai',
        'jam_selesai',
        'keperluan',
        'status',
        'alasan_penolakan',
    ];

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'ruangan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}