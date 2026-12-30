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
     * The page requested before login takes priority, unless it is the top page
     * or a staff page that the user is not allowed to open.
     *
     * @param  Request  $request
     */
    public function toResponse($request): RedirectResponse
    {
        $user = $request->user();

        $intendedUrl = (string) redirect()->getIntendedUrl();

        $isTopPage = trim((string) parse_url($intendedUrl, PHP_URL_PATH), '/') === '';
        $isForbiddenStaffPage = $user->cannot('staff') && str_starts_with($intendedUrl, url('staff').'/');

        if ($isTopPage || $isForbiddenStaffPage) {
            $request->session()->forget('url.intended');
        }

        return redirect()->intended(route($user->role->homeRouteName()));
    }
}
