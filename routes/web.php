<?php

use App\Http\Controllers\BeritaController;
use App\Http\Controllers\EkstrakulikulerController;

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

Route::get('/berita', [BeritaController::class, 'index']);

//Rute Ekskul
Route::resource('ekskul', EkstrakulikulerController::class);
Route::get('/ekstrakurikuler', [EkstrakulikulerController::class, 'ekstrakurikuler'])->name('ekstrakurikuler');

 