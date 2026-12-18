<?php

use App\Enums\MaterialType;
use App\Models\Book;
use App\Models\BookItem;
use App\Models\Loan;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('未ログインユーザーはホームからログインページへリダイレクトされる', function () {
    $response = $this->get(route('home'));

    $response->assertRedirect(route('login'));
});

test('ホームにユーザーの貸出中の資料が書誌情報付きで表示される', function () {
    $user = User::factory()->create();
    $book = Book::factory()->create([
        'title' => '吾輩は猫である',
        'image_url' => 'https://example.com/cover.jpg',
        'material_type' => MaterialType::Book,
        'author' => '夏目漱石',
        'publisher' => '見本社',
        'isbn' => '9784003101018',
    ]);
    $loan = Loan::factory()
        ->for($user)
        ->for(BookItem::factory()->for($book))
        ->create(['due_date' => '2026-12-14 10:00:00']);

    $response = $this->actingAs($user)->get(route('home'));

    $response->assertInertia(fn (Assert $page) => $page
        ->component('home')
        ->has('on_loan', 1, fn (Assert $page) => $page
            ->where('id', $loan->id)
            ->where('due_date', '2026-12-14T10:00:00.000000Z')
            ->has('book', fn (Assert $page) => $page
                ->where('id', $book->id)
                ->where('title', '吾輩は猫である')
                ->where('image_url', 'https://example.com/cover.jpg')
                ->where('material_type', 'book')
                ->where('author', '夏目漱石')
                ->where('publisher', '見本社')
                ->where('isbn', '9784003101018')
            )
        )
        ->etc()
    );
});

test('返却済みの貸出はホームの貸出中一覧に含まれない', function () {
    $user = User::factory()->create();
    $activeLoan = Loan::factory()->for($user)->create();
    Loan::factory()->returned()->for($user)->create();

    $response = $this->actingAs($user)->get(route('home'));

    $response->assertInertia(fn (Assert $page) => $page
        ->has('on_loan', 1)
        ->where('on_loan.0.id', $activeLoan->id)
    );
});

test('他のユーザーの貸出はホームの貸出中一覧に含まれない', function () {
    $user = User::factory()->create();
    $ownLoan = Loan::factory()->for($user)->create();
    Loan::factory()->create();

    $response = $this->actingAs($user)->get(route('home'));

    $response->assertInertia(fn (Assert $page) => $page
        ->has('on_loan', 1)
        ->where('on_loan.0.id', $ownLoan->id)
    );
});
