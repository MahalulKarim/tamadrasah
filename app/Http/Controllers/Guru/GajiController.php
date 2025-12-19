<?php

namespace App\Http\Controllers\Guru;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class GajiController extends Controller
{
    public function index(Request $request)
{
        $guruId = DB::table('guru')
        ->where('id_user', Auth::id())
        ->value('id'); // ambil 1 kolom saja
    
    $bulan = $request->bulan ?? null;
    $tahun = $request->tahun ?? null;

    $dataGaji = DB::table('gaji')
        ->join('guru', 'guru.id', '=', 'gaji.id_ust_ustz')
        ->select(
            'gaji.id',
            'gaji.tanggal',
            'gaji.nominal',
            'guru.jabatan',
            'guru.nama as guru_nama',
            'gaji.id_ust_ustz'
        )
        ->when($guruId, function ($q) use ($guruId) {
            $q->where('gaji.id_ust_ustz', $guruId);
        })
        ->when($bulan && $tahun, function ($q) use ($bulan, $tahun) {
            $q->whereMonth('gaji.tanggal', $bulan)
              ->whereYear('gaji.tanggal', $tahun);
        })
        ->get();

    // Hitung jumlah hadir per gaji
    foreach ($dataGaji as $item) {
        $item->jumlah_masuk = DB::table('absensi')
            ->where('id_ust_ustz', $item->id_ust_ustz)
            ->where('status', 'masuk')
            ->whereMonth('tanggal', Carbon::parse($item->tanggal)->month)
            ->whereYear('tanggal', Carbon::parse($item->tanggal)->year)
            ->count();

        // total gaji = nominal × jumlah masuk
        $item->total_gaji = $item->nominal * $item->jumlah_masuk;
    }

    return view('guru.gaji.index', compact('dataGaji', 'bulan', 'tahun', 'guruId'));
}

}
