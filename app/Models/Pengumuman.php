<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    //
    protected $table = 'pengumuman'; // ← agar tidak dijamakkan
    protected $fillable = ['judul', 'isi'];
}
