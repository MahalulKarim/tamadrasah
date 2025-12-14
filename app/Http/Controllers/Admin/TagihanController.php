<?php

namespace App\Http\Controllers\Admin;

use App\Models\Bayar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
#[Middleware('auth')]                 // wajib login
#[Middleware('level:admin')]          // cek level admin
#[Middleware(SubstituteBindings::class)]
class TagihanController extends Controller
{

    public function tagihan($id)
    {
        $tagihan = DB::table('bayar as b')
            ->leftJoin('pembayaran as p', function ($join) use ($id) {
                $join->on('b.id', '=', 'p.id_bayar')
                    ->where('p.id_santri', $id);
            })
            ->select(
                'b.id as id_bayar',
                'b.nama_bayar',
                'b.nominal as nominal_tagihan',
                'b.deadline',
                'p.tgl_bayar',
                'p.melalui',
                DB::raw('SUM(p.nominal) as total_bayar'),
                DB::raw("
                    CASE 
                        WHEN COUNT(p.id) = 0 THEN 'Belum Bayar'
                        ELSE 'Sudah Bayar'
                    END as status_bayar
                ")
            )
            ->groupBy('b.id', 'b.nama_bayar', 'b.nominal','p.tgl_bayar','p.melalui')
            ->get();

            // dd($tagihan);
       return view('admin.santri.tagihan.index', compact('tagihan','id'));
    }


    public function tagihanCreate($santri_id)
    {
        return view('admin.santri.tagihan.create', compact('santri_id'));
    }
    public function tagihanStore(Request $request, $id)
    {
        $request->validate([
            'nama_tagihan' => 'required|max:100',
            'nominal' => 'required|numeric',
            'deadline' => 'required|date',
            
        ]);

       
        Bayar::create([
            'id_santri' => $id,
            'nama_bayar' => $request->nama_tagihan,
            'nominal' => $request->nominal,
            'deadline' => $request->deadline,
            'tgl_bayar' => $request->tgl_bayar,
            'status' => 'belum validasi'
        ]);

        return redirect()
            ->route('admin.santri.tagihan', $id)
            ->with('success', 'Pembayaran berhasil disimpan');
    }

    public function tagihanEdit($id, $tagihan)
    {
        $tagihan = Bayar::where('id', $tagihan)
            ->where('id_santri', $id)
            ->firstOrFail();

        return view('admin.santri.tagihan.edit', compact('tagihan', 'id'));
    }

    public function tagihanUpdate(Request $request, $id, $tagihan)
    {
        $request->validate([
            'nama_tagihan' => 'required|max:100',
            'nominal' => 'required|numeric',
            'deadline' => 'required|date',
        ]);

        $data = Bayar::where('id', $tagihan)
            ->where('id_santri', $id)
            ->firstOrFail();

        $data->update([
            'nama_bayar' => $request->nama_tagihan,
            'nominal' => $request->nominal,
            'deadline' => $request->deadline,
        ]);

        return redirect()
            ->route('admin.santri.tagihan', $id)
            ->with('success', 'Tagihan berhasil diperbarui');
    }

    public function tagihanDestroy($id, $tagihan)
    {
        $data = Bayar::where('id', $tagihan)
            ->where('id_santri', $id)
            ->firstOrFail();

        $data->delete();

        return redirect()
            ->route('admin.santri.tagihan', $id)
            ->with('success', 'Tagihan berhasil dihapus');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function show(string $id)
    {
        //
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
