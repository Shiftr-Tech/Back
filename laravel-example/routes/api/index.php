<?php

use Illuminate\Support\Facades\Route;

Route::namespace('V1')->prefix('v1')->group(function() {
    /**
     * API V1
     */
    require __DIR__ . '/v1/index.php';
});
