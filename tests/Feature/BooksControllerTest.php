<?php

use App\Enums\MaterialType;
use App\Models\Book;
use App\Models\BookItem;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Reservation;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('キーワードに部分一致する図書を返す', function (string $column, string $value, string $keyword) {
    $user = User::factory()->create();
    $matchingBook = Book::factory()->create([$column => $value]);
    Book::factory()->create([
        'title' => '坊っちゃん',
        'author' => '夏目漱石',
        'publisher' => '見本社',
        'isbn' => '9784003101018',
    ]);

    $response = $this->actingAs($user)->get(route('books.index', ['q' => $keyword]));

    $response->assertInertia(fn (Assert $page) => $page
        ->component('books/index')
        ->has('books', 1)
        ->where('books.0.id', $matchingBook->id)
    );
})->with([
    '書名' => ['title', '銀河鉄道の夜', '鉄道'],
    '著者' => ['author', '宮沢賢治', '賢治'],
    '出版社' => ['publisher', '岩波書店', '岩波'],
    'ISBN' => ['isbn', '9784101092058', '4101092'],
]);

test('キーワードと資料種別の両方に一致する図書だけを返す', function () {
    $user = User::factory()->create();
    $matchingBook = Book::factory()->create(['author' => '宮沢賢治', 'material_type' => MaterialType::Book]);
    Book::factory()->create(['author' => '宮沢賢治', 'material_type' => MaterialType::Dvd]);

    $response = $this->actingAs($user)->get(route('books.index', ['q' => '宮沢', 'material_type' => 'book']));

    $response->assertInertia(fn (Assert $page) => $page
        ->component('books/index')
        ->has('books', 1)
        ->where('books.0.id', $matchingBook->id)
    );
});

test('カテゴリを指定するとそのカテゴリの図書だけを返す', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $matchingBook = Book::factory()->for($category)->create();
    Book::factory()->create();

    $response = $this->actingAs($user)->get(route('books.index', ['category_id' => $category->id]));

    $response->assertInertia(fn (Assert $page) => $page
        ->component('books/index')
        ->has('books', 1)
        ->where('books.0.id', $matchingBook->id)
    );
});

test('キーワードがなくても予約待ちの人数を返す', function () {
    $user = User::factory()->create();
    $book = Book::factory()->create();
    Reservation::factory()->count(2)->for($book)->create();
    Reservation::factory()->notified()->for($book)->create();

    $response = $this->actingAs($user)->get(route('books.index'));

    $response->assertInertia(fn (Assert $page) => $page->where('books.0.waiting_count', 2));
});

test('貸出中でも取り置き中でもない所蔵の数を返す', function () {
    $user = User::factory()->create();
    $book = Book::factory()->create();
    BookItem::factory()->for($book)->create();
    Loan::factory()->returned()->for(BookItem::factory()->for($book))->create();
    Loan::factory()->for(BookItem::factory()->for($book))->create();
    Reservation::factory()->notified()->for($book)->create();

    $response = $this->actingAs($user)->get(route('books.index'));

    $response->assertInertia(fn (Assert $page) => $page->where('books.0.available_count', 2));
});

test('該当する図書がないときも books キーで空の一覧を返す', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('books.index'));

    $response->assertInertia(fn (Assert $page) => $page
        ->where('books', [])
        ->has('meta')
        ->missing('data')
    );
});

test('不正な絞り込み条件はバリデーションエラーになる', function (array $query, string $field, string $message) {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('books.index', $query));

    $response->assertSessionHasErrors([$field => $message]);
})->with([
    '存在しない資料種別' => [['material_type' => 'cd'], 'material_type', 'The selected material type is invalid.'],
    '数値でないカテゴリ' => [['category_id' => 'abc'], 'category_id', 'The category id field must be an integer.'],
]);
