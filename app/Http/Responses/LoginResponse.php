<?php

namespace App\Http\Responses;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    /**
     * Redirect the user to the home page for their role after login.
     *
     * The page requested before login takes priority, unless it is a staff page
     * that the user is not allowed to open.
     *
     * @param  Request  $request
     */
    public function toResponse($request): RedirectResponse
    {
        $user = $request->user();

        if ($user->cannot('staff') && str_starts_with((string) redirect()->getIntendedUrl(), url('staff').'/')) {
            $request->session()->forget('url.intended');
        }

        return redirect()->intended(route($user->role->homeRouteName()));
    }
}
