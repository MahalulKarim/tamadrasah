<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class AbsensiController extends Controller
{
    //
    public function index()
    {
        $absensi = DB::table('absensi')
            ->join('guru', 'guru.id', '=', 'absensi.id_ust_ustz')
            ->select(
                'absensi.*',
                'guru.nama'
            )
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('admin.absensi.index', compact('absensi'));
    }
    public function show($id)
    {
        $absen = DB::table('absensi')
            ->join('guru', 'guru.id', '=', 'absensi.id_ust_ustz')
            ->select(
                'absensi.*',
                'guru.nama'
            )
            ->where('absensi.id', $id)
            ->first();

        abort_if(!$absen, 404);

        return view('admin.absensi.show', compact('absen'));
    }
    public function destroy($id)
    {
        DB::table('absensi')->where('id', $id)->delete();

        return redirect()
            ->route('admin.absensi.index')
            ->with('success', 'Data absensi berhasil dihapus');
    }


}
