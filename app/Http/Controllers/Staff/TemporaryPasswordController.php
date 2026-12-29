<?php

namespace App\Http\Controllers\Staff;

use App\Actions\GenerateTemporaryPassword;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Resources\Staff\UserDetailResource;
use App\Http\Resources\Staff\UserReservationResource;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TemporaryPasswordController extends Controller
{
    /**
     * Issue a new temporary password for a library user.
     */
    public function store(Request $request, User $user, GenerateTemporaryPassword $generateTemporaryPassword): Response
    {
        abort_if($user->role === UserRole::Staff, 404);

        $request->validate([
            'password' => ['required', 'string', 'current_password'],
        ], [
            'password.required' => 'パスワードを入力してください',
            'password.current_password' => 'パスワードが違います',
        ]);

        $temporaryPassword = $generateTemporaryPassword();

        $user->forceFill([
            'password' => $temporaryPassword,
            'must_change_password' => true,
        ])->save();

        $reservations = $user->activeReservations()
            ->with(['book', 'receiveFacility'])
            ->orderBy('reserved_at')
            ->get();

        return Inertia::render('staff/users/show', [
            'user' => (new UserDetailResource($user))->resolve($request),
            'reservations' => UserReservationResource::collection($reservations)->resolve($request),
            'temporary_password' => $temporaryPassword,
        ]);
    }
}
