<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Relasi ke Model Barang
    public function barangs()
    {
        return $this->belongsToMany(Barang::class, 'barang_ruangan')
                    ->withPivot('jumlah')
                    ->withTimestamps();
    }

    // Relasi ke Model Komponen
    public function komponens()
    {
        return $this->belongsToMany(Komponen::class, 'komponen_ruangan')
                    ->withPivot('jumlah')
                    ->withTimestamps();
    }
}