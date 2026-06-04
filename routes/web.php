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
    Route::get('/materi', function () {
        return view('guru.materi');
    })->name('materi');

    // Route for Absensi Digital
    Route::get('/absensi', function () {
        return view('guru.absensi');
    })->name('absensi');
});
