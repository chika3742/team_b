<?php

use App\Models\Facility;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('the signed-in user is shared with the name of their home facility', function () {
    $facility = Facility::factory()->create(['name' => '中央館']);

    $this->actingAs(User::factory()->staff()->create(['home_facility_id' => $facility->id]))
        ->get(route('staff.dashboard'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('auth.user.home_facility_name', '中央館')
            ->missing('auth.user.password'));
});

test('users without a home facility are shared with a null facility name', function () {
    $this->actingAs(User::factory()->staff()->create(['home_facility_id' => null]))
        ->get(route('staff.dashboard'))
        ->assertInertia(fn (Assert $page) => $page->where('auth.user.home_facility_name', null));
});
