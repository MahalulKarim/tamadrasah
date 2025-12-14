<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
#[Middleware('auth')]                 // wajib login
#[Middleware('level:admin')]          // cek level admin
#[Middleware(SubstituteBindings::class)]
class PembayaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
      $query = DB::table('pembayaran as p')
        ->join('santri as s', 's.id', '=', 'p.id_santri')
        ->join('bayar as b', 'b.id', '=', 'p.id_bayar')
        ->select(
            'p.id',
            'p.kode_bayar',
            'p.melalui',
            's.nama as nama_santri',
            'b.nama_bayar',
            'p.nominal',
            'p.tgl_bayar',
            'p.status',
            'p.created_at'
        );

    // 🔹 FILTER TANGGAL
    if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
        $query->whereBetween('p.tgl_bayar', [
            $request->tanggal_awal,
            $request->tanggal_akhir
        ]);
    }

    $pembayaran = $query
        ->orderBy('p.tgl_bayar', 'desc')
        ->get();
        

    return view('admin.pembayaran.index', compact('pembayaran'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show( $id)
    {
       $pembayaran = DB::table('pembayaran as p')
        ->join('santri as s', 's.id', '=', 'p.id_santri')
        ->join('bayar as b', 'b.id', '=', 'p.id_bayar')
        ->select(
            'p.id',
            's.nama as nama_santri',
            's.nis',
            's.alamat',
            's.jenis_kelamin',
            'b.nama_bayar',
            'b.nominal as nominal_tagihan',
            'p.nominal as nominal_dibayar',
            'p.tgl_bayar',
            'p.status',
            'p.bukti_bayar',
            'p.created_at',
            'p.melalui'
        )
        ->where('p.id', $id)
        ->first();

        abort_if(!$pembayaran, 404);

        return view('admin.pembayaran.show', compact('pembayaran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
