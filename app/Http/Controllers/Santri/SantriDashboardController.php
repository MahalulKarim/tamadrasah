<?php

namespace App\Http\Controllers\Santri;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class SantriDashboardController extends Controller
{
    //
    public function index()
    {
         $santriId = DB::table('santri')
        ->where('id_user', Auth::id())
        ->value('id'); // ambil 1 kolom saja

        // Pengumuman
        $pengumuman = DB::table('pengumuman')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Tagihan yang BELUM dibayar
        $tagihan = DB::table('bayar')
            ->whereNotIn('id', function ($q) use ($santriId) {
                $q->select('id_bayar')
                ->from('pembayaran')
                ->where('id_santri', $santriId);
            })
            // ->orderBy('tanggal', 'asc')
            ->get();

        
        return view('santri.dashboard', compact('pengumuman', 'tagihan'));
    }
}
