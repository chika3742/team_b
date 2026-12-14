<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', fn (Request $request) => to_route($request->user()->role->homeRouteName()))->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::inertia('mypage', 'mypage')->name('mypage');

    Route::middleware('can:staff')->prefix('staff')->name('staff.')->group(function () {
        Route::inertia('dashboard', 'staff/dashboard')->name('dashboard');
    });
});

require __DIR__.'/settings.php';
