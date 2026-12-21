<?php

use App\Models\User;

test('pages for features the library does not use are not available', function (string $path) {
    $this->get($path)->assertNotFound();
    $this->actingAs(User::factory()->create())->get($path)->assertNotFound();
})->with([
    'password reset by email' => '/forgot-password',
    'password reset link' => '/reset-password/token',
    'email verification' => '/email/verify',
    'account settings' => '/settings',
    'profile settings' => '/settings/profile',
    'security settings' => '/settings/security',
    'appearance settings' => '/settings/appearance',
]);
