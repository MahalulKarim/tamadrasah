<?php

namespace App\Http\Controllers\Santri;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class PengumumanController extends Controller
{
    //
    public function index()
    {
        $data = DB::table('pengumuman')->get();

        

        return view('santri.pengumuman.index', compact('data'));
    }
    public function show($id)
    {
        $pengumuman = DB::table('pengumuman')->find($id);

        if (!$pengumuman) abort(404);

        return view('santri.pengumuman.show', compact('pengumuman'));
    }
}
