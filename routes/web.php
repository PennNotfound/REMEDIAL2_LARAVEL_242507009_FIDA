<?php

use App\Http\Controllers\PaketController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/paket', [PaketController::class, 'index'])->name('paket.home');
Route::get('/paket', [PaketController::class, 'index'])->name('paket.index');
Route::get('/paket/tambah', [PaketController::class, 'tambah'])->name('paket.tambah');
Route::post('/paket/simpan', [PaketController::class, 'simpan'])->name('paket.simpan');
Route::delete('/paket/hapus/{id}', [PaketController::class, 'hapus'])->name('paket.hapus');


