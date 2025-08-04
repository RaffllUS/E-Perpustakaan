<?php

use Illuminate\Support\Facades\Route;
use Modules\Beranda\App\Http\Controllers\BerandaController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('berandas', BerandaController::class)->names('beranda');
});
