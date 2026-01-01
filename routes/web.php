<?php

use App\Http\Controllers\ProfileController;
use App\Http\COntrollers\tugasController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/daftar-tugas', [tugasController::class, 'index'])->name('tugas.index');
    Route::post('/tugas/simpan', [tugasController::class, 'store'])->name('tugas.store');
    Route::get('/tugas/hapus/{id}', [tugasController::class, 'destroy'])->name('tugas.destroy');
    Route::get('/data-tugas', [tugasController::class, 'showData'])->name('tugas.data');
    Route::get('/edit/{id}/edit', [tugasController::class, 'edit'])->name('tugas.edit');
    Route::put('/edit/{id}', [tugasController::class, 'update'])->name('tugas.update');
});

require __DIR__.'/auth.php';
