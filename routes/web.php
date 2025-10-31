<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ResultController;

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/',[MainController::class, 'show'])->name('home');
Route::get('/partners',[MainController::class, 'partners'])->name('partners');
Route::get('/contact',[MainController::class, 'contact'])->name('contact');
Route::get('/trades',[MainController::class, 'trades'])->name('trades');
Route::get('/varification',[MainController::class, 'varification'])->name('varification');


Route::get('/search-result/{roll}', [ResultController::class, 'getResult']);
