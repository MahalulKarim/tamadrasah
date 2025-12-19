<?php

namespace App\Http\Controllers\Guru;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class GuruDashboardController extends Controller
{
    //
    public function index()
    {
        $guruId = DB::table('guru')
        ->where('id_user', Auth::id())
        ->value('id'); // ambil 1 kolom saja

        // Pengumuman
        $pengumuman = DB::table('pengumuman')
            ->orderBy('created_at','desc')
            ->limit(5)
            ->get();

        // Cek absen hari ini
        $hariIni = Carbon::today();

        $absenHariIni = DB::table('absensi')
            ->where('id_ust_ustz', $guruId)
            ->whereDate('tanggal', $hariIni)
            ->first();
// dd($absenHariIni);
        return view('guru.dashboard', compact(
            'pengumuman',
            'absenHariIni'
        ));
    }
}
