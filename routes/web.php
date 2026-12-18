<?php

use App\Http\Controllers\PasswordChangeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', fn (Request $request) => to_route($request->user()->role->homeRouteName()))->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('password/change', [PasswordChangeController::class, 'edit'])->name('password.change.edit');
    Route::put('password/change', [PasswordChangeController::class, 'update'])->name('password.change.update');

    Route::inertia('mypage', 'mypage')->name('mypage');

    Route::middleware('can:staff')->prefix('staff')->name('staff.')->group(function () {
        // 仮ルート: 貸し出しの記録と運搬の情報ができたら、コントローラに置き換える(#58)
        Route::inertia('dashboard', 'staff/dashboard', [
            'overdue_users' => [
                [
                    'user_id' => 1,
                    'user_name' => '山田太郎',
                    'user_card_id' => '1000101',
                    'loans' => [
                        ['loan_id' => 1, 'book_title' => '銀河鉄道の夜', 'days_overdue' => 5],
                        ['loan_id' => 2, 'book_title' => '博士の愛した数式', 'days_overdue' => 3],
                        ['loan_id' => 3, 'book_title' => '星の王子さま', 'days_overdue' => 3],
                    ],
                ],
                [
                    'user_id' => 2,
                    'user_name' => '佐藤花子',
                    'user_card_id' => '1000102',
                    'loans' => [
                        ['loan_id' => 4, 'book_title' => '吾輩は猫である', 'days_overdue' => 5],
                        ['loan_id' => 5, 'book_title' => '羅生門', 'days_overdue' => 2],
                    ],
                ],
                [
                    'user_id' => 3,
                    'user_name' => '鈴木一郎',
                    'user_card_id' => '1000103',
                    'loans' => [
                        ['loan_id' => 6, 'book_title' => '走れメロス', 'days_overdue' => 5],
                        ['loan_id' => 7, 'book_title' => 'こころ', 'days_overdue' => 1],
                    ],
                ],
            ],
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
    });
});

require __DIR__.'/settings.php';
