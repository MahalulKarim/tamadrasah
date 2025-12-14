<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\LevelMiddleware;
use Illuminate\Routing\Attributes\Middleware;
use Illuminate\Routing\Middleware\SubstituteBindings;

#[Middleware('auth')]                 // wajib login
#[Middleware('level:admin')]          // cek level admin
#[Middleware(SubstituteBindings::class)]
class AdminDashboardController extends Controller
{
    public function index()
    {

        // TOTAL PEMASUKAN (Pembayaran Santri)
    $totalPemasukan = DB::table('pembayaran')
        ->whereNotNull('tgl_bayar')
        ->sum('nominal');

    // TOTAL PENGELUARAN NON GAJI
    $totalPengeluaran = DB::table('pengeluaran')->sum('nominal');

    // TOTAL GAJI
    $totalGaji = DB::table('gaji')->sum('nominal');

    // TOTAL PENGELUARAN KESELURUHAN
    $totalKeluar = $totalPengeluaran + $totalGaji;

    // TOTAL PENGUMUMAN
    $totalPengumuman = DB::table('pengumuman')->count();

    // TOTAL USTADZ / USTADZAH
    $totalGuru = DB::table('guru')->count();

    // TOTAL SANTRI
    $totalSantri = DB::table('santri')->count();

    return view('admin.dashboard', compact(
        'totalPemasukan',
        'totalKeluar',
        'totalPengumuman',
        'totalGuru',
        'totalSantri'
    ));

        // return view('admin.dashboard', [
        //     'user' => Auth::user()
        // ]);
    }

    public function profile()
    {
        return view('admin.profile', [
            'user' => Auth::user()
        ]);
    }
}
