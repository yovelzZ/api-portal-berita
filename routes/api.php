<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BeritaController;
use App\Http\Controllers\Api\KomentarController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Di sini Anda dapat mendaftarkan rute API untuk aplikasi Anda.
| Rute-rute ini dimuat oleh RouteServiceProvider dalam grup yang
| diberi middleware "api".
|
*/

// --- RUTE PUBLIK (Tidak memerlukan Token) ---

// Autentikasi Publik
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// Berita Publik (Dapat dilihat oleh siapa saja)
Route::get('berita', [BeritaController::class, 'index']); // Daftar Berita
Route::get('berita/{berita}', [BeritaController::class, 'show']); // Detail Berita


// --- RUTE TERLINDUNGI (Membutuhkan Token Passport) ---

Route::middleware('auth:api')->group(function () {

    // Autentikasi Terlindungi
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('user', [AuthController::class, 'user']); // Data pengguna yang sedang login

    // Berita Terlindungi (Membuat Berita)
    Route::post('berita', [BeritaController::class, 'store']);

    // Komentar (Membuat, Mengubah, Menghapus Komentar)
    // Route untuk menambahkan komentar (menghubungkan ke Berita)
    // Komentar akan dikirimkan ke berita spesifik ID
    Route::post('berita/{berita}/komentar', [KomentarController::class, 'store']);

    // Route untuk mengelola komentar berdasarkan ID Komentar
    Route::put('komentar/{komentar}', [KomentarController::class, 'update']);
    Route::delete('komentar/{komentar}', [KomentarController::class, 'destroy']);
});