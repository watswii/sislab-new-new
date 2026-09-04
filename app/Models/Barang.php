<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $fillable = [
    'kode_barang',
    'nama_barang',
    'kategori_id',
    'merk',
    'denda_ringan',
    'denda_berat',
    'spesifikasi'
];
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function inventarises()
    {
        return $this->hasMany(Inventaris::class, 'barang_id');
    }
    public function ruangans()
{
    return $this->belongsToMany(Ruangan::class, 'barang_ruangan')
                ->withPivot('jumlah')
                ->withTimestamps();
}
}