<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminPermissionService;
use App\Models\AdminPermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Admin Permission Controller
 * 
 * Allows Super Admin to configure which sections and features Admin users can access.
 */
class AdminPermissionController extends Controller
{
    protected $permissionService;

    public function __construct(AdminPermissionService $permissionService)
    {
        $this->middleware(function ($request, $next) {
            $user = auth()->user();
            if (!$user || !$user->isSuperAdmin()) {
                abort(403, 'Access denied. Super Admin access required.');
            }
            return $next($request);
        });

        $this->permissionService = $permissionService;
    }

    /**
     * Display the admin permissions configuration page.
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $availableSections = AdminPermission::getAvailableSections();
        $permissions = $this->permissionService->getAllPermissions()->keyBy('section');

        return view('admin.admin-permissions.index', [
            'availableSections' => $availableSections,
            'permissions' => $permissions,
        ]);
    }

    /**
     * Update permissions for a section.
     * 
     * @param Request $request
     * @param string $section
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, string $section)
    {
        $availableSections = AdminPermission::getAvailableSections();

        if (!isset($availableSections[$section])) {
            return back()->withErrors(['error' => 'Invalid section']);
        }

        $request->validate([
            'is_enabled' => 'nullable|boolean',
            'allowed_actions' => 'nullable|array',
            'allowed_actions.*' => 'string',
            'allowed_features' => 'nullable|array',
            'allowed_features.*' => 'string',
        ]);

        try {
            $data = [
                'section_label' => $availableSections[$section]['label'],
                'allowed_actions' => $request->input('allowed_actions', []),
                'allowed_features' => $request->input('allowed_features', []),
                'is_enabled' => $request->has('is_enabled') ? (bool)$request->input('is_enabled') : true,
                'description' => $availableSections[$section]['description'],
            ];

            $this->permissionService->updatePermission($section, $data, auth()->id());

            return back()->with('success', "Permissions updated for {$availableSections[$section]['label']}");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update permissions: ' . $e->getMessage()]);
        }
    }

    /**
     * Initialize default permissions for all sections.
     * 
     * @return \Illuminate\Http\RedirectResponse
     */
    public function initialize()
    {
        try {
            $this->permissionService->initializeDefaultPermissions(auth()->id());

            return back()->with('success', 'Default permissions initialized for all sections');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to initialize permissions: ' . $e->getMessage()]);
        }
    }
}