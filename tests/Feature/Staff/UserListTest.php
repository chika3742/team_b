<?php

use App\Models\Reservation;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests can not view the user list', function () {
    $this->get(route('staff.users.index'))->assertRedirect(route('login'));
});

test('library users can not view the user list', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('staff.users.index'))
        ->assertForbidden();
});

test('staff see library users ordered by card id without staff accounts', function () {
    $staff = User::factory()->staff()->create(['user_card_id' => '0000001']);
    User::factory()->create(['user_card_id' => '1000102']);
    User::factory()->create(['user_card_id' => '1000101']);

    $this->actingAs($staff)
        ->get(route('staff.users.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('staff/users/index')
            ->has('users.data', 2)
            ->where('users.data.0.user_card_id', '1000101')
            ->where('users.data.1.user_card_id', '1000102')
        );
});

test('each row has only the listed fields', function () {
    $user = User::factory()->create([
        'user_card_id' => '1000101',
        'name' => '山田 太郎',
        'phone' => '090-1234-5678',
        'email' => 'taro@example.com',
    ]);

    $this->actingAs(User::factory()->staff()->create())
        ->get(route('staff.users.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('users.data.0', fn (Assert $row) => $row
                ->where('id', $user->id)
                ->where('user_card_id', '1000101')
                ->where('name', '山田 太郎')
                ->where('phone', '090-1234-5678')
                ->where('email', 'taro@example.com')
                ->where('reservation_count', 0)
            )
        );
});

test('the keyword matches the start of the card id or any part of the name', function (string $keyword, array $expectedCardIds) {
    User::factory()->create(['user_card_id' => '1000101', 'name' => '山田 太郎']);
    User::factory()->create(['user_card_id' => '1000102', 'name' => '佐藤 花子']);
    User::factory()->create(['user_card_id' => '5100999', 'name' => '鈴木 一郎']);
    User::factory()->staff()->create(['user_card_id' => '1000999', 'name' => '花子 職員']);

    $this->actingAs(User::factory()->staff()->create(['user_card_id' => '0000001']))
        ->get(route('staff.users.index', ['keyword' => $keyword]))
        ->assertInertia(fn (Assert $page) => $page
            ->where('users.data', fn ($rows) => collect($rows)->pluck('user_card_id')->all() === $expectedCardIds)
            ->where('keyword', $keyword)
        );
})->with([
    'card id prefix' => ['100', ['1000101', '1000102']],
    'card id middle does not match' => ['00999', []],
    'part of the name' => ['花子', ['1000102']],
]);

test('the reservation count only includes reservations not yet received', function () {
    $user = User::factory()->create();
    Reservation::factory()->for($user)->create();
    Reservation::factory()->for($user)->notified()->create();
    Reservation::factory()->for($user)->received()->create();

    $this->actingAs(User::factory()->staff()->create())
        ->get(route('staff.users.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('users.data.0.reservation_count', 2)
        );
});

test('the list shows 20 users per page and keeps the keyword in the page links', function () {
    User::factory()->count(21)->sequence(fn ($sequence) => [
        'user_card_id' => sprintf('1%06d', $sequence->index),
    ])->create();

    $this->actingAs(User::factory()->staff()->create(['user_card_id' => '0000001']))
        ->get(route('staff.users.index', ['keyword' => '1']))
        ->assertInertia(fn (Assert $page) => $page
            ->has('users.data', 20)
            ->where('users.meta.total', 21)
            ->where('users.links.next', route('staff.users.index', ['keyword' => '1', 'page' => 2]))
        );
});

test('the keyword must be at most 100 characters', function () {
    $this->actingAs(User::factory()->staff()->create())
        ->get(route('staff.users.index', ['keyword' => str_repeat('あ', 101)]))
        ->assertSessionHasErrors('keyword');
});
