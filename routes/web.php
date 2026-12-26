<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PenilaianController;

// Halaman utama langsung diarahkan ke halaman Login & Beranda gabungan
Route::get('/', function () {
    return view('auth.login'); });

// Rute Halaman Login
Route::get('/login_admin', function () {
    return view('auth.login'); })->name('login');
Route::post('/login_admin', [AuthController::class, 'authenticate']);
Route::get('/logout', [AuthController::class, 'logout']);

// Rute yang Dilindungi (Harus Login Dulu)
Route::middleware('auth')->group(function () {

    // Rute Admin (Penilaian SAW per Lembar / Kejuruan)
    Route::get('/admin/penilaian', [PenilaianController::class, 'index']);
    Route::post('/admin/kalkulasi', [PenilaianController::class, 'kalkulasi']);

    // Rute Kelola Lembar Perhitungan (Multi-Jurusan)
    Route::post('/admin/lembar', [PenilaianController::class, 'tambahLembar']);
    Route::put('/admin/lembar/{id}', [PenilaianController::class, 'updateLembar']);
    Route::delete('/admin/lembar/{id}', [PenilaianController::class, 'hapusLembar']);

    // Rute Kelola Peserta per Lembar
    Route::post('/admin/tambah', [PenilaianController::class, 'tambahPeserta']);
    Route::put('/admin/edit/{id}', [PenilaianController::class, 'updatePeserta']);
    Route::delete('/admin/hapus/{id}', [PenilaianController::class, 'hapusPeserta']);

    // Rute Pimpinan (Sinkron dengan Lembar Perhitungan SAW Admin)
    Route::get('/pimpinan/dashboard', [PenilaianController::class, 'dashboardPimpinan']);
});