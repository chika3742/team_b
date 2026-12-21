<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * ログイン中のユーザーは、画面で使う項目と所属の館の名前だけを渡す。
     * 名前やメールアドレスを変えたときにすぐ反映されるよう、毎回作り直す(once props にしない)
     *
     * auth.user の形: id、user_card_id、name、email(null 可)、role、must_change_password、
     * home_facility_name(所属の館の名前。null 可)。ログアウト中は null
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();

        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'auth' => [
                'user' => $user === null ? null : [
                    ...$user->only([
                        'id',
                        'user_card_id',
                        'name',
                        'email',
                        'role',
                        'must_change_password',
                    ]),
                    'home_facility_name' => $user->homeFacility?->name,
                ],
            ],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
        ];
    }
}
