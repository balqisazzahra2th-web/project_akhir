<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\AreaParkirController;
use App\Http\Controllers\TarifController;
use App\Http\Controllers\TransaksiController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


// Rute yang membutuhkan login
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');

    // Rute untuk Admin
    Route::middleware(['admin'])->group(function () {
        Route::get('/user', [UserController::class, 'index'])->name('user.index');
        Route::post('/user', [UserController::class, 'store'])->name('user.store');
        Route::put('/user/{id}', [UserController::class, 'update'])->name('user.update');
        Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('user.destroy');

        Route::get('/kendaraan', [KendaraanController::class, 'index'])->name('kendaraan.index');
        Route::post('/kendaraan', [KendaraanController::class, 'store'])->name('kendaraan.store');
        Route::put('/kendaraan/{id}', [KendaraanController::class, 'update'])->name('kendaraan.update');
        Route::delete('/kendaraan/{id}', [KendaraanController::class, 'destroy'])->name('kendaraan.destroy');

        Route::get('/tarif', [TarifController::class, 'index'])->name('tarif.index');
        Route::post('/tarif', [TarifController::class, 'store'])->name('tarif.store');
        Route::put('/tarif/{id}', [TarifController::class, 'update'])->name('tarif.update');
        Route::delete('/tarif/{id}', [TarifController::class, 'destroy'])->name('tarif.destroy');

        Route::get('/area_parkir', [AreaParkirController::class, 'index'])->name('area_parkir.index');
        Route::post('/area_parkir', [AreaParkirController::class, 'store'])->name('area_parkir.store');
        Route::put('/area_parkir/{id}', [AreaParkirController::class, 'update'])->name('area_parkir.update');
        Route::delete('/area_parkir/{id}', [AreaParkirController::class, 'destroy'])->name('area_parkir.destroy');
    });

    // Rute untuk Petugas
    Route::middleware(['petugas'])->group(function () {
        Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
        Route::post('/transaksi/store', [TransaksiController::class, 'store'])->name('transaksi.store');
        Route::post('/transaksi/{id}/keluar', [TransaksiController::class, 'keluar'])->name('transaksi.keluar');
    });

    // Rute untuk Laporan (Admin & Owner)
    // Walaupun middleware admin dan owner terpisah, logikanya user admin/owner bisa akses laporan.
    // Tetapi karena middleware terpisah, kita buat route saja dan atur logicnya.
    // Kita buat simple saja: laporan bisa diakses jika role == admin atau role == owner.
    // Karena default middleware hanya support 1 dari config atas, kita tambahkan satu middleware 'auth' saja,
    // lalu di view-nya saja disesuaikan atau route closure check. 
    // Di sini kita kelompokkan ke middleware baru atau cukup pakai closure.
    // Atau bisa buat middleware multirole, tapi diminta "adminMiddleware, petugasMiddleware, ownerMiddleware".
});

Route::get('/laporan', function(\Illuminate\Http\Request $request) {
    if(auth()->user()->role == 'admin' || auth()->user()->role == 'owner') {
        return app(PageController::class)->laporan($request);
    }
    abort(403);
})->middleware('auth')->name('laporan.index');
