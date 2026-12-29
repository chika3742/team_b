<?php

use App\Http\Controllers\BooksController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\PasswordChangeController;
use App\Http\Controllers\Staff\TemporaryPasswordController;
use App\Http\Controllers\Staff\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/', IndexController::class)->name('home');
    Route::get('/books', [BooksController::class, 'index'])->name('books.index');
    Route::get('/books/{book}', [BooksController::class, 'show'])->name('books.show');

    Route::get('password/change', [PasswordChangeController::class, 'edit'])->name('password.change.edit');
    Route::put('password/change', [PasswordChangeController::class, 'update'])->name('password.change.update');

    Route::inertia('mypage', 'mypage')->name('mypage');

    Route::middleware('can:staff')->prefix('staff')->name('staff.')->group(function () {
        // 仮ルート: 貸し出しの記録と運搬の情報ができたら、コントローラに置き換える(#58)
        Route::inertia('dashboard', 'staff/dashboard', [
            'overdue_loans' => [
                ['loan_id' => 8, 'book_title' => '坊っちゃん', 'days_overdue' => 7, 'user_name' => '田中次郎', 'user_card_id' => '1000104'],
                ['loan_id' => 1, 'book_title' => '銀河鉄道の夜', 'days_overdue' => 5, 'user_name' => '山田太郎', 'user_card_id' => '1000101'],
                ['loan_id' => 2, 'book_title' => '博士の愛した数式', 'days_overdue' => 3, 'user_name' => '山田太郎', 'user_card_id' => '1000101'],
                ['loan_id' => 3, 'book_title' => '星の王子さま', 'days_overdue' => 3, 'user_name' => '山田太郎', 'user_card_id' => '1000101'],
                ['loan_id' => 4, 'book_title' => '吾輩は猫である', 'days_overdue' => 5, 'user_name' => '佐藤花子', 'user_card_id' => '1000102'],
                ['loan_id' => 5, 'book_title' => '羅生門', 'days_overdue' => 2, 'user_name' => '佐藤花子', 'user_card_id' => '1000102'],
                ['loan_id' => 6, 'book_title' => '走れメロス', 'days_overdue' => 5, 'user_name' => '鈴木一郎', 'user_card_id' => '1000103'],
                ['loan_id' => 7, 'book_title' => 'こころ', 'days_overdue' => 1, 'user_name' => '鈴木一郎', 'user_card_id' => '1000103'],
            ],
            // 配送予定書籍は API 設計書にない。どう作る予定だったかをチームに確かめるまで仮のデータ
            'deliveries' => [
                'receive' => [
                    ['reservation_id' => 1, 'book' => ['title' => '銀河鉄道の夜', 'author' => '宮沢賢治', 'image_url' => null], 'facility_name' => '駅前分館'],
                    ['reservation_id' => 2, 'book' => ['title' => '容疑者Xの献身', 'author' => '東野圭吾', 'image_url' => null], 'facility_name' => '南分館'],
                    ['reservation_id' => 3, 'book' => ['title' => '半沢直樹', 'author' => '池井戸潤', 'image_url' => null], 'facility_name' => '南分館'],
                ],
                'send' => [
                    ['reservation_id' => 4, 'book' => ['title' => '羅生門', 'author' => '芥川龍之介', 'image_url' => null], 'facility_name' => '駅前分館'],
                ],
            ],
        ])->name('dashboard');

        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::get('users/create', [UserController::class, 'create'])->name('users.create');
        Route::get('users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::post('users', [UserController::class, 'store'])->name('users.store');
        Route::patch('users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::post('users/{user}/temporary-password', [TemporaryPasswordController::class, 'store'])
            ->middleware('throttle:6,1')
            ->name('users.temporary-password.store');
    });
});

require __DIR__.'/settings.php';
