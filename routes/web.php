<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/leaderboard', function () {
    return view('leaderboard');
})->name('leaderboard');

// Rute untuk panel Guru
Route::prefix('guru')->name('guru.')->group(function () {
    Route::get('/', function () {
        return view('guru.dashboard');
    })->name('dashboard');
    
    // Teman Backend Anda bisa menambahkan rute lain di sini nantinya.
    // Contoh:
    // Route::get('/materi', [MateriController::class, 'index'])->name('materi');
    // Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi');
});
