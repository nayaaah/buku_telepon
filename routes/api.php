<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ContactController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//middleware untuk user yang belum login
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

//middleware untuk user yang sudah login
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('/contacts', ContactController::class);
});

    Route::get('/user', function (Request $request) {
        return $request->user();
    })->middleware('auth:sanctum');
