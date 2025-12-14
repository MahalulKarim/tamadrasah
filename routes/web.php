<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\GajiController as AdminGaji;
use App\Http\Controllers\Admin\GuruController as AdminGuru;
use App\Http\Controllers\Admin\SantriController as AdminSantri;
use App\Http\Controllers\Admin\AbsensiController as AdminAbsensi;
use App\Http\Controllers\Admin\LaporanController as AdminLaporan;
use App\Http\Controllers\Admin\TagihanController as AdminTagihan;
use App\Http\Controllers\Admin\PembayaranController as AdminPembayaran;
use App\Http\Controllers\Admin\PengumumanController as AdminPengumuman;
use App\Http\Controllers\Admin\PengeluaranController as AdminPengeluaran;

use App\Http\Controllers\Guru\GuruDashboardController;
use App\Http\Controllers\Guru\AbsensiController as GuruAbsensi;
use App\Http\Controllers\Guru\PengumumanController as GuruPengumuman;
use App\Http\Controllers\Guru\GajiController as GuruGaji;

use App\Http\Controllers\Santri\SantriDashboardController;


Route::get('/', function () {

    // BELUM LOGIN
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    // SUDAH LOGIN → ARAHKAN BERDASARKAN LEVEL
    $level = Auth::user()->level;

    if ($level == 1) {
        return redirect()->route('admin.dashboard');
    } elseif ($level == 2) {
        return redirect()->route('guru.dashboard');
    } elseif ($level == 3) {
        return redirect()->route('siswa.dashboard');
    }

    // fallback
    return redirect()->route('login');
});
// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');


// ADMIN

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [AdminDashboardController::class, 'profile'])->name('profile');
    
    // ROUTE PENGUMUMAN
    Route::resource('pengumuman', AdminPengumuman::class);
    
    Route::resource('guru', AdminGuru::class);
    
    Route::resource('santri', AdminSantri::class);
    
    
    Route::get('/santri/tagihan/{id}', [AdminTagihan::class, 'tagihan'])->name('santri.tagihan');


    Route::get('/santri/{id}/tagihan/create', [AdminTagihan::class, 'tagihanCreate'])->name('santri.tagihan.create');
    Route::post('/santri/{id}/tagihan/store', [AdminTagihan::class, 'tagihanStore'])->name('santri.tagihan.store');
    Route::get('/santri/{id}/tagihan/{tagihan}/edit', [AdminTagihan::class, 'tagihanEdit'])
    ->name('santri.tagihan.edit');

    Route::put('/santri/{id}/tagihan/{tagihan}', [AdminTagihan::class, 'tagihanUpdate'])
        ->name('santri.tagihan.update');

    Route::delete('/santri/{id}/tagihan/{tagihan}', [AdminTagihan::class, 'tagihanDestroy'])
        ->name('santri.tagihan.destroy');

    Route::resource('pembayaran', AdminPembayaran::class);

    Route::resource('pengeluaran', AdminPengeluaran::class);
    Route::resource('gaji', AdminGaji::class);
    Route::get('/gaji/get-guru/{id}', [AdminGaji::class, 'getGuru'])
    ->name('gaji.getGuru');
    
    Route::get('/gaji/slip/{id}', [AdminGaji::class, 'slip'])
    ->name('gaji.slip');
    Route::resource('absensi', AdminAbsensi::class);

    Route::resource('laporan', AdminLaporan::class);

    Route::get('admin/laporan/pdf', [AdminLaporan::class, 'pdf'])
    ->name('laporan.pdf');

    Route::get('admin/laporan/excel', [AdminLaporan::class, 'excel'])
    ->name('laporan.excel');




});
Route::middleware(['auth'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');

     Route::resource('absensi', GuruAbsensi::class);

     Route::resource('pengumuman', GuruPengumuman::class);

     Route::resource('gaji', GuruGaji::class);

});
Route::middleware(['auth'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [SantriDashboardController::class, 'index'])->name('dashboard');

   

});
// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

require __DIR__.'/auth.php';
