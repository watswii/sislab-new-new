<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventaris extends Model
{
    use HasFactory;

    protected $table = 'inventarises';
    
    protected $fillable = [
        'barang_id', 'ruangan_id', 'stok_total', 'stok_tersedia', 'kondisi', 'keterangan'
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'ruangan_id');
    }

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class, 'inventaris_id');
    }
}