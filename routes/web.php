<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DisposisiController;
use App\Http\Controllers\Kasubag\PermohonanController as KasubagPermohonanController;
use App\Http\Controllers\LacakController;
use App\Http\Controllers\PermohonanController;
use App\Http\Controllers\Petugas\PermohonanController as PetugasPermohonanController;
use App\Http\Controllers\SkController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'bakesbangpol')->name('home');
Route::view('/buat-surat', 'buat-surat')->name('buat-surat');
Route::get('/lacak', [LacakController::class, 'index'])->name('lacak');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.attempt');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/sk', [SkController::class, 'index'])->name('sk.index');
    Route::get('/sk/{upload}/download', [SkController::class, 'download'])->name('sk.download');

    Route::post('/sk/upload', [SkController::class, 'upload'])
        ->middleware('role:pemohon')
        ->name('sk.upload');

    // Permohonan layanan (alur baru).
    Route::get('/permohonan', [PermohonanController::class, 'index'])->name('permohonan.index');
    Route::get('/permohonan/baru', [PermohonanController::class, 'create'])
        ->middleware('role:pemohon')
        ->name('permohonan.create');
    Route::post('/permohonan', [PermohonanController::class, 'store'])
        ->middleware('role:pemohon')
        ->name('permohonan.store');
    Route::get('/permohonan/berkas/{berkas}/unduh', [PermohonanController::class, 'unduhBerkas'])
        ->name('permohonan.berkas.unduh');
    Route::get('/permohonan/{permohonan}/edit', [PermohonanController::class, 'edit'])
        ->middleware('role:pemohon')
        ->name('permohonan.edit');
    Route::put('/permohonan/{permohonan}', [PermohonanController::class, 'update'])
        ->middleware('role:pemohon')
        ->name('permohonan.update');
    Route::get('/permohonan/{permohonan}/surat', [PermohonanController::class, 'surat'])
        ->name('permohonan.surat');
    Route::get('/permohonan/{permohonan}', [PermohonanController::class, 'show'])
        ->name('permohonan.show');
});

Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/permohonan', [PetugasPermohonanController::class, 'index'])->name('permohonan.index');
    Route::get('/permohonan/{permohonan}', [PetugasPermohonanController::class, 'show'])->name('permohonan.show');
    Route::post('/permohonan/{permohonan}/verifikasi', [PetugasPermohonanController::class, 'verifikasi'])->name('permohonan.verifikasi');
    Route::post('/permohonan/{permohonan}/draft', [PetugasPermohonanController::class, 'simpanDraft'])->name('permohonan.draft');
    Route::post('/permohonan/{permohonan}/kirim-paraf', [PetugasPermohonanController::class, 'kirimParaf'])->name('permohonan.kirim-paraf');
    Route::post('/permohonan/{permohonan}/selesaikan', [PetugasPermohonanController::class, 'selesaikan'])->name('permohonan.selesaikan');
});

Route::middleware(['auth', 'role:kasubag'])->prefix('kasubag')->name('kasubag.')->group(function () {
    Route::get('/permohonan', [KasubagPermohonanController::class, 'index'])->name('permohonan.index');
    Route::get('/permohonan/{permohonan}', [KasubagPermohonanController::class, 'show'])->name('permohonan.show');
    Route::post('/permohonan/{permohonan}/setujui', [KasubagPermohonanController::class, 'setujui'])->name('permohonan.setujui');
    Route::post('/permohonan/{permohonan}/kembalikan', [KasubagPermohonanController::class, 'kembalikan'])->name('permohonan.kembalikan');
});

Route::middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('/daftar-surat', [DisposisiController::class, 'daftar'])->name('daftar-surat');

    Route::get('/disposisi', [DisposisiController::class, 'index'])->name('disposisi.index');
    Route::post('/disposisi', [DisposisiController::class, 'store'])->name('disposisi.store');
    Route::put('/disposisi/{entriSurat}', [DisposisiController::class, 'update'])->name('disposisi.update');
    Route::get('/disposisi/{entriSurat}/cetak', [DisposisiController::class, 'cetak'])->name('disposisi.cetak');
});
