<?php

use Illuminate\Support\Facades\Route;
use Modules\Buku\App\Http\Controllers\BukuController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('bukus', BukuController::class)->names('buku');
});
