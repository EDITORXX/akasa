<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Role Middleware
 * 
 * Checks if the authenticated user has the required role(s).
 * 
 * Usage in routes:
 * Route::middleware(['auth', 'role:admin'])->group(function () { ... });
 * Route::middleware(['auth', 'role:admin,manager'])->group(function () { ... });
 */
class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * 
     * @param Request $request
     * @param Closure $next
     * @param string ...$roles Allowed roles (comma-separated)
     * @return Response
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Super Admin bypasses all role checks
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        // Check if user has one of the required roles
        if (!in_array($user->role, $roles)) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}

