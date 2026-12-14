<?php

use App\Models\User;

test('guests are redirected to the login page', function () {
    $this->get(route('staff.dashboard'))->assertRedirect(route('login'));
});

test('library users can not open staff pages', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('staff.dashboard'))
        ->assertForbidden();
});

test('staff members can open staff pages', function () {
    $this->actingAs(User::factory()->staff()->create())
        ->get(route('staff.dashboard'))
        ->assertOk();
});
