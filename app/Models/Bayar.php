<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bayar extends Model
{
    //
     protected $table = 'bayar'; // singular

    protected $fillable = [
        'id_santri',
        'nama_bayar',
        'nominal',
        'deadline',
    ];

    public function user()
    {
        return $this->belongsTo(Santri::class, 'id_santri');
    }
}
