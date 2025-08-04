<?php

use Illuminate\Support\Facades\Route;
use Modules\Buku\App\Http\Controllers\BukuController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('bukus', BukuController::class)->names('buku');
});

Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
