<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\RoleAccessService;
use Symfony\Component\HttpFoundation\Response;

/**
 * Check Module Access Middleware
 * 
 * Validates if user has access to a specific module/tab.
 */
class CheckModuleAccess
{
    protected $roleAccessService;

    public function __construct(RoleAccessService $roleAccessService)
    {
        $this->roleAccessService = $roleAccessService;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $moduleName): Response
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Check if user's role can access this module
        if (!$this->roleAccessService->canAccessModule($user, $moduleName)) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'error' => 'Module Locked',
                    'message' => 'You do not have access to ' . ucfirst($moduleName) . '. Please contact administrator.',
                ], 403);
            }
            
            // Show custom error page
            return response()->view('errors.module-locked', [
                'module' => $moduleName,
            ], 403);
        }

        return $next($request);
    }
}

