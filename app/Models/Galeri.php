<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    protected $fillable = [
        'judul',
        'foto',
        'kegiatan_id',
    ];

    public function kegiatan(){
        return $this->belongsTo(Kegiatan::class);
    }
}
