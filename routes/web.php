<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\NotaController;
use App\Http\Controllers\DetailNotaController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\KendaraanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Routes untuk Nota (string primary key: nomorfaktur)
    Route::get('/nota', [NotaController::class, 'index'])->name('nota.index');
    Route::get('/nota/create', [NotaController::class, 'create'])->name('nota.create');
    Route::post('/nota', [NotaController::class, 'store'])->name('nota.store');
    Route::get('/nota/{nomorfaktur}', [NotaController::class, 'show'])->name('nota.show');
    Route::get('/nota/{nomorfaktur}/edit', [NotaController::class, 'edit'])->name('nota.edit');
    Route::patch('/nota/{nomorfaktur}', [NotaController::class, 'update'])->name('nota.update');
    Route::delete('/nota/{nomorfaktur}', [NotaController::class, 'destroy'])->name('nota.destroy');
    Route::get('/nota/{nomorfaktur}/print', [NotaController::class, 'print'])->name('nota.print');
    
    // Routes untuk Detail Nota (composite key: nomorfaktur + kode)
    Route::get('/nota/{nomorfaktur}/detail', [DetailNotaController::class, 'index'])->name('detail-nota.index');
    Route::get('/nota/{nomorfaktur}/detail/create', [DetailNotaController::class, 'create'])->name('detail-nota.create');
    Route::post('/nota/{nomorfaktur}/detail', [DetailNotaController::class, 'store'])->name('detail-nota.store');
    Route::get('/nota/{nomorfaktur}/detail/{kode}/edit', [DetailNotaController::class, 'edit'])->name('detail-nota.edit');
    Route::patch('/nota/{nomorfaktur}/detail/{kode}', [DetailNotaController::class, 'update'])->name('detail-nota.update');
    Route::delete('/nota/{nomorfaktur}/detail/{kode}', [DetailNotaController::class, 'destroy'])->name('detail-nota.destroy');
    
    // Routes untuk Resource Tables (standard resource)
    Route::resource('pelanggan', PelangganController::class);
    Route::resource('kendaraan', KendaraanController::class);
    Route::resource('layanan', LayananController::class);
    Route::resource('pegawai', PegawaiController::class);
});

require __DIR__.'/auth.php';