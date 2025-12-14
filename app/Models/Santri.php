<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Santri extends Model
{
    //
     protected $table = 'santri'; // singular

    protected $fillable = [
        'id_user',
        'nis',
        'nama',
        'alamat',
        'jenis_kelamin',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

}
