<?php

use App\Http\Controllers\BooksController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\PasswordChangeController;
use App\Http\Controllers\Staff\BooksController as StaffBooksController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/', IndexController::class)->name('home');
    Route::get('/books', [BooksController::class, 'index'])->name('books.index');
    Route::get('/books/{book}', [BooksController::class, 'show'])->name('books.show');

    Route::get('password/change', [PasswordChangeController::class, 'edit'])->name('password.change.edit');
    Route::put('password/change', [PasswordChangeController::class, 'update'])->name('password.change.update');

    Route::inertia('mypage', 'mypage')->name('mypage');

    Route::middleware('can:staff')->prefix('staff')->name('staff.')->group(function () {
        Route::inertia('dashboard', 'staff/dashboard')->name('dashboard');
        Route::get('books', [StaffBooksController::class, 'index'])->name('books.index');
    });
});

require __DIR__.'/settings.php';
