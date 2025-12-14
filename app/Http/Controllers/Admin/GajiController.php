<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Guru;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
#[Middleware('auth')]                 // wajib login
#[Middleware('level:admin')]          // cek level admin
#[Middleware(SubstituteBindings::class)]
class GajiController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $data = DB::table('gaji')
            ->join('guru', 'guru.id', '=', 'gaji.id_ust_ustz')
            ->leftJoin('absensi', function ($join) use ($bulan, $tahun) {
                $join->on('guru.id', '=', 'absensi.id_ust_ustz')
                    ->whereMonth('absensi.tanggal', $bulan)
                    ->whereYear('absensi.tanggal', $tahun)
                    ->where('absensi.status', 'masuk');
            })
            ->whereMonth('gaji.tanggal', $bulan)
            ->whereYear('gaji.tanggal', $tahun)
            ->select(
                'gaji.id',
                'gaji.tanggal',
                'guru.nama',
                'guru.jenis_kelamin',
                'guru.nominal_gaji',
                DB::raw('COUNT(absensi.id) as total_hadir'),
                'gaji.nominal as total_gaji',
                'gaji.bukti_bayar'
            )
            ->groupBy(
                'gaji.id',
                'gaji.tanggal',
                'guru.nama',
                'guru.jenis_kelamin',
                'guru.nominal_gaji',
                'gaji.nominal',
                'gaji.bukti_bayar'
            )
            ->orderBy('gaji.tanggal', 'desc')
            ->get();

        return view('admin.gaji.index', compact('data', 'bulan', 'tahun'));
    }

    public function create()
    {
         $guru = Guru::get();
        return view('admin.gaji.create', compact('guru'));
    }

    public function getGuru($id)
    {
        $bulan = request('bulan');
        $tahun = request('tahun');

        $guru = DB::table('guru')->where('id', $id)->first();

        if (!$guru) {
            return response()->json(['error' => 'Guru tidak ditemukan'], 404);
        }

       $start = Carbon::create($tahun, $bulan, 1)->startOfMonth();
    $end   = Carbon::create($tahun, $bulan, 1)->endOfMonth();

    $jumlahMasuk = DB::table('absensi')
        ->where('id_ust_ustz', $id)
        ->where('status', 'masuk')
        ->whereBetween('tanggal', [$start, $end])
        ->count();

        return response()->json([
            'nama' => $guru->nama,
            'jabatan' => $guru->jabatan,
            'jenis_kelamin' => $guru->jenis_kelamin,
            'nominal_gaji' => $guru->nominal_gaji,
            'jumlah_masuk' => $jumlahMasuk,
            'total_gaji' => $jumlahMasuk * $guru->nominal_gaji,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_ust_ustz' => 'required|exists:guru,id',
            'bulan' => 'required|numeric|min:1|max:12',
            'tahun' => 'required|numeric|min:2000',
            'bukti_bayar' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $idGuru = $request->id_ust_ustz;
        $bulan  = $request->bulan;
        $tahun  = $request->tahun;

        // ❌ CEK SUDAH DIGAJI ATAU BELUM
        $cek = DB::table('gaji')
            ->where('id_ust_ustz', $idGuru)
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->exists();

        if ($cek) {
            return back()->with('error', 'Gaji bulan ini sudah dibayarkan');
        }

        // 🔢 HITUNG JUMLAH HADIR
        $totalHadir = DB::table('absensi')
            ->where('id_ust_ustz', $idGuru)
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->where('status', 'masuk')
            ->count();

        // Ambil gaji per hari
        $guru = DB::table('guru')->where('id', $idGuru)->first();

        if (!$guru) {
            return back()->with('error', 'Data guru tidak ditemukan');
        }

        $totalGaji = $totalHadir * $guru->nominal_gaji;

        // Upload bukti bayar
        $namaFile = null;
        if ($request->hasFile('bukti_bayar')) {
            $file = $request->file('bukti_bayar');
            $namaFile = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('admin/pembayaran'), $namaFile);
        }

        // 💾 SIMPAN KE TABEL GAJI
        DB::table('gaji')->insert([
            'id_ust_ustz' => $idGuru,
            'tanggal' => now()->toDateString(),
            'nominal' => $totalGaji,
            'bukti_bayar' => $namaFile,
            'melalui' => $request->melalui,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.gaji.index')
            ->with('success', 'Gaji berhasil disimpan');
    }
    public function edit($id)
    {
        $gaji = DB::table('gaji')
            ->join('guru', 'guru.id', '=', 'gaji.id_ust_ustz')
            ->select(
                'gaji.*',
                'guru.nama',
                'guru.jabatan',
                'guru.nominal_gaji'
            )
            ->where('gaji.id', $id)
            ->first();

        if (!$gaji) {
            abort(404);
        }

        // Ambil bulan & tahun dari tanggal gaji
        $bulan = Carbon::parse($gaji->tanggal)->month;
        $tahun = Carbon::parse($gaji->tanggal)->year;

        // Hitung ulang jumlah masuk (REAL TIME)
        $start = Carbon::create($tahun, $bulan, 1)->startOfMonth();
        $end   = Carbon::create($tahun, $bulan, 1)->endOfMonth();

        $jumlahMasuk = DB::table('absensi')
            ->where('id_ust_ustz', $gaji->id_ust_ustz)
            ->where('status', 'masuk')
            ->whereBetween('tanggal', [$start, $end])
            ->count();

        $totalGaji = $jumlahMasuk * $gaji->nominal_gaji;

        return view('admin.gaji.edit', compact(
            'gaji',
            'bulan',
            'tahun',
            'jumlahMasuk',
            'totalGaji'
        ));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'bukti_bayar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $gaji = DB::table('gaji')->where('id', $id)->first();
        if (!$gaji) abort(404);

        $data = [
            'tanggal' => $request->tanggal,
            'melalui' => $request->melalui,
            'updated_at' => now(),
        ];

        if ($request->hasFile('bukti_bayar')) {
            if ($gaji->bukti_bayar && file_exists(public_path('admin/pembayaran/'.$gaji->bukti_bayar))) {
                unlink(public_path('admin/pembayaran/'.$gaji->bukti_bayar));
            }

            $file = $request->file('bukti_bayar');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('admin/pembayaran'), $filename);

            $data['bukti_bayar'] = $filename;
        }

        DB::table('gaji')->where('id', $id)->update($data);

        return redirect()
            ->route('admin.gaji.index')
            ->with('success', 'Gaji berhasil diperbarui');
    }


    public function show($id)
{
    $gaji = DB::table('gaji')
        ->join('guru', 'guru.id', '=', 'gaji.id_ust_ustz')
        ->select(
            'gaji.*',
            'guru.nama',
            'guru.jabatan',
            'guru.nominal_gaji',
            'guru.jenis_kelamin'
        )
        ->where('gaji.id', $id)
        ->first();

    if (!$gaji) abort(404);

    $bulan = Carbon::parse($gaji->tanggal)->month;
    $tahun = Carbon::parse($gaji->tanggal)->year;

    $start = Carbon::create($tahun, $bulan, 1)->startOfMonth();
    $end   = Carbon::create($tahun, $bulan, 1)->endOfMonth();

    $jumlahMasuk = DB::table('absensi')
        ->where('id_ust_ustz', $gaji->id_ust_ustz)
        ->where('status', 'masuk')
        ->whereBetween('tanggal', [$start, $end])
        ->count();

    $totalGaji = $jumlahMasuk * $gaji->nominal_gaji;

    return view('admin.gaji.show', compact(
        'gaji',
        'bulan',
        'tahun',
        'jumlahMasuk',
        'totalGaji'
    ));
}

public function slip($id)
{
    $gaji = DB::table('gaji')
        ->join('guru', 'guru.id', '=', 'gaji.id_ust_ustz')
        ->select(
            'gaji.*',
            'guru.nama',
            'guru.jabatan',
            'guru.nominal_gaji'
        )
        ->where('gaji.id', $id)
        ->first();

    if (!$gaji) abort(404);

    $bulan = Carbon::parse($gaji->tanggal)->month;
    $tahun = Carbon::parse($gaji->tanggal)->year;

    $start = Carbon::create($tahun, $bulan, 1)->startOfMonth();
    $end   = Carbon::create($tahun, $bulan, 1)->endOfMonth();

    $jumlahMasuk = DB::table('absensi')
        ->where('id_ust_ustz', $gaji->id_ust_ustz)
        ->where('status', 'masuk')
        ->whereBetween('tanggal', [$start, $end])
        ->count();

    $totalGaji = $jumlahMasuk * $gaji->nominal_gaji;

    $pdf = Pdf::loadView('admin.gaji.slip', compact(
        'gaji',
        'bulan',
        'tahun',
        'jumlahMasuk',
        'totalGaji'
    ))
          ->setPaper('A4', 'portrait');

    return $pdf->download('slip-gaji.pdf');
}

public function destroy($id)
{
    $gaji = DB::table('gaji')->where('id', $id)->first();

    if (!$gaji) {
        return redirect()
            ->route('admin.gaji.index')
            ->with('error', 'Data gaji tidak ditemukan');
    }
    if ($gaji->bukti_bayar) {
        return redirect()
            ->route('admin.gaji.index')
            ->with('error', 'Gaji yang sudah dibayar tidak bisa dihapus');
    }


    // Hapus file bukti bayar jika ada
    if ($gaji->bukti_bayar) {
        $path = public_path('admin/pembayaran/' . $gaji->bukti_bayar);
        if (file_exists($path)) {
            unlink($path);
        }
    }

    // Hapus data gaji
    DB::table('gaji')->where('id', $id)->delete();

    return redirect()
        ->route('admin.gaji.index')
        ->with('success', 'Data gaji berhasil dihapus');
}

}
