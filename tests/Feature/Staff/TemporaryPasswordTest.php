<?php

use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

test('guests and library users can not reissue a temporary password', function () {
    $user = User::factory()->create();

    $this->post(route('staff.users.temporary-password.store', $user), ['password' => 'password'])
        ->assertRedirect(route('login'));
    $this->actingAs(User::factory()->create())
        ->post(route('staff.users.temporary-password.store', $user), ['password' => 'password'])
        ->assertForbidden();

    expect(Hash::check('password', $user->refresh()->password))->toBeTrue();
});

test('staff can reissue a temporary password', function () {
    $user = User::factory()->create();
    $reservation = Reservation::factory()->for($user)->create();

    $response = $this->actingAs(User::factory()->staff()->create())
        ->post(route('staff.users.temporary-password.store', $user), ['password' => 'password'])
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('staff/users/show')
            ->where('user.id', $user->id)
            ->where('user.must_change_password', true)
            ->where('reservations.0.id', $reservation->id)
            ->has('temporary_password')
        );

    $temporaryPassword = $response->inertiaProps('temporary_password');

    expect($user->refresh())
        ->must_change_password->toBeTrue()
        ->password->not->toBe($temporaryPassword)
        ->and(Hash::check($temporaryPassword, $user->password))->toBeTrue();
});

test('only the reissued temporary password works after it is reissued', function () {
    $user = User::factory()->create();

    $temporaryPassword = $this->actingAs(User::factory()->staff()->create())
        ->post(route('staff.users.temporary-password.store', $user), ['password' => 'password'])
        ->inertiaProps('temporary_password');
    $this->post(route('logout'));

    $this->post(route('login.store'), ['user_card_id' => $user->user_card_id, 'password' => 'password']);
    $this->assertGuest();

    $this->post(route('login.store'), ['user_card_id' => $user->user_card_id, 'password' => $temporaryPassword]);
    $this->assertAuthenticatedAs($user);
    $this->get(route('mypage'))->assertRedirect(route('password.change.edit'));
});

test('a temporary password is not reissued without the password of the staff member', function (string $password, string $message) {
    $staff = User::factory()->staff()->create(['password' => 'staff-password']);
    $user = User::factory()->create(['password' => 'user-password']);

    $this->actingAs($staff)
        ->post(route('staff.users.temporary-password.store', $user), ['password' => $password])
        ->assertSessionHasErrors(['password' => $message]);

    expect($user->refresh())
        ->must_change_password->toBeFalse()
        ->and(Hash::check('user-password', $user->password))->toBeTrue();
})->with([
    'empty' => ['', 'パスワードを入力してください'],
    'wrong password' => ['wrong-password', 'パスワードが違います'],
    'password of the library user' => ['user-password', 'パスワードが違います'],
]);

test('a temporary password is not issued for staff accounts', function () {
    $staff = User::factory()->staff()->create();

    $this->actingAs(User::factory()->staff()->create())
        ->post(route('staff.users.temporary-password.store', $staff), ['password' => 'password'])
        ->assertNotFound();

    expect($staff->refresh()->must_change_password)->toBeFalse();
});

test('reissuing is limited to six attempts per minute', function () {
    $user = User::factory()->create();
    $this->actingAs(User::factory()->staff()->create());

    foreach (range(1, 6) as $attempt) {
        $this->post(route('staff.users.temporary-password.store', $user), ['password' => 'wrong-password'])
            ->assertSessionHasErrors('password');
    }

    $this->post(route('staff.users.temporary-password.store', $user), ['password' => 'password'])
        ->assertTooManyRequests();
});
