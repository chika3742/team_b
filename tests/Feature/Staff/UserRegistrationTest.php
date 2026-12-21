<?php

use App\Enums\UserRole;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function registrationInput(array $overrides = []): array
{
    return [
        'user_card_id' => '1000002',
        'name' => '山田花子',
        'phone' => '090-1234-5678',
        'email' => 'hanako@example.com',
        'home_facility_id' => Facility::factory()->create(['name' => '中央館'])->id,
        ...$overrides,
    ];
}

test('guests can not register users', function () {
    $this->get(route('staff.users.create'))->assertRedirect(route('login'));
    $this->post(route('staff.users.store'), registrationInput())->assertRedirect(route('login'));

    $this->assertDatabaseCount('users', 0);
});

test('library users can not register users', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('staff.users.create'))->assertForbidden();
    $this->post(route('staff.users.store'), registrationInput())->assertForbidden();

    $this->assertDatabaseCount('users', 1);
});

test('the registration page lists the facilities', function () {
    $facility = Facility::factory()->create(['name' => '中央館']);

    $this->actingAs(User::factory()->staff()->create())
        ->get(route('staff.users.create'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('staff/users/create')
            ->where('facilities', [['id' => $facility->id, 'name' => '中央館']])
            ->missing('registered')
        );
});

test('staff can register a user with a temporary password', function () {
    $input = registrationInput();

    $response = $this->actingAs(User::factory()->staff()->create())
        ->post(route('staff.users.store'), $input)
        ->assertInertia(fn (Assert $page) => $page
            ->component('staff/users/create')
            ->where('registered.user_card_id', '1000002')
            ->where('registered.home_facility_name', '中央館')
            ->has('registered.temporary_password')
        );

    $temporaryPassword = $response->inertiaProps('registered.temporary_password');
    $user = User::query()->where('user_card_id', '1000002')->sole();

    expect($user)
        ->name->toBe('山田花子')
        ->phone->toBe('090-1234-5678')
        ->email->toBe('hanako@example.com')
        ->home_facility_id->toBe($input['home_facility_id'])
        ->role->toBe(UserRole::User)
        ->must_change_password->toBeTrue()
        ->password->not->toBe($temporaryPassword);
    expect(Hash::check($temporaryPassword, $user->password))->toBeTrue();
    expect(json_encode(session()->all()))->not->toContain($temporaryPassword);
});

test('the registered user can log in with the temporary password', function () {
    $temporaryPassword = $this->actingAs(User::factory()->staff()->create())
        ->post(route('staff.users.store'), registrationInput())
        ->inertiaProps('registered.temporary_password');

    $this->post(route('logout'));
    $this->post(route('login.store'), ['user_card_id' => '1000002', 'password' => $temporaryPassword]);

    $this->assertAuthenticatedAs(User::query()->where('user_card_id', '1000002')->sole());
    $this->get(route('mypage'))->assertRedirect(route('password.change.edit'));
});

test('a user can be registered without an email address', function () {
    $this->actingAs(User::factory()->staff()->create())
        ->post(route('staff.users.store'), registrationInput(['email' => '']))
        ->assertOk();

    expect(User::query()->where('user_card_id', '1000002')->sole()->email)->toBeNull();
});

test('a user can be registered without a home facility', function () {
    $this->actingAs(User::factory()->staff()->create())
        ->post(route('staff.users.store'), registrationInput(['home_facility_id' => '']))
        ->assertInertia(fn (Assert $page) => $page->where('registered.home_facility_name', null));

    expect(User::query()->where('user_card_id', '1000002')->sole()->home_facility_id)->toBeNull();
});

test('spaces in the name become a single half-width space', function (string $name) {
    $this->actingAs(User::factory()->staff()->create())
        ->post(route('staff.users.store'), registrationInput(['name' => $name]))
        ->assertOk();

    expect(User::query()->where('user_card_id', '1000002')->sole()->name)->toBe('山田 花子');
})->with([
    'half-width space' => ['山田 花子'],
    'full-width space' => ['山田　花子'],
    'repeated spaces' => ['　山田 　 花子 '],
]);

test('the role can not be set from the form', function () {
    $this->actingAs(User::factory()->staff()->create())
        ->post(route('staff.users.store'), registrationInput(['role' => 'staff', 'must_change_password' => false]))
        ->assertOk();

    expect(User::query()->where('user_card_id', '1000002')->sole())
        ->role->toBe(UserRole::User)
        ->must_change_password->toBeTrue();
});

test('invalid input is rejected', function (array $overrides, string $field, string $message) {
    User::factory()->create(['user_card_id' => '1000001', 'email' => 'taro@example.com']);

    $this->actingAs(User::factory()->staff()->create())
        ->post(route('staff.users.store'), registrationInput($overrides))
        ->assertSessionHasErrors([$field => $message]);

    $this->assertDatabaseCount('users', 2);
})->with([
    'registered card ID' => [['user_card_id' => '1000001'], 'user_card_id', 'この図書館カードの番号は登録済みです'],
    'empty card ID' => [['user_card_id' => ''], 'user_card_id', '図書館カードの番号を入力してください'],
    'card ID with letters' => [['user_card_id' => '10000a2'], 'user_card_id', '図書館カードの番号は数字で入力してください'],
    'card ID with 21 digits' => [['user_card_id' => str_repeat('1', 21)], 'user_card_id', '20文字以内で入力してください'],
    'empty name' => [['name' => ''], 'name', '名前を入力してください'],
    'empty phone' => [['phone' => ''], 'phone', '電話番号を入力してください'],
    'phone with letters' => [['phone' => '090-abcd'], 'phone', '電話番号はハイフンを入れて入力してください（例：090-1234-5678）'],
    'phone without hyphens' => [['phone' => '09012345678'], 'phone', '電話番号はハイフンを入れて入力してください（例：090-1234-5678）'],
    'malformed email' => [['email' => 'hanako'], 'email', 'メールアドレスの形で入力してください'],
    'registered email' => [['email' => 'taro@example.com'], 'email', 'このメールアドレスは登録済みです'],
    'unknown facility' => [['home_facility_id' => 999999], 'home_facility_id', 'よく使う館を選んでください'],
]);
