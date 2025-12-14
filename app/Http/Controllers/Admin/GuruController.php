<?php

namespace App\Http\Controllers\Admin;

use Auth;
use App\Models\Guru;
use App\Models\User;
use App\Models\Kelas;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

#[Middleware('auth')]
#[Middleware('level:admin')]
class GuruController extends Controller
{
    public function index()
    {
        $data = Guru::get();
        return view('admin.guru.index', compact('data'));
    }

    public function create()
    {
       
        return view('admin.guru.create');
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
           
            'nama'          => 'required',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|min:8',
            'jabatan'      => 'required',
            'norek'      => 'required',
            'nominal_gaji'      => 'required',
            'alamat'        => 'nullable',
            'jenis_kelamin' => 'required|in:L,P',
        ]);

        // 1. Buat User terlebih dahulu
        $user = User::create([
            'name'  => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'level' => 2, // guru
        ]);

        
        // 2. Simpan ke tabel guru
        Guru::create([
            'id_user'       => $user->id,
            'jabatan'      => $request->jabatan,
            'nominal_gaji'      => $request->nominal_gaji,
            'no_rek'      => $request->norek,          
            'nama'          => $request->nama,
            'alamat'        => $request->alamat,
            'jenis_kelamin' => $request->jenis_kelamin,
        ]);

        return redirect()->route('admin.guru.index')->with('success', 'Ust/Ustz berhasil ditambahkan.');
    }
    public function edit($id)
{
    $guru = Guru::with('user')->findOrFail($id);
    

    return view('admin.guru.edit', compact('guru'));
}

public function update(Request $request, $id)
{
   
    $guru = Guru::findOrFail($id);
    $user = $guru->user;

    $request->validate([
        'nama'          => 'required',
        'norek'        => 'required',
        'email'         => 'required|email|unique:users,email,'.$user->id,
        'password'      => 'nullable|min:8',
        'jabatan'       => 'required',
        'nominal_gaji'  => 'required',
        'alamat'        => 'nullable',
        'jenis_kelamin' => 'required|in:L,P',
    ]);

    // Update user
    $user->update([
        'name'  => $request->nama,
        'email' => $request->email,
    ]);

    if ($request->password) {
        $user->update([
            'password' => Hash::make($request->password),
        ]);
    }

    // Update guru
    $guru->update([
        'no_rek'           => $request->norek,
        'nominal_gaji'           => $request->nominal_gaji,
        'jabatan'           => $request->jabatan,
        'nama'          => $request->nama,
        'alamat'        => $request->alamat,
        'jenis_kelamin' => $request->jenis_kelamin,
    ]);

    return redirect()->route('admin.guru.index')->with('success', 'Data Ust/Ustz berhasil diperbarui.');
}

public function destroy($id)
{
    $guru = Guru::findOrFail($id);

    // Simpan id user sebelum menghapus guru
    $user_id = $guru->id_user;

    // Hapus data guru
    $guru->delete();

    // Hapus user yang terkait
    User::where('id', $user_id)->delete();

    return redirect()->route('admin.guru.index')
        ->with('success', 'Data Ust/Ustz berhasil dihapus.');
}

}