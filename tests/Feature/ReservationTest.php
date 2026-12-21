<?php

use App\Enums\ReservationStatus;
use App\Enums\UserRole;
use App\Models\Book;
use App\Models\Facility;
use App\Models\Reservation;
use App\Models\User;

test('an authenticated user can create their own reservation', function () {
    $user = User::factory()->create();
    $book = Book::factory()->create();
    $facility = Facility::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/dashboard')
        ->post(route('reservations.store'), [
            'book_id' => $book->id,
            'receive_facility_id' => $facility->id,
        ]);

    $response
        ->assertRedirect('/dashboard')
        ->assertSessionHas('status', '予約を登録しました。');

    $this->assertDatabaseHas('reservations', [
        'user_id' => $user->id,
        'book_id' => $book->id,
        'receive_facility_id' => $facility->id,
        'notified_at' => null,
        'received_at' => null,
    ]);
});

test('a staff user can create a reservation for another user', function () {
    $staff = User::factory()->create(['role' => UserRole::Staff]);
    $targetUser = User::factory()->create();
    $book = Book::factory()->create();
    $facility = Facility::factory()->create();

    $response = $this
        ->actingAs($staff)
        ->from('/dashboard')
        ->post(route('staff.reservations.store'), [
            'user_card_id' => $targetUser->user_card_id,
            'identity_verified' => true,
            'book_id' => $book->id,
            'receive_facility_id' => $facility->id,
        ]);

    $response
        ->assertRedirect('/dashboard')
        ->assertSessionHas('status', '利用者の代理予約を登録しました。');

    $this->assertDatabaseHas('reservations', [
        'user_id' => $targetUser->id,
        'book_id' => $book->id,
        'receive_facility_id' => $facility->id,
    ]);
});

test('the same user cannot reserve the same unreceived book twice', function () {
    $user = User::factory()->create();
    $book = Book::factory()->create();
    $facility = Facility::factory()->create();

    Reservation::factory()->create([
        'user_id' => $user->id,
        'book_id' => $book->id,
        'receive_facility_id' => $facility->id,
    ]);

    $response = $this
        ->actingAs($user)
        ->from('/dashboard')
        ->post(route('reservations.store'), [
            'book_id' => $book->id,
            'receive_facility_id' => $facility->id,
        ]);

    $response
        ->assertRedirect('/dashboard')
        ->assertSessionHasErrors('book_id');
});

test('the same user can reserve a received book again', function () {
    $user = User::factory()->create();
    $book = Book::factory()->create();
    $facility = Facility::factory()->create();

    Reservation::factory()->received()->create([
        'user_id' => $user->id,
        'book_id' => $book->id,
        'receive_facility_id' => $facility->id,
    ]);

    $response = $this
        ->actingAs($user)
        ->from('/dashboard')
        ->post(route('reservations.store'), [
            'book_id' => $book->id,
            'receive_facility_id' => $facility->id,
        ]);

    $response
        ->assertRedirect('/dashboard')
        ->assertSessionDoesntHaveErrors();

    $this->assertDatabaseCount('reservations', 2);
});

test('a regular user cannot create a staff proxy reservation', function () {
    $user = User::factory()->create();
    $targetUser = User::factory()->create();
    $book = Book::factory()->create();
    $facility = Facility::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post(route('staff.reservations.store'), [
            'user_card_id' => $targetUser->user_card_id,
            'identity_verified' => true,
            'book_id' => $book->id,
            'receive_facility_id' => $facility->id,
        ]);

    $response->assertForbidden();
    $this->assertDatabaseCount('reservations', 0);
});

test('staff proxy reservation requires identity verification', function () {
    $staff = User::factory()->create(['role' => UserRole::Staff]);
    $targetUser = User::factory()->create();
    $book = Book::factory()->create();
    $facility = Facility::factory()->create();

    $response = $this
        ->actingAs($staff)
        ->from('/dashboard')
        ->post(route('staff.reservations.store'), [
            'user_card_id' => $targetUser->user_card_id,
            'identity_verified' => false,
            'book_id' => $book->id,
            'receive_facility_id' => $facility->id,
        ]);

    $response
        ->assertRedirect('/dashboard')
        ->assertSessionHasErrors('identity_verified');
    $this->assertDatabaseCount('reservations', 0);
});

test('reservation position follows reserved_at and id for first come first served order', function () {
    $book = Book::factory()->create();
    $facility = Facility::factory()->create();
    $firstUser = User::factory()->create();
    $secondUser = User::factory()->create();
    $thirdUser = User::factory()->create();

    $first = Reservation::factory()->create([
        'user_id' => $firstUser->id,
        'book_id' => $book->id,
        'receive_facility_id' => $facility->id,
        'reserved_at' => '2026-12-21 10:00:00',
    ]);
    $second = Reservation::factory()->create([
        'user_id' => $secondUser->id,
        'book_id' => $book->id,
        'receive_facility_id' => $facility->id,
        'reserved_at' => '2026-12-21 11:00:00',
    ]);
    $third = Reservation::factory()->create([
        'user_id' => $thirdUser->id,
        'book_id' => $book->id,
        'receive_facility_id' => $facility->id,
        'reserved_at' => '2026-12-21 12:00:00',
    ]);

    expect($first->position)->toBe(1);
    expect($second->position)->toBe(2);
    expect($third->position)->toBe(3);
});

test('reservation position updates when an earlier reservation is deleted', function () {
    $book = Book::factory()->create();
    $facility = Facility::factory()->create();
    $first = Reservation::factory()->create([
        'book_id' => $book->id,
        'receive_facility_id' => $facility->id,
        'reserved_at' => '2026-12-21 10:00:00',
    ]);
    $second = Reservation::factory()->create([
        'book_id' => $book->id,
        'receive_facility_id' => $facility->id,
        'reserved_at' => '2026-12-21 11:00:00',
    ]);

    expect($second->position)->toBe(2);

    $first->delete();

    expect($second->fresh()->position)->toBe(1);
});

test('reservation position does not count reservations that have already been notified', function () {
    $book = Book::factory()->create();
    $facility = Facility::factory()->create();
    $notified = Reservation::factory()->notified()->create([
        'book_id' => $book->id,
        'receive_facility_id' => $facility->id,
        'reserved_at' => '2026-12-21 10:00:00',
    ]);
    $waiting = Reservation::factory()->create([
        'book_id' => $book->id,
        'receive_facility_id' => $facility->id,
        'reserved_at' => '2026-12-21 11:00:00',
    ]);

    expect($notified->position)->toBe(0);
    expect($waiting->position)->toBe(1);
});

test('reservation status is derived from notification and receipt timestamps', function () {
    $waiting = Reservation::factory()->create();
    $available = Reservation::factory()->notified()->create();
    $received = Reservation::factory()->received()->create();

    expect($waiting->status)->toBe(ReservationStatus::Waiting);
    expect($available->status)->toBe(ReservationStatus::Available);
    expect($received->status)->toBe(ReservationStatus::Received);

    expect($waiting->status->value)->toBe('waiting');
    expect($available->status->value)->toBe('available');
    expect($received->status->value)->toBe('received');
});

test('guest cannot create a reservation', function () {
    $book = Book::factory()->create();
    $facility = Facility::factory()->create();

    $response = $this->post(route('reservations.store'), [
        'book_id' => $book->id,
        'receive_facility_id' => $facility->id,
    ]);

    $response->assertRedirect(route('login'));
    $this->assertDatabaseCount('reservations', 0);
});

test('reservation creation requires a valid book and receive facility', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/dashboard')
        ->post(route('reservations.store'), [
            'book_id' => 999999,
            'receive_facility_id' => 999999,
        ]);

    $response
        ->assertRedirect('/dashboard')
        ->assertSessionHasErrors(['book_id', 'receive_facility_id']);
    $this->assertDatabaseCount('reservations', 0);
});

test('staff proxy reservation requires a valid user card id', function () {
    $staff = User::factory()->create(['role' => UserRole::Staff]);
    $book = Book::factory()->create();
    $facility = Facility::factory()->create();

    $response = $this
        ->actingAs($staff)
        ->from('/dashboard')
        ->post(route('staff.reservations.store'), [
            'user_card_id' => 'not-found',
            'identity_verified' => true,
            'book_id' => $book->id,
            'receive_facility_id' => $facility->id,
        ]);

    $response
        ->assertRedirect('/dashboard')
        ->assertSessionHasErrors('user_card_id');
    $this->assertDatabaseCount('reservations', 0);
});
