<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});
Route::get('/image', function () {
    return view('image');
});
Route::get('/profil', function () {
    return view('profil');
});
Route::get('/ekstrakulikuler', function () {
    return view('ekstrakulikuler');
});
Route::get('/berita', function () {
    return view('berita');
});

//Route::middleware(['auth', 'admin',])->group(function () {
    Route::get('profil', [ProfilController::class])
}
