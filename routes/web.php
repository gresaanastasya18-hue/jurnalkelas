<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\MateriController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('siswa', SiswaController::class);
Route::get('absensi/create', [AbsensiController::class, 'create'])->name('absensi.create');
Route::post('absensi/create-per-kelas', [AbsensiController::class, 'postKelas'])->name('absensi.createPerKelas');
Route::resource('absensi', AbsensiController::class)->except(['create']);
Route::resource('materi', MateriController::class);