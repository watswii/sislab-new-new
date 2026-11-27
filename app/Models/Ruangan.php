<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_ruangan',
        'nama_ruangan',
        'lokasi',
        'status',
    ];

    public function barangs()
    {
        return $this->belongsToMany(Barang::class, 'barang_ruangan')->withPivot('jumlah');
    }

    public function komponens()
    {
        return $this->belongsToMany(Komponen::class, 'komponen_ruangan')->withPivot('jumlah');
    }

    public function barangRusaks()
{
    return $this->belongsToMany(Barang::class, 'barang_rusak_ruangan', 'ruangan_id', 'barang_id')
                ->withPivot('jumlah');
}
}