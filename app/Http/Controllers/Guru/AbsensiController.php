<?php

namespace App\Http\Controllers\Guru;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    //
     public function index()
    {
         $guruId = DB::table('guru')
        ->where('id_user', Auth::id())
        ->value('id'); // ambil 1 kolom saja


        $absensi = DB::table('absensi')
            ->where('id_ust_ustz', $guruId)
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('guru.absensi.index', compact('absensi'));
    }
     public function create()
    {
         $guruId = DB::table('guru')
        ->where('id_user', Auth::id())
        ->value('id'); // ambil 1 kolom saja


        // Cek absen hari ini
       $hariIni = Carbon::now('Asia/Jakarta')->toDateString();
        $absenHariIni = DB::table('absensi')
            ->where('id_ust_ustz', $guruId)
            ->whereDate('tanggal', $hariIni)
            ->orderBy('tanggal', 'asc')
            ->get();
            
        // dd($absenHariIni);

        return view('guru.absensi.create', compact('absenHariIni'));
    }

public function store(Request $request)
{

    date_default_timezone_set('Asia/Jakarta');


    $request->validate([
        'status' => 'required|in:masuk,izin,pulang',
        'lokasi' => 'nullable|string|max:225',
        'keterangan' => 'nullable|string',
        'dokumen' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048'
    ]);

    $guruId = DB::table('guru')
        ->where('id_user', Auth::id())
        ->value('id'); // ambil 1 kolom saja

    $hariIni = Carbon::now('Asia/Jakarta')->toDateString();

    $absenHariIni = DB::table('absensi')
        ->where('id_ust_ustz', $guruId)
        ->whereDate('tanggal', $hariIni)
        ->orderBy('tanggal', 'asc')
        ->get();


    $status = $request->status;

    // Logika validasi
    if ($absenHariIni->count() > 0) {
        $lastStatus = $absenHariIni->last()->status;

        if ($lastStatus == 'pulang') {
            return back()->with('error', 'Anda sudah pulang, tidak bisa absen lagi hari ini.');
        }

        if ($lastStatus == 'izin' && $status != 'izin') {
            return back()->with('error', 'Jika Anda mengambil izin, tidak bisa absen masuk atau pulang hari ini.');
        }

        if ($lastStatus == 'masuk' && $status == 'masuk') {
            return back()->with('error', 'Anda sudah absen masuk hari ini.');
        }
    } else {
        if ($status == 'pulang') {
            return back()->with('error', 'Anda belum absen masuk, tidak bisa langsung pulang.');
        }
    }

    $data = [
        'id_ust_ustz' => $guruId,
        'tanggal' => now(),
        'status' => $status,
        'lokasi' => $request->lokasi ?? 'tidak diketahui',
        'keterangan' => $request->keterangan ?? '-',
        'created_at' => now(),
        'updated_at' => now()
    ];

    // dd($data);

    // Upload dokumen jika status izin
    if ($status == 'izin' && $request->hasFile('dokumen')) {
        $file = $request->file('dokumen');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('us/absen'), $filename);
        $data['dok'] = $filename;
    }

    DB::table('absensi')->insert($data);

    return back()->with('success', 'Absen berhasil.');
}


}
