<?php

namespace App\Http\Controllers\Admin;

use App\Models\Pengeluaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
#[Middleware('auth')]                 // wajib login
#[Middleware('level:admin')]          // cek level admin
#[Middleware(SubstituteBindings::class)]
class PengeluaranController extends Controller
{
    public function index(Request $request)
    {
        $tanggalAwal  = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;

        // ================= PENGELUARAN =================
        $pengeluaran = DB::table('pengeluaran')
            ->select(
                DB::raw("'pengeluaran' COLLATE utf8mb4_0900_ai_ci as tipe"),
                'id',
                'tanggal',
                'nominal',
                'bukti_bayar',
                DB::raw("nama_pengeluaran COLLATE utf8mb4_0900_ai_ci as nama_bayar"),
                DB::raw("nama_pengeluaran COLLATE utf8mb4_0900_ai_ci as penerima")
            )
            ->when($tanggalAwal && $tanggalAkhir, function ($q) use ($tanggalAwal, $tanggalAkhir) {
                $q->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir]);
            });

        // ================= GAJI =================
        $gaji = DB::table('gaji')
            ->join('guru', 'guru.id', '=', 'gaji.id_ust_ustz')
            ->select(
                DB::raw("'gaji' COLLATE utf8mb4_0900_ai_ci as tipe"),
                'gaji.id',
                'gaji.tanggal',
                'gaji.nominal',
                'gaji.bukti_bayar',
                DB::raw("
                    CASE 
                        WHEN guru.jenis_kelamin = 'L' 
                        THEN 'Gaji Ustadz' 
                        ELSE 'Gaji Ustadzah' 
                    END COLLATE utf8mb4_0900_ai_ci as nama_bayar
                "),
                DB::raw("guru.nama COLLATE utf8mb4_0900_ai_ci as penerima")
            )
            ->when($tanggalAwal && $tanggalAkhir, function ($q) use ($tanggalAwal, $tanggalAkhir) {
                $q->whereBetween('gaji.tanggal', [$tanggalAwal, $tanggalAkhir]);
            });

        // ================= UNION =================
        $data = $pengeluaran
            ->unionAll($gaji)
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('admin.pengeluaran.index', compact('data'));
    }

    public function create()
    {
        return view('admin.pengeluaran.create');
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'nama_pengeluaran' => 'required|max:100',
            'nominal' => 'required|numeric',
            'tgl_bayar' => 'required|date',
            'penerima' => 'required',
            'bukti_bayar' => 'nullable|image|mimes:jpg,jpeg,png'
        ]);

        $namaFile = null;

        if ($request->hasFile('bukti_bayar')) {
            $file = $request->file('bukti_bayar');
            $namaFile = time().'_'.$file->getClientOriginalName();

            // ⬇️ SIMPAN LANGSUNG KE PUBLIC
            $file->move(public_path('admin/pembayaran'), $namaFile);
        }

        Pengeluaran::create([
            'nama_pengeluaran' => $request->nama_pengeluaran,
            'nominal' => $request->nominal,
            'tanggal' => $request->tgl_bayar,
            'penerima' => $request->penerima,
            'bukti_bayar' => $namaFile
        ]);

        return redirect()
            ->route('admin.pengeluaran.index')
            ->with('success','Pengeluaran berhasil disimpan');
    }

    public function edit($id)
    {
        $pengeluaran = Pengeluaran::findOrFail($id);
        return view('admin.pengeluaran.edit', compact('pengeluaran'));
    }

    public function update(Request $request, $id)
    {
        $pengeluaran = Pengeluaran::findOrFail($id);

        $request->validate([
            'nama_pengeluaran' => 'required|max:100',
            'nominal' => 'required|numeric',
            'tgl_bayar' => 'required|date',
            'penerima' => 'required',
            'bukti_bayar' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        // Update data utama
        $pengeluaran->update([
            'nama_pengeluaran' => $request->nama_pengeluaran,
            'nominal' => $request->nominal,
            'tanggal' => $request->tgl_bayar,
            'penerima' => $request->penerima,
        ]);

        // Jika upload bukti baru
        if ($request->hasFile('bukti_bayar')) {

            // Hapus bukti lama
            if ($pengeluaran->bukti_bayar) {
                $oldPath = public_path('admin/pembayaran/'.$pengeluaran->bukti_bayar);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            // Upload bukti baru
            $file = $request->file('bukti_bayar');
            $namaFile = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('admin/pembayaran'), $namaFile);

            $pengeluaran->bukti_bayar = $namaFile;
            $pengeluaran->save();
        }

        return redirect()
            ->route('admin.pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil diperbarui');
    }

    public function destroy($id)
    {
        $pengeluaran = Pengeluaran::findOrFail($id);

        if ($pengeluaran->bukti_bayar) {
            $path = public_path('admin/pembayaran/' . $pengeluaran->bukti_bayar);

            if (File::exists($path)) {
                File::delete($path);
            }
        }

        $pengeluaran->delete();

        return redirect()
            ->route('admin.pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil dihapus');
    }

    public function show($id)
    {
        $pengeluaran = Pengeluaran::findOrFail($id);
        return view('admin.pengeluaran.show', compact('pengeluaran'));
    }
}
