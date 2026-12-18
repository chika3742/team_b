<?php

use App\Models\User;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('the old dashboard redirects to the home page for the role', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('dashboard'))
        ->assertRedirect(route('mypage'));

    $this->actingAs(User::factory()->staff()->create())
        ->get(route('dashboard'))
        ->assertRedirect(route('staff.dashboard'));
});
