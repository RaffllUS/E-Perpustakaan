<?php

use Illuminate\Support\Facades\Route;
use Modules\Buku\App\Http\Controllers\BukuController;
use Modules\Buku\App\Http\Controllers\AssetController;

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::resource('buku', BukuController::class)->names('buku');
// });

Route::resource('buku', BukuController::class);

