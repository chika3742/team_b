<?php

use App\Models\Facility;
use App\Models\Reservation;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests can not view a user', function () {
    $user = User::factory()->create();

    $this->get(route('staff.users.show', $user))->assertRedirect(route('login'));
});

test('library users can not view a user', function () {
    $user = User::factory()->create();

    $this->actingAs(User::factory()->create())
        ->get(route('staff.users.show', $user))
        ->assertForbidden();
});

test('staff can view a user', function () {
    $facility = Facility::factory()->create(['name' => '中央館']);
    $user = User::factory()->mustChangePassword()->create([
        'user_card_id' => '1000101',
        'name' => '山田 太郎',
        'phone' => '090-1234-5678',
        'email' => 'taro@example.com',
        'home_facility_id' => $facility->id,
    ]);

    $this->actingAs(User::factory()->staff()->create())
        ->get(route('staff.users.show', $user))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('staff/users/show')
            ->where('user', [
                'id' => $user->id,
                'user_card_id' => '1000101',
                'name' => '山田 太郎',
                'phone' => '090-1234-5678',
                'email' => 'taro@example.com',
                'home_facility' => ['id' => $facility->id, 'name' => '中央館'],
                'must_change_password' => true,
            ])
        );
});

test('staff accounts are not shown', function () {
    $staff = User::factory()->staff()->create();

    $this->actingAs(User::factory()->staff()->create())
        ->get(route('staff.users.show', $staff))
        ->assertNotFound();

});

test('a user that does not exist is not found', function () {
    $this->actingAs(User::factory()->staff()->create())
        ->get(route('staff.users.show', 999999))
        ->assertNotFound();
});

test('a user without a home facility can be viewed', function () {
    $user = User::factory()->create([
        'user_card_id' => '1000101',
        'name' => '田中 自浪',
        'phone' => '090-123-5555',
    ]);

    $this->actingAs(User::factory()->staff()->create())
        ->get(route('staff.users.show', $user))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('user.home_facility', null)
        );
});

test('active reservations are listed from the oldest', function () {
    $user = User::factory()->create();
    $new = Reservation::factory()->for($user)->create(['reserved_at' => now()->subDay()]);
    $old = Reservation::factory()->for($user)->create(['reserved_at' => now()->subDays(3)]);
    Reservation::factory()->for($user)->received()->create();
    Reservation::factory()->create();

    $this->actingAs(User::factory()->staff()->create())
        ->get(route('staff.users.show', $user))
        ->assertInertia(fn (Assert $page) => $page
            ->has('reservations', 2)
            ->where('reservations.0.id', $old->id)
            ->where('reservations.1.id', $new->id)
        );
});
