<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Send users without any of the given roles back to their own area.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $userRole = $request->user()->role;

        if (in_array($userRole->value, $roles, true)) {
            return $next($request);
        }

        abort_if($request->expectsJson(), Response::HTTP_FORBIDDEN);

        Inertia::flash('toast', ['type' => 'error', 'message' => 'No tienes acceso a esa sección.']);

        return to_route($userRole->homeRouteName());
    }

    /**
     * Build the middleware definition for the given roles.
     */
    public static function using(UserRole ...$roles): string
    {
        return self::class.':'.implode(',', array_column($roles, 'value'));
    }
}
