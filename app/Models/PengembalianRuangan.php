<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengembalianRuangan extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function peminjamanRuangan()
    {
        return $table = $this->belongsTo(PeminjamanRuangan::class, 'peminjaman_ruangan_id');
    }
}