<?php

namespace App\Http\Middleware;

use App\Enums\DemoExperience;
use App\Support\LoginAppearance;
use App\Support\Terms;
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
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'auth' => [
                'user' => $request->user(),
                'roleLabel' => $request->user()?->role->label(),
            ],
            'demoQuickAccess' => DemoExperience::Student->isPublic(),
            'loginCover' => fn (): ?array => $request->routeIs('login', 'password.*', 'two-factor.login', 'verification.notice')
                ? app(LoginAppearance::class)->current()
                : null,
            'helpWhatsapp' => fn (): ?string => $request->routeIs('student.*')
                ? app(LoginAppearance::class)->current()['helpWhatsapp']
                : null,
            'pendingTerms' => fn (): ?array => $request->routeIs('student.*') && Terms::arePendingFor($request->user())
                ? ['version' => Terms::VERSION, 'html' => Terms::html()]
                : null,
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
        ];
    }
}
