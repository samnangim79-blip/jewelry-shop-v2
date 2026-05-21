<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Usage: `role:admin,manager` (any-of).
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        abort_unless($user, 403);

        if ($user->isSuperAdmin() || $user->hasRole($roles)) {
            return $next($request);
        }

        abort(403, 'You do not have the required role.');
    }
}
