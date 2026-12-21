<?php

use App\Models\User;
use Illuminate\Support\Facades\RateLimiter;

test('login screen can be rendered', function () {
    $response = $this->get(route('login'));

    $response->assertOk();
});

test('users can authenticate with their user card id', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login.store'), [
        'user_card_id' => $user->user_card_id,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('mypage', absolute: false));
});

test('staff members are redirected to the staff dashboard after login', function () {
    $staff = User::factory()->staff()->create();

    $response = $this->post(route('login.store'), [
        'user_card_id' => $staff->user_card_id,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('staff.dashboard', absolute: false));
});

test('users return to the page they tried to open before login', function () {
    $staff = User::factory()->staff()->create();

    $this->get(route('mypage'));

    $response = $this->post(route('login.store'), [
        'user_card_id' => $staff->user_card_id,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('mypage', absolute: false));
});

test('library users are not sent to a staff page requested before login', function () {
    $user = User::factory()->create();

    $this->get(route('staff.dashboard'));

    $response = $this->post(route('login.store'), [
        'user_card_id' => $user->user_card_id,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('mypage', absolute: false));
});

test('logged in users are redirected from the login page to the home page for their role', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('login'))
        ->assertRedirect(route('mypage'));

    $this->actingAs(User::factory()->staff()->create())
        ->get(route('login'))
        ->assertRedirect(route('staff.dashboard'));
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post(route('login.store'), [
        'user_card_id' => $user->user_card_id,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('users can not authenticate with their email address', function () {
    $user = User::factory()->create();

    $this->post(route('login.store'), [
        'user_card_id' => $user->email,
        'password' => 'password',
    ]);

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('logout'));

    $response->assertRedirect(route('login'));

    $this->assertGuest();
});

test('staff members return to the staff dashboard when they log in again after logout', function () {
    $staff = User::factory()->staff()->create();

    $this->actingAs($staff)->followingRedirects()->post(route('logout'));
    $response = $this->post(route('login.store'), [
        'user_card_id' => $staff->user_card_id,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('staff.dashboard'));
});

test('users are rate limited', function () {
    $user = User::factory()->create();

    RateLimiter::increment(md5('login'.implode('|', [$user->user_card_id, '127.0.0.1'])), amount: 5);

    $response = $this->post(route('login.store'), [
        'user_card_id' => $user->user_card_id,
        'password' => 'wrong-password',
    ]);

    $response->assertTooManyRequests();
});
