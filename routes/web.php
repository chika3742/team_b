<?php

use App\Http\Controllers\BooksController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\PasswordChangeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', fn (Request $request) => to_route($request->user()->role->homeRouteName()))->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/', IndexController::class)->name('home');
    Route::get('/books', [BooksController::class, 'index'])->name('books.index');
    Route::get('/books/{book}', [BooksController::class, 'show'])->name('books.show');

    Route::get('password/change', [PasswordChangeController::class, 'edit'])->name('password.change.edit');
    Route::put('password/change', [PasswordChangeController::class, 'update'])->name('password.change.update');

    Route::inertia('mypage', 'mypage')->name('mypage');

    Route::middleware('can:staff')->prefix('staff')->name('staff.')->group(function () {
        Route::inertia('dashboard', 'staff/dashboard')->name('dashboard');
    });
});

require __DIR__.'/settings.php';
