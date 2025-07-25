<?php
Route::resource('kelolaAdmin', AdminController::class)->parameters(['kelolaAdmin' => 'admin']);