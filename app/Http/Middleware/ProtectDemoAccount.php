<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class ProtectDemoAccount
{
    private const ALLOWED_ROUTES = ['student.terms.store', 'logout', 'demo.enter'];

    /**
     * Keep the shared demo account read-only: anyone can sign in to it.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->is_demo || $request->isMethodSafe() || $request->routeIs(...self::ALLOWED_ROUTES)) {
            return $next($request);
        }

        abort_if($request->expectsJson(), Response::HTTP_FORBIDDEN);

        Inertia::flash('toast', ['type' => 'info', 'message' => 'En la demostración no se guardan cambios.']);

        return back();
    }
}
