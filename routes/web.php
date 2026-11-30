<?php

use App\Http\Controllers\IndexController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::get('/', IndexController::class)->name('home');
});

require __DIR__.'/settings.php';
