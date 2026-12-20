<?php

use App\Enums\MaterialType;
use App\Models\Book;
use App\Models\BookItem;
use App\Models\Category;
use App\Models\Facility;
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

test('図書の情報とカテゴリ、予約待ちの人数を返す', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create(['name' => '日本文学']);
    $book = Book::factory()->for($category)->create([
        'title' => '銀河鉄道の夜',
        'image_url' => null,
        'material_type' => MaterialType::Book,
        'author' => '宮沢賢治',
        'publisher' => '岩波書店',
        'isbn' => '9784101092058',
    ]);
    Reservation::factory()->count(2)->for($book)->create();
    Reservation::factory()->notified()->for($book)->create();

    $response = $this->actingAs($user)->get(route('books.show', $book));

    $response->assertInertia(fn (Assert $page) => $page
        ->component('books/show')
        ->where('book.id', $book->id)
        ->where('book.title', '銀河鉄道の夜')
        ->where('book.image_url', null)
        ->where('book.material_type', 'book')
        ->where('book.author', '宮沢賢治')
        ->where('book.publisher', '岩波書店')
        ->where('book.isbn', '9784101092058')
        ->where('book.category', ['category_id' => $category->id, 'category_name' => '日本文学'])
        ->where('book.waiting_count', 2)
    );
});

test('蔵書が今ある施設ごとに、総数と貸出中でも取り置き中でもない蔵書の数を施設 ID 順に返す', function () {
    $user = User::factory()->create();
    $book = Book::factory()->create();
    $firstFacility = Facility::factory()->create();
    $secondFacility = Facility::factory()->create();
    Facility::factory()->create();
    BookItem::factory()->for($book)->for($secondFacility, 'ownerFacility')->create();
    Reservation::factory()->notified()->for($book)->for($secondFacility, 'receiveFacility')->create();
    BookItem::factory()->for($book)->for($firstFacility, 'ownerFacility')->create();
    BookItem::factory()->for($book)->for($secondFacility, 'ownerFacility')->for($firstFacility, 'currentFacility')->create();
    Loan::factory()->for(BookItem::factory()->for($book)->for($firstFacility, 'ownerFacility'))->create();
    BookItem::factory()->for($secondFacility, 'ownerFacility')->create();

    $response = $this->actingAs($user)->get(route('books.show', $book));

    $response->assertInertia(fn (Assert $page) => $page->where('book.availability', [
        ['facility_id' => $firstFacility->id, 'facility_name' => $firstFacility->name, 'total_count' => 3, 'available_count' => 2],
        ['facility_id' => $secondFacility->id, 'facility_name' => $secondFacility->name, 'total_count' => 2, 'available_count' => 1],
    ]));
});

test('存在しない図書は 404 を返す', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('books.show', 999));

    $response->assertNotFound();
});

test('ログインしていないと図書詳細からログインページへリダイレクトされる', function () {
    $book = Book::factory()->create();

    $response = $this->get(route('books.show', $book));

    $response->assertRedirect(route('login'));
});
