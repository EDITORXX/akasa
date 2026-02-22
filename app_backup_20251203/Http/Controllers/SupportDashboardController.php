<?php

namespace App\Http\Controllers;

use App\Services\SupportAccessService;
use Illuminate\Http\Request;

/**
 * Support Dashboard Controller
 * 
 * Restricted dashboard for technical support users.
 */
class SupportDashboardController extends Controller
{
    protected $supportAccessService;

    public function __construct(SupportAccessService $supportAccessService)
    {
        $this->supportAccessService = $supportAccessService;
        $this->middleware(['auth', 'support.access']);
    }

    /**
     * Display support dashboard.
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = auth()->user();
        
        // Super Admin bypasses support access checks - allow full access
        if ($user->isSuperAdmin()) {
            $config = $this->supportAccessService->getConfiguration();
            $allowedModules = ['all']; // Super Admin has access to all modules
            $canManageRoleAccess = true; // Super Admin can manage everything
        } else {
            $config = $this->supportAccessService->getConfiguration();
            $allowedModules = $this->supportAccessService->getAllowedModules($user);
            
            // Get role access service to check if Support can manage role access
            $roleAccessService = app(\App\Services\RoleAccessService::class);
            $canManageRoleAccess = $roleAccessService->canAccessModule($user, 'role_access_management') || $user->isAdmin();
        }

        return view('support.dashboard', [
            'config' => $config,
            'allowedModules' => $allowedModules,
            'canManageRoleAccess' => $canManageRoleAccess,
        ]);
    }
}

