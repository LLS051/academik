<?php

namespace App\Http\Middleware;

use App\Support\Terms;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTermsAreAccepted
{
    /**
     * Routes available before accepting the terms. The student's home page
     * shows them in a dialog that cannot be dismissed.
     */
    private const ALLOWED_ROUTES = ['student.dashboard', 'student.terms.store', 'logout', 'verification.*', 'demo.enter'];

    /**
     * Keep students out of every other route until they accept the terms.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->routeIs(...self::ALLOWED_ROUTES) || ! Terms::arePendingFor($request->user())) {
            return $next($request);
        }

        abort_if($request->expectsJson(), Response::HTTP_FORBIDDEN);

        return to_route('student.dashboard');
    }
}
