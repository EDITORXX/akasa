<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\SupportAccessService;
use Symfony\Component\HttpFoundation\Response;

/**
 * Check Support Access Middleware
 * 
 * Validates if support user has access to login and specific modules.
 */
class CheckSupportAccess
{
    protected $supportAccessService;

    public function __construct(SupportAccessService $supportAccessService)
    {
        $this->supportAccessService = $supportAccessService;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ?string $moduleName = null): Response
    {
        $user = auth()->user();

        // Super Admin bypasses all support access checks
        if ($user && $user->isSuperAdmin()) {
            return $next($request);
        }

        // Only apply to support users
        if (!$user || $user->role !== 'support') {
            return $next($request);
        }

        // Check if support can login
        $loginCheck = $this->supportAccessService->canSupportLogin($user);

        if (!$loginCheck['allowed']) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['credentials' => $loginCheck['message']]);
        }

        // If module name is specified, check module access
        if ($moduleName) {
            if (!$this->supportAccessService->canAccessModule($user, $moduleName)) {
                abort(403, 'You do not have access to this module.');
            }
        }

        return $next($request);
    }
}

