<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
     protected $fillable = [
        'nama_kelas',
        'walikelas',
        'angkatan',
        'motto',
        'foto_kelas',
    ];
}
