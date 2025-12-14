<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Exports\LaporanKeuanganExport;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    private function getLaporan(Request $request)
    {
        $jenis  = $request->jenis;
        $dari   = $request->dari;
        $sampai = $request->sampai;

        // ================= MASUK
        $masuk = DB::table('pembayaran')
            ->join('santri', 'santri.id', '=', 'pembayaran.id_santri')
            ->select(
                DB::raw("'Masuk' COLLATE utf8mb4_unicode_ci as jenis"),
                'pembayaran.tgl_bayar as tanggal',
                'pembayaran.nominal',
                DB::raw("'Pembayaran Santri' COLLATE utf8mb4_unicode_ci as nama_transaksi"),
                DB::raw("santri.nama COLLATE utf8mb4_unicode_ci as penerima")
            )
            ->whereNotNull('pembayaran.tgl_bayar');

        // ================= PENGELUARAN
        $pengeluaran = DB::table('pengeluaran')
            ->select(
                DB::raw("'Keluar' COLLATE utf8mb4_unicode_ci as jenis"),
                'tanggal',
                'nominal',
                DB::raw("nama_pengeluaran COLLATE utf8mb4_unicode_ci as nama_transaksi"),
                DB::raw("nama_pengeluaran COLLATE utf8mb4_unicode_ci as penerima")
            );

        // ================= GAJI
        $gaji = DB::table('gaji')
            ->join('guru', 'guru.id', '=', 'gaji.id_ust_ustz')
            ->select(
                DB::raw("'Keluar' COLLATE utf8mb4_unicode_ci as jenis"),
                'gaji.tanggal',
                'gaji.nominal',
                DB::raw("
                    CASE 
                        WHEN guru.jenis_kelamin = 'L'
                        THEN 'Gaji Ustadz'
                        ELSE 'Gaji Ustadzah'
                    END COLLATE utf8mb4_unicode_ci as nama_transaksi
                "),
                DB::raw("guru.nama COLLATE utf8mb4_unicode_ci as penerima")
            );

        // ================= FILTER TANGGAL
        if ($dari && $sampai) {
            $start = Carbon::parse($dari)->startOfDay();
            $end   = Carbon::parse($sampai)->endOfDay();

            $masuk->whereBetween('pembayaran.tgl_bayar', [$start, $end]);
            $pengeluaran->whereBetween('tanggal', [$start, $end]);
            $gaji->whereBetween('gaji.tanggal', [$start, $end]);
        }

        // ================= UNION
        $union = $masuk
            ->unionAll($pengeluaran)
            ->unionAll($gaji);

        // ================= FILTER JENIS
        $query = DB::query()->fromSub($union, 'laporan');

        if ($jenis) {
            $query->where('jenis', $jenis);
        }

        return $query
            ->orderBy('tanggal', 'desc')
            ->get();
    }



 public function index(Request $request)
{
    $jenis  = $request->jenis;
    $dari   = $request->dari;
    $sampai = $request->sampai;

    // ================= MASUK
    $masuk = DB::table('pembayaran')
        ->join('santri', 'santri.id', '=', 'pembayaran.id_santri')
        ->select(
            DB::raw("'Masuk' COLLATE utf8mb4_unicode_ci as jenis"),
            'pembayaran.tgl_bayar as tanggal',
            'pembayaran.nominal',
            DB::raw("'Pembayaran Santri' COLLATE utf8mb4_unicode_ci as nama_transaksi"),
            DB::raw("santri.nama COLLATE utf8mb4_unicode_ci as penerima")
        )
        ->whereNotNull('pembayaran.tgl_bayar');

    // ================= PENGELUARAN
    $pengeluaran = DB::table('pengeluaran')
        ->select(
            DB::raw("'Keluar' COLLATE utf8mb4_unicode_ci as jenis"),
            'tanggal',
            'nominal',
            DB::raw("nama_pengeluaran COLLATE utf8mb4_unicode_ci as nama_transaksi"),
            DB::raw("nama_pengeluaran COLLATE utf8mb4_unicode_ci as penerima")
        );

    // ================= GAJI
    $gaji = DB::table('gaji')
        ->join('guru', 'guru.id', '=', 'gaji.id_ust_ustz')
        ->select(
            DB::raw("'Keluar' COLLATE utf8mb4_unicode_ci as jenis"),
            'gaji.tanggal',
            'gaji.nominal',
            DB::raw("
                CASE 
                    WHEN guru.jenis_kelamin = 'L'
                    THEN 'Gaji Ustadz'
                    ELSE 'Gaji Ustadzah'
                END COLLATE utf8mb4_unicode_ci as nama_transaksi
            "),
            DB::raw("guru.nama COLLATE utf8mb4_unicode_ci as penerima")
        );

    // ================= FILTER TANGGAL
    if ($dari && $sampai) {
        $masuk->whereBetween('pembayaran.tgl_bayar', [$dari, $sampai]);
        $pengeluaran->whereBetween('tanggal', [$dari, $sampai]);
        $gaji->whereBetween('gaji.tanggal', [$dari, $sampai]);
    }

    // ================= UNION
    $union = $masuk
        ->unionAll($pengeluaran)
        ->unionAll($gaji);

    // ================= FILTER JENIS (DI LUAR UNION)
    $laporanQuery = DB::query()->fromSub($union, 'laporan');

    if ($jenis) {
        $laporanQuery->where('jenis', $jenis);
    }

    $laporan = $laporanQuery
        ->orderBy('tanggal', 'desc')
        ->get();

    // ================= TOTAL
    $totalMasuk  = $laporan->where('jenis', 'Masuk')->sum('nominal');
    $totalKeluar = $laporan->where('jenis', 'Keluar')->sum('nominal');

    return view('admin.laporan.index', compact(
        'laporan',
        'totalMasuk',
        'totalKeluar'
    ));
}

public function pdf(Request $request)
    {
        $laporan = $this->getLaporan($request);

        $totalMasuk  = $laporan->where('jenis', 'Masuk')->sum('nominal');
        $totalKeluar = $laporan->where('jenis', 'Keluar')->sum('nominal');

        $pdf = Pdf::loadView(
            'admin.laporan.pdf',
            compact('laporan','totalMasuk','totalKeluar')
        )->setPaper('A4', 'landscape');

        return $pdf->download('laporan-keuangan.pdf');
    }

public function excel(Request $request)
{
    $laporan = $this->getLaporan($request);

    return Excel::download(
        new LaporanKeuanganExport($laporan),
        'laporan-keuangan.xlsx'
    );
}



}
