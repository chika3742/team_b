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
    $response->assertRedirect(route('dashboard', absolute: false));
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

    $response->assertRedirect(route('home'));

    $this->assertGuest();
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
