<?php

use App\Enums\UserRole;
use App\Models\Facility;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests can not open the page for editing a user', function () {
    $user = User::factory()->create();

    $this->get(route('staff.users.edit', $user))->assertRedirect(route('login'));
});

test('library users can not open the page for editing a user', function () {
    $user = User::factory()->create();

    $this->actingAs(User::factory()->create())
        ->get(route('staff.users.edit', $user))
        ->assertForbidden();
});

test('staff can open the page for editing a user', function () {
    $facility = Facility::factory()->create(['name' => '中央館']);
    $user = User::factory()->create([
        'user_card_id' => '1000101',
        'name' => '山田 太郎',
        'phone' => '090-1234-5678',
        'email' => 'taro@example.com',
        'home_facility_id' => $facility->id,
    ]);

    $this->actingAs(User::factory()->staff()->create())
        ->get(route('staff.users.edit', $user))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('staff/users/edit')
            ->where('user', [
                'id' => $user->id,
                'user_card_id' => '1000101',
                'name' => '山田 太郎',
                'phone' => '090-1234-5678',
                'email' => 'taro@example.com',
                'home_facility_id' => $facility->id,
            ])
            ->where('facilities', [['id' => $facility->id, 'name' => '中央館']])
        );
});

test('staff accounts can not be edited', function () {
    $staff = User::factory()->staff()->create();

    $this->actingAs(User::factory()->staff()->create())
        ->get(route('staff.users.edit', $staff))
        ->assertNotFound();
});

test('guests and library users can not update a user', function () {
    $user = User::factory()->create(['name' => '山田 太郎']);

    $this->patch(route('staff.users.update', $user), validUserUpdate())
        ->assertRedirect(route('login'));
    $this->actingAs(User::factory()->create())
        ->patch(route('staff.users.update', $user), validUserUpdate())
        ->assertForbidden();

    expect($user->refresh()->name)->toBe('山田 太郎');
});

test('staff can update a user', function () {
    $facility = Facility::factory()->create();
    $user = User::factory()->create();

    $this->actingAs(User::factory()->staff()->create())
        ->patch(route('staff.users.update', $user), validUserUpdate([
            'name' => '山田　花子',
            'home_facility_id' => $facility->id,
        ]))
        ->assertRedirect(route('staff.users.show', $user))
        ->assertInertiaFlash('toast', ['type' => 'success', 'message' => '保存しました']);

    expect($user->refresh())
        ->name->toBe('山田 花子')
        ->phone->toBe('090-1111-2222')
        ->email->toBe('hanako@example.com')
        ->home_facility_id->toBe($facility->id);
});

test('the email and the home facility can be cleared', function () {
    $user = User::factory()->create([
        'home_facility_id' => Facility::factory(),
    ]);

    $this->actingAs(User::factory()->staff()->create())
        ->patch(route('staff.users.update', $user), validUserUpdate(['email' => '', 'home_facility_id' => '']))
        ->assertSessionHasNoErrors();

    expect($user->refresh())
        ->email->toBeNull()
        ->home_facility_id->toBeNull();
});

test('a user is not updated without a name', function () {
    $user = User::factory()->create(['name' => '山田 太郎']);

    $this->actingAs(User::factory()->staff()->create())
        ->patch(route('staff.users.update', $user), validUserUpdate(['name' => '']))
        ->assertSessionHasErrors(['name' => '名前を入力してください']);

    expect($user->refresh()->name)->toBe('山田 太郎');
});

test('a user can keep their own email', function () {
    $user = User::factory()->create(['email' => 'taro@example.com']);

    $this->actingAs(User::factory()->staff()->create())
        ->patch(route('staff.users.update', $user), validUserUpdate(['email' => 'taro@example.com']))
        ->assertSessionHasNoErrors();

    expect($user->refresh())
        ->name->toBe('山田 花子')
        ->email->toBe('taro@example.com');
});

test('a user can not take the email of another user', function () {
    User::factory()->create(['email' => 'other@example.com']);
    $user = User::factory()->create(['email' => 'taro@example.com']);

    $this->actingAs(User::factory()->staff()->create())
        ->patch(route('staff.users.update', $user), validUserUpdate(['email' => 'other@example.com']))
        ->assertSessionHasErrors(['email' => 'このメールアドレスは登録済みです']);

    expect($user->refresh()->email)->toBe('taro@example.com');
});

test('the card id and the role can not be changed', function () {
    $user = User::factory()->create(['user_card_id' => '1000101']);

    $this->actingAs(User::factory()->staff()->create())
        ->patch(route('staff.users.update', $user), validUserUpdate([
            'user_card_id' => '9999999',
            'role' => 'staff',
        ]))
        ->assertSessionHasNoErrors();

    expect($user->refresh())
        ->name->toBe('山田 花子')
        ->user_card_id->toBe('1000101')
        ->role->toBe(UserRole::User);
});

test('staff accounts can not be updated', function () {
    $staff = User::factory()->staff()->create(['name' => '佐藤 一郎']);

    $this->actingAs(User::factory()->staff()->create())
        ->patch(route('staff.users.update', $staff), validUserUpdate())
        ->assertNotFound();

    expect($staff->refresh()->name)->toBe('佐藤 一郎');
});

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function validUserUpdate(array $overrides = []): array
{
    return [
        'name' => '山田 花子',
        'phone' => '090-1111-2222',
        'email' => 'hanako@example.com',
        'home_facility_id' => null,
        ...$overrides,
    ];
}
