<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

const TEMPORARY_PASSWORD = 'Xk7mPq2wRt';

test('guests can not open the password change page', function () {
    $this->get(route('password.change.edit'))->assertRedirect(route('login'));
});

test('users with a temporary password can open the password change page', function () {
    $this->actingAs(User::factory()->mustChangePassword()->create())
        ->get(route('password.change.edit'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('auth/change-password'));
});

test('users who already chose a password are sent to the home page for their role', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('password.change.edit'))
        ->assertRedirect(route('mypage'));
});

test('users can replace their temporary password', function (string $password) {
    $user = User::factory()->mustChangePassword()->create(['password' => TEMPORARY_PASSWORD]);

    $this->actingAs($user)
        ->put(route('password.change.update'), [
            'password' => $password,
            'password_confirmation' => $password,
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('mypage'));

    $user->refresh();

    expect($user->must_change_password)->toBeFalse()
        ->and(Hash::check($password, $user->password))->toBeTrue();
})->with([
    'longer than the minimum' => 'my-new-pass1',
    'exactly 8 characters' => 'abcd1234',
]);

test('staff members are sent to the staff dashboard after changing their password', function () {
    $this->actingAs(User::factory()->staff()->mustChangePassword()->create())
        ->put(route('password.change.update'), [
            'password' => 'my-new-pass1',
            'password_confirmation' => 'my-new-pass1',
        ])
        ->assertRedirect(route('staff.dashboard'));
});

test('invalid passwords are rejected and the temporary password stays', function (string $password, string $confirmation, string $message) {
    $user = User::factory()->mustChangePassword()->create(['password' => TEMPORARY_PASSWORD]);

    $this->actingAs($user)
        ->put(route('password.change.update'), [
            'password' => $password,
            'password_confirmation' => $confirmation,
        ])
        ->assertSessionHasErrors(['password' => $message]);

    $user->refresh();

    expect($user->must_change_password)->toBeTrue()
        ->and(Hash::check(TEMPORARY_PASSWORD, $user->password))->toBeTrue();
})->with([
    'same as the temporary password' => [TEMPORARY_PASSWORD, TEMPORARY_PASSWORD, '仮パスワードとは違うパスワードにしてください'],
    'confirmation does not match' => ['my-new-pass1', 'other-pass1', '確認用のパスワードと一致しません'],
    '7 characters' => ['abcd123', 'abcd123', '8文字以上で入力してください'],
    'empty' => ['', '', 'パスワードを入力してください'],
]);

test('users who already chose a password can not change it from this page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('password.change.update'), [
            'password' => 'my-new-pass1',
            'password_confirmation' => 'my-new-pass1',
        ])
        ->assertForbidden();

    expect(Hash::check('password', $user->refresh()->password))->toBeTrue();
});

test('users with a temporary password land on the password change page after login', function () {
    $user = User::factory()->mustChangePassword()->create();

    $this->followingRedirects()
        ->post(route('login.store'), [
            'user_card_id' => $user->user_card_id,
            'password' => 'password',
        ])
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('auth/change-password'));
});

test('users with a temporary password are sent to the password change page from other pages', function (string $routeName) {
    $this->actingAs(User::factory()->mustChangePassword()->create())
        ->get(route($routeName))
        ->assertRedirect(route('password.change.edit'));
})->with(['home', 'login', 'mypage', 'staff.dashboard']);

test('staff members with a temporary password can not open staff pages', function () {
    $this->actingAs(User::factory()->staff()->mustChangePassword()->create())
        ->get(route('staff.dashboard'))
        ->assertRedirect(route('password.change.edit'));
});

test('users with a temporary password can logout', function () {
    $this->actingAs(User::factory()->mustChangePassword()->create())
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});

test('users can open other pages after changing their temporary password', function () {
    $this->actingAs(User::factory()->mustChangePassword()->create())
        ->put(route('password.change.update'), [
            'password' => 'my-new-pass1',
            'password_confirmation' => 'my-new-pass1',
        ]);

    $this->get(route('mypage'))->assertOk();
});
