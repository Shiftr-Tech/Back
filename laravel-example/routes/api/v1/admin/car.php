<?php

use Illuminate\Support\Facades\Route;

Route::namespace('Car')->prefix('cars')->middleware(['auth:sanctum'])->group(function () {
    Route::controller(CarReadController::class)->group(function () {
        Route::get('/', 'index');
        Route::get('/{car}', 'show');
    });

    Route::controller(CarWriteController::class)->group(function () {
        Route::post('/', 'store');
        Route::put('/{car}', 'update');
        Route::delete('/{car}', 'delete');
    });
});
