<?php

use App\Enums\MaterialType;
use App\Models\Book;
use App\Models\BookItem;
use App\Models\Facility;
use App\Models\Loan;
use App\Models\Reservation;
use App\Models\User;

test('未ログインでは 401 を返す', function () {
    $response = $this->getJson(route('staff.books.index'));

    $response->assertUnauthorized();
});

test('利用者ロールでは 403 を返す', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->getJson(route('staff.books.index'));

    $response->assertForbidden();
});

test('図書ごとに在庫数、予約待ちの人数、貸出状況、館ごとの在庫を返す', function () {
    $staff = User::factory()->staff()->create();
    $central = Facility::factory()->create(['name' => '中央館']);
    $south = Facility::factory()->create(['name' => '南館']);
    $book = Book::factory()->create([
        'title' => '銀河鉄道の夜',
        'author' => '宮沢賢治',
        'image_url' => 'https://example.com/ginga.jpg',
    ]);
    Reservation::factory()->notified()->for($book)->for($south, 'receiveFacility')->create();
    BookItem::factory()->for($book)->for($central, 'ownerFacility')->create();
    Loan::factory()->for(BookItem::factory()->for($book)->for($central, 'ownerFacility'))->create();
    Reservation::factory()->count(2)->for($book)->create();

    $response = $this->actingAs($staff)->getJson(route('staff.books.index'));

    $response->assertJsonCount(1, 'books')
        ->assertJsonPath('books.0', [
            'id' => $book->id,
            'title' => '銀河鉄道の夜',
            'author' => '宮沢賢治',
            'image_url' => 'https://example.com/ginga.jpg',
            'available_count' => 1,
            'waiting_count' => 2,
            'status' => 'available',
            'availability' => [
                ['facility_id' => $central->id, 'facility_name' => '中央館', 'total_count' => 2, 'available_count' => 1],
                ['facility_id' => $south->id, 'facility_name' => '南館', 'total_count' => 1, 'available_count' => 0],
            ],
        ]);
});

test('貸出状況で絞り込み、その状況を返す', function (string $status) {
    $staff = User::factory()->staff()->create();
    $availableBook = Book::factory()->create();
    BookItem::factory()->for($availableBook)->create();
    $onLoanBook = Book::factory()->create();
    Loan::factory()->for(BookItem::factory()->for($onLoanBook))->create();
    $expectedBook = ['available' => $availableBook, 'on_loan' => $onLoanBook][$status];

    $response = $this->actingAs($staff)->getJson(route('staff.books.index', ['status' => $status]));

    $response->assertJsonCount(1, 'books')
        ->assertJsonPath('books.0.id', $expectedBook->id)
        ->assertJsonPath('books.0.status', $status);
})->with([
    '在庫あり' => ['available'],
    '貸出中' => ['on_loan'],
]);

test('所蔵館で絞り込むと、その館に今ある所蔵を持つ図書だけを返す', function () {
    $staff = User::factory()->staff()->create();
    $central = Facility::factory()->create();
    $south = Facility::factory()->create();
    $bookAtCentral = Book::factory()->create();
    BookItem::factory()->for($bookAtCentral)->for($south, 'ownerFacility')->for($central, 'currentFacility')->create();
    $bookOwnedByCentral = Book::factory()->create();
    BookItem::factory()->for($bookOwnedByCentral)->for($central, 'ownerFacility')->for($south, 'currentFacility')->create();

    $response = $this->actingAs($staff)->getJson(route('staff.books.index', ['facility_id' => $central->id]));

    $response->assertJsonCount(1, 'books')
        ->assertJsonPath('books.0.id', $bookAtCentral->id);
});

test('所蔵館で絞り込んでも、貸出状況は全館の所蔵で判定する', function () {
    $staff = User::factory()->staff()->create();
    $central = Facility::factory()->create();
    $south = Facility::factory()->create();
    $book = Book::factory()->create();
    Loan::factory()->for(BookItem::factory()->for($book)->for($central, 'ownerFacility'))->create();
    BookItem::factory()->for($book)->for($south, 'ownerFacility')->create();

    $response = $this->actingAs($staff)->getJson(route('staff.books.index', [
        'facility_id' => $central->id,
        'status' => 'available',
    ]));

    $response->assertJsonCount(1, 'books')
        ->assertJsonPath('books.0.id', $book->id)
        ->assertJsonPath('books.0.status', 'available');
});

test('キーワードと資料種別の両方に一致する図書だけを返す', function () {
    $staff = User::factory()->staff()->create();
    $matchingBook = Book::factory()->create(['author' => '宮沢賢治', 'material_type' => MaterialType::Book]);
    Book::factory()->create(['author' => '宮沢賢治', 'material_type' => MaterialType::Dvd]);
    Book::factory()->create(['author' => '夏目漱石', 'material_type' => MaterialType::Book]);

    $response = $this->actingAs($staff)->getJson(route('staff.books.index', ['q' => '宮沢', 'material_type' => 'book']));

    $response->assertJsonCount(1, 'books')
        ->assertJsonPath('books.0.id', $matchingBook->id);
});

test('不正な絞り込み条件は 422 を返す', function (array $query, string $field, string $message) {
    $staff = User::factory()->staff()->create();

    $response = $this->actingAs($staff)->getJson(route('staff.books.index', $query));

    $response->assertUnprocessable()
        ->assertJsonValidationErrors([$field => $message]);
})->with([
    '存在しない貸出状況' => [['status' => 'lost'], 'status', 'The selected status is invalid.'],
    '数値でない所蔵館' => [['facility_id' => 'abc'], 'facility_id', 'The facility id field must be an integer.'],
]);
