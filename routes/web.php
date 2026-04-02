<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\WordController;

Route::get('/', function () {
    return view('welcome');
});

// CLEAN URL (NO prefix)
Route::get('home', [WordController::class, 'index'])->name('home');

Route::post('home/fetch', [WordController::class, 'fetchWords'])->name('home.fetch');