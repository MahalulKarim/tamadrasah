<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    //
     protected $table = 'kelas'; // singular

    protected $fillable = [
        'nama_kelas'
    ];

   

    public function guru()
    {
        return $this->hasMany(Guru::class, 'id_kelas');
    }
}
