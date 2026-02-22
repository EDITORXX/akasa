<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\Response;

/**
 * CheckInstall Middleware
 * 
 * Prevents access to installer if application is already installed.
 * Only allows installer access if storage/installed.lock does NOT exist.
 */
class CheckInstall
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $lockFile = storage_path('installed.lock');
        
        // If installed.lock exists, redirect away from installer
        if (File::exists($lockFile)) {
            // If trying to access installer routes, redirect to login
            if ($request->is('install') || $request->is('install/*')) {
                return redirect()->route('login')
                    ->with('error', 'Application is already installed. Use the admin panel to manage updates.');
            }
        } else {
            // If NOT installed and trying to access protected routes, redirect to installer
            // Allow access to installer routes and public routes
            if (!$request->is('install') && 
                !$request->is('install/*') && 
                !$request->is('install.php') &&
                !$request->is('/') &&
                !$request->is('login') &&
                !$request->is('register/*') &&
                !$request->is('landing')) {
                // Only redirect authenticated routes (that require auth middleware)
                // Public routes are allowed without redirect
            }
        }
        
        return $next($request);
    }
}

