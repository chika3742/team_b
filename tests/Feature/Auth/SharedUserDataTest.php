<?php

use App\Models\Facility;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Testing\AssertableInertia as Assert;

test('only the needed user fields are shared with every page', function () {
    Route::middleware('web')->get('/shared-data-test', fn () => Inertia::render('shared-data-test'));
    $user = User::factory()->create();

    $this->withoutVite()
        ->actingAs($user)
        ->get('/shared-data-test')
        ->assertInertia(fn (Assert $page) => $page
            ->where('auth.user.user_card_id', $user->user_card_id)
            ->where('auth.user.role', 'user')
            ->where('auth.user.must_change_password', false)
            ->missing('auth.user.phone')
            ->missing('auth.user.home_facility_id')
        );
});

test('the name of the home facility is shared with every page', function () {
    Route::middleware('web')->get('/shared-data-test', fn () => Inertia::render('shared-data-test'));
    $facility = Facility::factory()->create(['name' => '中央館']);

    $this->withoutVite()
        ->actingAs(User::factory()->staff()->create(['home_facility_id' => $facility->id]))
        ->get('/shared-data-test')
        ->assertInertia(fn (Assert $page) => $page->where('auth.user.home_facility_name', '中央館'));
});

test('users without a home facility are shared with a null facility name', function () {
    Route::middleware('web')->get('/shared-data-test', fn () => Inertia::render('shared-data-test'));

    $this->withoutVite()
        ->actingAs(User::factory()->create(['home_facility_id' => null]))
        ->get('/shared-data-test')
        ->assertInertia(fn (Assert $page) => $page->where('auth.user.home_facility_name', null));
});
