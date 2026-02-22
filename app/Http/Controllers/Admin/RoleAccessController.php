<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\RoleAccessService;
use Illuminate\Http\Request;

/**
 * Role Access Controller
 * 
 * Manage role-based access control (for Support users).
 */
class RoleAccessController extends Controller
{
    protected $roleAccessService;

    public function __construct(RoleAccessService $roleAccessService)
    {
        $this->roleAccessService = $roleAccessService;
        // Super Admin, Admin, and Support users can access this
        $this->middleware(function ($request, $next) {
            $user = auth()->user();
            if (!$user->isSuperAdmin() && !$user->isAdmin() && $user->role !== 'support') {
                abort(403, 'Access denied.');
            }
            return $next($request);
        });
    }

    /**
     * Display role access configuration page.
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $roles = $this->roleAccessService->getAvailableRoles();
        $modules = $this->roleAccessService->getAvailableModules();
        
        $configurations = [];
        foreach ($roles as $roleKey => $roleName) {
            $configurations[$roleKey] = $this->roleAccessService->getConfiguration($roleKey);
        }

        return view('admin.role-access.index', [
            'roles' => $roles,
            'modules' => $modules,
            'configurations' => $configurations,
        ]);
    }

    /**
     * Update role access configuration.
     * 
     * @param Request $request
     * @param string $role
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, string $role)
    {
        // Prevent modifying Super Admin role
        if ($role === 'super_admin') {
            abort(403, 'Super Admin role cannot be modified. It always has full access.');
        }

        $request->validate([
            'login_enabled' => 'nullable|boolean',
            'allowed_modules' => 'nullable|array',
            'allowed_modules.*' => 'string|in:' . implode(',', array_keys($this->roleAccessService->getAvailableModules())),
            'restricted_modules' => 'nullable|array',
            'restricted_modules.*' => 'string|in:' . implode(',', array_keys($this->roleAccessService->getAvailableModules())),
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            // Ensure dashboard is always included in allowed modules
            $allowedModules = $request->input('allowed_modules', []);
            if (!in_array('dashboard', $allowedModules)) {
                $allowedModules[] = 'dashboard';
            }

            $this->roleAccessService->updateConfiguration(
                $role,
                [
                    'login_enabled' => $request->has('login_enabled'),
                    'allowed_modules' => $allowedModules,
                    'restricted_modules' => $request->input('restricted_modules', []),
                    'notes' => $request->input('notes'),
                ],
                auth()->id()
            );

            return back()->with('success', ucfirst($role) . ' role access configuration updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update configuration: ' . $e->getMessage()])
                ->withInput();
        }
    }
}

