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
        'spesifikasi',
    ];

    // Accessor untuk otomatis menghitung total stok dari semua ruangan
    public function getStokAttribute()
    {
        if ($this->relationLoaded('ruangans')) {
            return $this->ruangans->sum(function ($ruangan) {
                return $ruangan->pivot->jumlah ?? 0;
            });
        }
        return $this->ruangans()->sum('barang_ruangan.jumlah');
    }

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