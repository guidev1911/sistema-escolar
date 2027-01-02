<?php

use App\Http\Controllers\Api\AlunoController;
use App\Http\Controllers\Api\AuthTokenController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::post('/login', [AuthTokenController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthTokenController::class, 'destroy'])->name('logout');
        Route::apiResource('alunos', AlunoController::class);
    });
});