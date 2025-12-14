<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensi'; // singular

    protected $fillable = [
         'id_ust_ustz',
        'tanggal',
        'status',
        'lokasi',
        'keterangan',
        'dok',
        
    ];
}
