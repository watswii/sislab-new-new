<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Komponen extends Model
{
    protected $fillable = ['nama_komponen'];

    public function ruangans()
    {
        return $this->belongsToMany(Ruangan::class, 'komponen_ruangan')
                    ->withPivot('jumlah')
                    ->withTimestamps();
    }
}