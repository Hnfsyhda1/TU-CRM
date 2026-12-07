<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Rute Khusus Admin Tata Usaha
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/pengajuan', [AdminController::class, 'pengajuanIndex'])->name('pengajuan.index');
    Route::put('/pengajuan/{id}/verifikasi', [AdminController::class, 'pengajuanVerifikasi'])->name('pengajuan.verifikasi');
    Route::get('/master', [AdminController::class, 'masterIndex'])->name('master.index');
    Route::post('/master/jenis-dokumen', [AdminController::class, 'storeJenisDokumen'])->name('master.dokumen.store');
    Route::delete('/master/jenis-dokumen/{id}', [AdminController::class, 'destroyJenisDokumen'])->name('master.dokumen.destroy');
    Route::post('/master/kategori-layanan', [AdminController::class, 'storeKategoriLayanan'])->name('master.kategori.store');
    Route::delete('/master/kategori-layanan/{id}', [AdminController::class, 'destroyKategoriLayanan'])->name('master.kategori.destroy');
});

// Rute Khusus Siswa
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [PengajuanController::class, 'index'])->name('dashboard');
});

// Rute Khusus Orang Tua / Wali Murid
Route::middleware(['auth', 'role:orangtua'])->prefix('orangtua')->name('orangtua.')->group(function () {
    Route::get('/dashboard', [PengajuanController::class, 'index'])->name('dashboard');
});

// Rute Bersama Siswa & Orang Tua (Pengajuan Dokumen Mandiri)
Route::middleware(['auth', 'role:siswa,orangtua'])->group(function () {
    Route::get('/pengajuan/baru', [PengajuanController::class, 'create'])->name('pengajuan.create');
    Route::post('/pengajuan', [PengajuanController::class, 'store'])->name('pengajuan.store');
});

// Rute Unduh Berkas Pengajuan
Route::middleware(['auth'])->group(function () {
    Route::get('/pengajuan/{id}/download-syarat', [PengajuanController::class, 'downloadSyarat'])->name('pengajuan.download.syarat');
    Route::get('/pengajuan/{id}/download-hasil', [PengajuanController::class, 'downloadHasil'])->name('pengajuan.download.hasil');
});

// Rute Layanan Ticketing CRM (Orang Tua & Admin TU)
Route::middleware(['auth', 'role:admin,orangtua'])->prefix('tiket')->name('tiket.')->group(function () {
    Route::get('/', [TicketController::class, 'index'])->name('index');
    Route::post('/', [TicketController::class, 'store'])->middleware('role:orangtua')->name('store');
    Route::get('/{id}', [TicketController::class, 'show'])->name('show');
    Route::post('/{id}/reply', [TicketController::class, 'reply'])->name('reply');
    Route::patch('/{id}/status', [TicketController::class, 'updateStatus'])->middleware('role:admin')->name('status');
});