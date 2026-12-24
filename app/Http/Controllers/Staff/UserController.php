<?php

namespace App\Http\Controllers\Staff;

use App\Actions\GenerateTemporaryPassword;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\StoreUserRequest;
use App\Http\Resources\Staff\UserListResource;
use App\Models\Facility;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    /**
     * Show the library users, optionally narrowed down by card ID or name.
     */
    public function index(Request $request): Response
    {
        $validated = $request->validate([
            'keyword' => ['nullable', 'string', 'max:100'],
        ]);

        $users = User::query()
            ->where('role', UserRole::User)
            ->when($validated['keyword'] ?? null, fn (Builder $query, string $keyword) => $query->where(fn (Builder $query) => $query
                ->whereLike('user_card_id', "{$keyword}%")
                ->orWhereLike('name', "%{$keyword}%")))
            ->withCount('activeReservations')
            ->orderBy('user_card_id')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('staff/users/index', [
            'users' => UserListResource::collection($users),
            'keyword' => $validated['keyword'] ?? '',
        ]);
    }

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
