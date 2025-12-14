<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gaji extends Model
{
     protected $table = 'gaji'; // singular

    protected $fillable = [
        'id_ust_ustz',
        'tanggal',
        'nominal',
        'melalui',
        'bukti_bayar',
    ];
}
