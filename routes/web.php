<?php

use Illuminate\Support\Facades\Route;
use App\Models\Film;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\FilmExportController;

// HALAMAN HOME
Route::get('/', function () {
    return view('welcome');
})->name('home');

// HALAMAN MOVIES
Route::get('/movies', function () {
    $films = Film::all();

    return view('movies', compact('films'));
})->name('movies');

// HALAMAN ABOUT
Route::get('/about', function () {
    return view('about');
})->name('about');

// LOGIN ADMIN
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

});

// HALAMAN ADMIN
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    // Export PDF (letakkan sebelum resource)
    Route::get('/films/export-pdf', [FilmExportController::class, 'exportPdf'])
        ->name('films.exportPdf');

    // CRUD FILM
    Route::resource('films', FilmController::class);

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
