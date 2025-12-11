<?php

use App\Http\Controllers\SboxController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sbox', [SboxController::class, 'index'])->name('sbox.index');
Route::post('/sbox/evaluate', [SboxController::class, 'evaluate'])->name('sbox.evaluate');
