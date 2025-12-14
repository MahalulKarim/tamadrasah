<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    //
    protected $table = 'pembayar'; // singular

    protected $fillable = [
        'id_santri',
        'id_bayar',
        'nominal',
        'bukti_bayar',
        'tgl_bayar',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(Bayar::class, 'id_bayar');
    }
}
