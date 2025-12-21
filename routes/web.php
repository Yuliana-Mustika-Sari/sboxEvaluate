<?php

use App\Http\Controllers\AffineController;
use App\Http\Controllers\EncryptController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SBoxController;
use App\Http\Controllers\ImageCryptoController;

Route::get('/', [SBoxController::class, 'index']);
Route::post('/analyze', [SboxController::class, 'analyze']);
Route::get('/affine', [AffineController::class, 'index']);
Route::post('/affine', [AffineController::class, 'generate']);
Route::get('/crypto', [EncryptController::class, 'index']);
Route::post('/encrypt', [EncryptController::class, 'encrypt']);
Route::post('/decrypt', [EncryptController::class, 'decrypt']);

Route::get('/image-encryption', [ImageCryptoController::class, 'index']);
Route::post('/image-encryption', [ImageCryptoController::class, 'encryptImage']);

// Proxy endpoints used by the frontend JS to call Flask backend via this Laravel app
Route::post('/encrypt-image', [ImageCryptoController::class, 'encryptImage']);
Route::post('/decrypt-image', [ImageCryptoController::class, 'decryptImage']);
