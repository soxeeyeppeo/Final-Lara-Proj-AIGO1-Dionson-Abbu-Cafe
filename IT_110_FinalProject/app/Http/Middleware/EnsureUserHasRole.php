<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Allow the request only if the logged-in user has one of the given roles.
 *
 * Usage in routes: ->middleware('role:admin')  or  ->middleware('role:admin,staff')
 */
class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! $user->hasRole(...$roles)) {
            abort(403, 'Only an administrator can perform this action.');
        }

        return $next($request);
    }
}
