<?php

use App\Models\Book;
use App\Models\Facility;
use App\Models\Reservation;
use App\Models\User;

test('未ログインでは 401 を返す', function () {
    $response = $this->getJson(route('staff.reservations.index'));

    $response->assertUnauthorized();
});

test('利用者ロールでは 403 を返す', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->getJson(route('staff.reservations.index'));

    $response->assertForbidden();
});

test('予約ごとに利用者、図書、受取館、状態を返す', function () {
    $staff = User::factory()->staff()->create();
    $user = User::factory()->create(['name' => '山田太郎', 'user_card_id' => '1000101']);
    $book = Book::factory()->create(['title' => '銀河鉄道の夜', 'image_url' => 'https://example.com/ginga.jpg']);
    $facility = Facility::factory()->create(['name' => '中央館']);
    $reservation = Reservation::factory()->for($user)->for($book)->for($facility, 'receiveFacility')->create();

    $response = $this->actingAs($staff)->getJson(route('staff.reservations.index'));

    $response->assertJsonCount(1, 'reservations')
        ->assertJsonPath('reservations.0', [
            'id' => $reservation->id,
            'user_name' => '山田太郎',
            'user_card_id' => '1000101',
            'book_title' => '銀河鉄道の夜',
            'book_image_url' => 'https://example.com/ginga.jpg',
            'receive_facility_name' => '中央館',
            'status' => 'waiting',
        ]);
});

test('状態で絞り込み、指定がなければ順番待ちの予約だけを返す', function (array $query, array $expectedStatuses) {
    $staff = User::factory()->staff()->create();
    Reservation::factory()->create(['reserved_at' => now()->subDays(3)]);
    Reservation::factory()->notified()->create(['reserved_at' => now()->subDays(2)]);
    Reservation::factory()->received()->create(['reserved_at' => now()->subDay()]);

    $response = $this->actingAs($staff)->getJson(route('staff.reservations.index', $query));

    expect($response->json('reservations.*.status'))->toBe($expectedStatuses);
})->with([
    '指定なし' => [[], ['waiting']],
    '順番待ち' => [['status' => 'waiting'], ['waiting']],
    '受取可能' => [['status' => 'available'], ['available']],
    '受取済み' => [['status' => 'received'], ['received']],
    'すべて' => [['status' => 'all'], ['waiting', 'available', 'received']],
]);

test('検索欄の文字が書名か著者の一部、または利用者 ID の全体に一致する予約だけを返す', function (string $keyword, array $expectedTitles) {
    $staff = User::factory()->staff()->create();
    $yamada = User::factory()->create(['user_card_id' => '1001984']);
    $sato = User::factory()->create(['user_card_id' => '1000102']);
    $ginga = Book::factory()->create(['title' => '銀河鉄道の夜', 'author' => '宮沢賢治']);
    $orwell = Book::factory()->create(['title' => '1984', 'author' => 'ジョージ・オーウェル']);
    Reservation::factory()->for($yamada)->for($ginga)->create(['reserved_at' => now()->subDays(2)]);
    Reservation::factory()->for($sato)->for($orwell)->create(['reserved_at' => now()->subDay()]);

    $response = $this->actingAs($staff)->getJson(route('staff.reservations.index', ['q' => $keyword]));

    expect($response->json('reservations.*.book_title'))->toBe($expectedTitles);
})->with([
    '書名の一部' => ['鉄道', ['銀河鉄道の夜']],
    '著者の一部' => ['オーウェル', ['1984']],
    '利用者 ID の全体' => ['1001984', ['銀河鉄道の夜']],
    '利用者 ID の一部でもある書名' => ['1984', ['1984']],
    '利用者 ID の一部だけ' => ['10001', []],
]);

test('検索欄と受取館と状態のすべてに一致する予約だけを返す', function () {
    $staff = User::factory()->staff()->create();
    $user = User::factory()->create(['user_card_id' => '1000101']);
    $central = Facility::factory()->create();
    $matchingReservation = Reservation::factory()->notified()->for($user)->for($central, 'receiveFacility')->create();
    Reservation::factory()->notified()->for($central, 'receiveFacility')->create();
    Reservation::factory()->notified()->for($user)->create();
    Reservation::factory()->for($user)->for($central, 'receiveFacility')->create();

    $response = $this->actingAs($staff)->getJson(route('staff.reservations.index', [
        'q' => '1000101',
        'facility_id' => $central->id,
        'status' => 'available',
    ]));

    $response->assertJsonCount(1, 'reservations')
        ->assertJsonPath('reservations.0.id', $matchingReservation->id);
});

test('予約日時の古い順に 20 件ずつ返し、次のページへ絞り込み条件を引き継ぐ', function () {
    $staff = User::factory()->staff()->create();
    $newest = Reservation::factory()->create(['reserved_at' => now()]);
    $oldest = Reservation::factory()->create(['reserved_at' => now()->subDays(60)]);
    Reservation::factory()->count(19)->create(['reserved_at' => now()->subDays(30)]);

    $firstPage = $this->actingAs($staff)->getJson(route('staff.reservations.index', ['status' => 'all']));
    $secondPage = $this->actingAs($staff)->getJson($firstPage->json('links.next'));

    $firstPage->assertJsonCount(20, 'reservations')
        ->assertJsonPath('reservations.0.id', $oldest->id)
        ->assertJsonPath('meta.total', 21);
    $secondPage->assertJsonCount(1, 'reservations')
        ->assertJsonPath('reservations.0.id', $newest->id);
    expect($firstPage->json('links.next'))->toContain('status=all');
});

test('予約が増えてもクエリの数は変わらない', function () {
    $staff = User::factory()->staff()->create();
    Reservation::factory()->count(3)->create();

    // 件数、予約、利用者、図書、受取館の 5 つ
    $this->expectsDatabaseQueryCount(5);

    $this->actingAs($staff)->getJson(route('staff.reservations.index'))->assertJsonCount(3, 'reservations');
});

test('不正な絞り込み条件は 422 を返す', function (array $query, string $field, string $message) {
    $staff = User::factory()->staff()->create();

    $response = $this->actingAs($staff)->getJson(route('staff.reservations.index', $query));

    $response->assertUnprocessable()
        ->assertJsonValidationErrors([$field => $message]);
})->with([
    '長すぎる検索文字' => [['q' => str_repeat('あ', 101)], 'q', 'The q field must not be greater than 100 characters.'],
    '存在しない状態' => [['status' => 'lost'], 'status', 'The selected status is invalid.'],
    '数値でない受取館' => [['facility_id' => 'abc'], 'facility_id', 'The facility id field must be an integer.'],
]);
