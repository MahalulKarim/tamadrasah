<?php

namespace App\Http\Controllers\Santri;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Midtrans\Snap;
use Midtrans\Config;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class PembayaranController extends Controller
{
    //
    public function index()
    {
         $idSantri = DB::table('santri')
        ->where('id_user', Auth::id())
        ->value('id'); // ambil 1 kolom saja
        
        $tagihan = DB::table('bayar as b')
        ->leftJoin('pembayaran as p', function ($join) use ($idSantri) {
            $join->on('b.id', '=', 'p.id_bayar')
                ->where('p.id_santri', $idSantri);
        })
        ->select(
            'b.id as id_bayar',
            'b.nama_bayar',
            'b.nominal as nominal_tagihan',
            'b.deadline',
            'p.melalui',
            'p.tgl_bayar',
            DB::raw('COALESCE(SUM(p.nominal), 0) as total_bayar'),
            DB::raw("
                CASE 
                    WHEN COUNT(p.id) = 0 THEN 'Belum Bayar'
                    ELSE 'Sudah Bayar'
                END as status_bayar
            ")
        )
        ->groupBy(
            'b.id',
            'b.nama_bayar',
            'b.nominal',
            'b.deadline',
            'p.melalui',
            'p.tgl_bayar'
        )
        ->orderBy('b.deadline', 'asc')
        ->get();
        return view('santri.pembayaran.index', compact('tagihan'));
        }

      public function pay(Request $request)
        {
            // 🔐 VALIDASI
            $request->validate([
                'id_bayar' => 'required|array|min:1',
            ]);

            $santri = DB::table('santri')
                ->where('id_user', Auth::id())
                ->first();

            if (!$santri) {
                return back()->with('error', 'Data santri tidak ditemukan');
            }

            // 🔥 AMBIL SEMUA TAGIHAN BERDASARKAN ARRAY ID
            $tagihan = DB::table('bayar')
                ->whereIn('id', $request->id_bayar)
                ->get();

                // dd($tagihan);

            if ($tagihan->isEmpty()) {
                return back()->with('error', 'Tagihan tidak ditemukan');
            }

            // 🔢 TOTAL AMAN DARI DATABASE
            $total = $tagihan->sum('nominal');

            // MIDTRANS CONFIG
            \Midtrans\Config::$serverKey    = config('midtrans.server_key');
            \Midtrans\Config::$isProduction = config('midtrans.is_production');
            \Midtrans\Config::$isSanitized  = true;
            \Midtrans\Config::$is3ds        = true;

            $orderId = 'TAGIHAN-' . $santri->id . '-' . time();

            // 🧾 ITEM DETAILS
        $items = [];
            foreach ($tagihan as $t) {
                $items[] = [
                    'id'       => $t->id,
                    'price'    => (int) $t->nominal, // Pastikan kolom di DB adalah 'nominal'
                    'quantity' => 1,
                    'name'     => substr($t->nama_bayar, 0, 50), // Midtrans membatasi nama item 50 karakter
                ];
            }

            $params = [
                'transaction_details' => [
                    'order_id'     => $orderId,
                    'gross_amount' => (int) $total,
                ],
                'customer_details' => [
                    'first_name' => $santri->nama,
                ],
                'item_details' => $items,
            ];

            $snapToken = \Midtrans\Snap::getSnapToken($params);

            return view('santri.pembayaran.pay', compact(
                'snapToken',
                'tagihan',
                'orderId',
                'total'
            ));
        }



    public function callback(Request $request)
    {
        // Midtrans mengirim data dalam body JSON
        $data = $request->all();
        
        // Log data untuk mengecek apakah callback masuk (Cek di storage/logs/laravel.log)
        \Log::info('Midtrans Callback Masuk:', $data);

        $status = $data['transaction_status'];
        $orderId = $data['order_id'];

        if ($status == 'settlement' || $status == 'capture') {
            // Pecah Order ID: TAGIHAN-3-1766083214
            $parts = explode('-', $orderId);
            $id_santri = $parts[1];

            // Ambil data tagihan dari database berdasarkan ID yang dibayar
            // Karena di result Anda tidak ada item_details, kita harus menyimpannya 
            // atau mengirimnya dengan benar saat awal snap token
            
            // Contoh jika Anda hanya ingin mencatat transaksi utama:
            DB::table('pembayaran')->insert([
                'id_santri'  => $id_santri,
                'kode_bayar' => $orderId,
                'nominal'    => (int)$data['gross_amount'],
                'tgl_bayar'  => now(),
                'melalui'    => $data['payment_type'] ?? 'Midtrans',
                'status'     => 'LUNAS',
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        return response()->json(['status' => 'success']);
    }
    public function finish(Request $request)
    {
        // 1. Ambil data dari request form
        $tagihanIds = $request->tagihan_ids; // array [1, 2, 3, 4]
        $kodeBayar = $request->kode_bayar;   // TAGIHAN-3-1766162647
        $statusMidtrans = $request->status;  // settlement

        // 2. Ambil ID Santri dari kode_bayar (angka di tengah)
        $parts = explode('-', $kodeBayar);
        
          $santri = DB::table('santri')
                ->where('id_user', Auth::id())
                ->first();
            $id_santri = $santri->id;
        // 3. Proses Insert menggunakan Transaction agar aman
        DB::transaction(function () use ($tagihanIds, $id_santri, $kodeBayar) {
            foreach ($tagihanIds as $id_bayar) {
                
                // Ambil nominal tagihan dari tabel 'bayar' untuk dicatat di tabel 'pembayaran'
                $dataTagihan = DB::table('bayar')->where('id', $id_bayar)->first();

                if ($dataTagihan) {
                    DB::table('pembayaran')->insert([
                        'id_santri'  => $id_santri,
                        'id_bayar'   => $id_bayar,
                        'kode_bayar' => $kodeBayar,
                        'nominal'    => $dataTagihan->nominal, // Nominal diambil dari tabel bayar
                        'melalui'    => 'Midtrans',
                        'tgl_bayar'  => now(),
                        'status'     => 'validasi', // Status sesuai permintaan Anda
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);

                    // Opsional: Update status di tabel bayar asal menjadi 'Proses' atau 'Lunas'
                    // DB::table('bayar')->where('id', $id_bayar)->update(['status_bayar' => 'Proses']);
                }
            }
        });

        return redirect()->route('santri.pembayaran.index')->with('success', 'Pembayaran berhasil dikirim dan sedang dalam proses validasi.');
    }

    public function show($id)
    {
        // Jika tidak dipakai, redirect saja ke index
        return redirect()->route('santri.pembayaran.index');
    }
}
