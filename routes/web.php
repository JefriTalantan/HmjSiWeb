<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\HomepageController;

Route::get('/', [HomepageController::class, 'index']);

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::resource('anggota', AnggotaController::class)->parameters([
    'anggota' => 'anggota'
]);
