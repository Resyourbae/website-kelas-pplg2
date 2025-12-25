<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $fillable = [
        'judul',
        'tanggal',
        'deskripsi',
    ];

    public function galeris(){
        return $this->hasMany(Galeri::class);
    }
}
