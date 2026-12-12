<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\PerpusAuthController;
use App\Http\Controllers\LaporanController;
// ==========================================
// ROUTE UTAMA
// ==========================================

Route::get('/', function () {
    return redirect('/perpus/login');
});


// ==========================================
// PERTEMUAN 13 - DIREKTORI LABORATORIUM
// ==========================================

Route::prefix('laboratorium')->group(function () {

    Route::get('/', [LaboratoriumController::class, 'index']);

    Route::get('/detail/{kode}', [LaboratoriumController::class, 'detail']);

    Route::get('/status/{status?}', [LaboratoriumController::class, 'statusLab']);

});


// ==========================================
// PERTEMUAN 14 - E-PERPUSTAKAAN
// ==========================================

Route::prefix('perpus')->group(function () {

    // Registrasi
    Route::get('/register', [PerpusAuthController::class, 'register']);
    Route::post('/register', [PerpusAuthController::class, 'simpanRegister']);

    // Login
    Route::get('/login', [PerpusAuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [PerpusAuthController::class, 'cekLogin']);

    // Halaman yang wajib login
    Route::middleware('auth')->group(function () {

        // Dashboard
        Route::get('/dashboard', function () {
            return view('perpus_dashboard');
        });

        // Katalog Buku RESTful API - PERTEMUAN 15
        Route::get('/katalog-api', function () {
            return view('perpus_katalog_api');
        });

        // Khusus pustakawan
        Route::get('/kelola-buku', function () {
            return '<h1>Halaman Kelola Buku - Pustakawan</h1>';
        })->middleware('role:pustakawan');

        // Khusus anggota
        Route::get('/pinjam-buku', function () {
            return '<h1>Halaman Pinjam Buku - Anggota</h1>';
        })->middleware('role:anggota');

        // Logout
        Route::post('/logout', [PerpusAuthController::class, 'logout']);

    });

});
// ROUTE LAPORAN SIPUS
Route::middleware(['auth'])->prefix('perpus')->group(function () {
    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('perpus.laporan');

    Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])
        ->name('perpus.laporan.pdf');

    Route::get('/laporan/excel', [LaporanController::class, 'exportExcel'])
        ->name('perpus.laporan.excel');
});