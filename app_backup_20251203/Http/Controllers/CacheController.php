<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

/**
 * Cache Controller
 * 
 * Handles cache clearing operations for all user roles.
 */
class CacheController extends Controller
{
    /**
     * Clear all application cache.
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function clear(Request $request)
    {
        try {
            // Clear application cache
            Artisan::call('cache:clear');
            
            // Clear config cache
            Artisan::call('config:clear');
            
            // Clear view cache
            Artisan::call('view:clear');
            
            // Clear route cache (if exists)
            try {
                Artisan::call('route:clear');
            } catch (\Exception $e) {
                // Route cache might not exist, ignore
            }
            
            // Clear compiled files (if exists)
            try {
                Artisan::call('clear-compiled');
            } catch (\Exception $e) {
                // Compiled files might not exist, ignore
            }
            
            // Clear application cache using facade as well
            Cache::flush();
            
            $message = 'Cache cleared successfully!';
            
            // Return JSON for AJAX requests
            if ($request->wantsJson() || $request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                ]);
            }
            
            return back()->with('success', $message);
            
        } catch (\Exception $e) {
            $errorMessage = 'Failed to clear cache: ' . $e->getMessage();
            
            // Return JSON for AJAX requests
            if ($request->wantsJson() || $request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage,
                ], 500);
            }
            
            return back()->withErrors(['error' => $errorMessage]);
        }
    }
}

