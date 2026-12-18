<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Inertia;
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
     * ログイン中のユーザーは once props で渡す。ブラウザが値を覚え、
     * 次のページ移動からはサーバーが作り直さない(館の名前の問い合わせも省ける)。
     * 再読み込みやログインし直しで作り直される。ログアウト中は null を返し、
     * 覚えた前の人の値を上書きする。
     *
     * @see https://inertiajs.com/docs/v3/data-props/once-props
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
                'user' => $user === null ? null : Inertia::once(fn (): array => [
                    ...$user->only([
                        'id',
                        'user_card_id',
                        'name',
                        'email',
                        'role',
                        'must_change_password',
                    ]),
                    'home_facility_name' => $user->homeFacility?->name,
                ]),
            ],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
        ];
    }
}
