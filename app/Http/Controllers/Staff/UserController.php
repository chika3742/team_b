<?php

namespace App\Http\Controllers\Staff;

use App\Actions\GenerateTemporaryPassword;
use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\StoreUserRequest;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    /**
     * Show the page for registering a library user.
     */
    public function create(): Response
    {
        return Inertia::render('staff/users/create', [
            'facilities' => $this->facilityOptions(),
        ]);
    }

    /**
     * Register a library user with a temporary password.
     *
     * The page is returned directly instead of redirecting: flashing the temporary
     * password would write it in plain text to the sessions table.
     */
    public function store(StoreUserRequest $request, GenerateTemporaryPassword $generateTemporaryPassword): Response
    {
        $temporaryPassword = $generateTemporaryPassword();

        $user = new User($request->validated());
        $user->forceFill([
            'password' => $temporaryPassword,
            'must_change_password' => true,
        ])->save();

        return Inertia::render('staff/users/create', [
            'facilities' => $this->facilityOptions(),
            'registered' => [
                ...$user->only(['user_card_id', 'name', 'phone', 'email']),
                'home_facility_name' => $user->homeFacility?->name,
                'temporary_password' => $temporaryPassword,
            ],
        ]);
    }

    /**
     * @return Collection<int, Facility>
     */
    private function facilityOptions(): Collection
    {
        return Facility::query()->orderBy('id')->get(['id', 'name']);
    }
}
