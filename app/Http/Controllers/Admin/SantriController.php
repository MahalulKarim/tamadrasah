<?php

namespace App\Http\Controllers\Admin;


use App\Models\User;
use App\Models\Santri;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;


#[Middleware('auth')]
#[Middleware('level:admin')]
class SantriController extends Controller
{
    public function index()
    {
        $data = Santri::get();
        return view('admin.santri.index', compact('data'));
    }

    public function create()
    {
       
        return view('admin.santri.create');
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
           
            'nama'          => 'required',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|min:8',
            'nis'      => 'required',
            'alamat'        => 'nullable',
            'jenis_kelamin' => 'required|in:L,P',
        ]);

        // 1. Buat User terlebih dahulu
        $user = User::create([
            'name'  => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'level' => 3, // guru
        ]);

        
        // 2. Simpan ke tabel guru
        Santri::create([
            'id_user'       => $user->id,
            'nis'           => $request->nis,          
            'nama'          => $request->nama,
            'alamat'        => $request->alamat,
            'jenis_kelamin' => $request->jenis_kelamin,
        ]);

        return redirect()->route('admin.santri.index')->with('success', 'Santri berhasil ditambahkan.');
    }
    public function edit($id)
{
    $santri = Santri::with('user')->findOrFail($id);
    

    return view('admin.santri.edit', compact('santri'));
}

public function update(Request $request, $id)
{
   
    $santri = Santri::findOrFail($id);
    $user = $santri->user;

    $request->validate([
            'nama'          => 'required',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'nullable|min:8',
            'nis'      => 'required',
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
    $santri->update([
        'nis'           => $request->nis,
        'nama'          => $request->nama,
        'alamat'        => $request->alamat,
        'jenis_kelamin' => $request->jenis_kelamin,
    ]);

    return redirect()->route('admin.santri.index')->with('success', 'Data Santri berhasil diperbarui.');
}

public function destroy($id)
{
    $santri = Santri::findOrFail($id);

    // Simpan id user sebelum menghapus guru
    $user_id = $santri->id_user;

    // Hapus data guru
    $santri->delete();

    // Hapus user yang terkait
    User::where('id', $user_id)->delete();

    return redirect()->route('admin.santri.index')
        ->with('success', 'Data Santri berhasil dihapus.');
}
}
