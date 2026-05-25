<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlaystationController;
use App\Http\Controllers\TransaksiController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard', function () {
    $totalPS = App\Models\Playstation::count();
    $psKosong = App\Models\Playstation::where('status', 'kosong')->count();
    $psDipakai = App\Models\Playstation::where('status', 'dipakai')->count();

    return view('dashboard', compact('totalPS', 'psKosong', 'psDipakai'));
});


Route::resource('playstation', PlaystationController::class);


Route::post('/transaksi/extend/{id}', [TransaksiController::class, 'extend'])->name('transaksi.extend');


Route::post('/transaksi/auto-kosong/{id}', [TransaksiController::class, 'autoKosong'])->name('transaksi.auto-kosong');


Route::resource('transaksi', TransaksiController::class);

Route::get('/riwayat', [TransaksiController::class, 'riwayat'])->name('transaksi.riwayat');



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';