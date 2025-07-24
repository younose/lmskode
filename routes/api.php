<?php

use App\Http\Controllers\Web\CartController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::post('/midtrans/callback', [CartController::class, 'callback'])->name('midtrans.callback');
