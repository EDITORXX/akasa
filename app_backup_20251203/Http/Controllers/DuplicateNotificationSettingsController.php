<?php

namespace App\Http\Controllers;

use App\Services\DuplicateNotificationConfigurationService;
use App\Services\ActivityLogService;
use App\Services\AdminPermissionService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Duplicate Notification Settings Controller
 * 
 * Handles admin settings for duplicate notification configuration.
 */
class DuplicateNotificationSettingsController extends Controller
{
    protected $configService;
    protected $activityLog;
    protected $adminPermissionService;

    public function __construct(
        DuplicateNotificationConfigurationService $configService,
        ActivityLogService $activityLog,
        AdminPermissionService $adminPermissionService
    ) {
        $this->configService = $configService;
        $this->activityLog = $activityLog;
        $this->adminPermissionService = $adminPermissionService;
    }

    /**
     * Show duplicate notification settings page.
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = Auth::user();
        
        if (!$user) {
            abort(401, 'Unauthorized');
        }
        
        // Check if Admin user has permission to access this section
        if (!$this->adminPermissionService->canAccessSection($user, 'duplicate_notification_settings')) {
            abort(403, 'You do not have permission to access Duplicate Notification Settings.');
        }
        
        $config = $this->configService->getConfiguration();
        $users = User::where('is_active', true)
            ->orderBy('name')
            ->orderBy('username')
            ->get(['id', 'name', 'username', 'role', 'email']);
        
        return view('admin.duplicate-notification-settings', [
            'config' => $config,
            'users' => $users,
            'availableRoles' => ['admin', 'manager', 'crm', 'broker'],
            'canUpdate' => $this->adminPermissionService->canPerformAction($user, 'duplicate_notification_settings', 'update'),
            'canConfigureRecipients' => $this->adminPermissionService->canPerformAction($user, 'duplicate_notification_settings', 'configure_recipients'),
        ]);
    }

    /**
     * Update duplicate notification settings.
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        
        if (!$user) {
            abort(401, 'Unauthorized');
        }
        
        // Check if Admin user can update settings
        if (!$this->adminPermissionService->canPerformAction($user, 'duplicate_notification_settings', 'update')) {
            abort(403, 'You do not have permission to update duplicate notification settings.');
        }
        
        $request->validate([
            'notifications_enabled' => 'nullable|boolean',
            'recipient_roles' => 'nullable|array',
            'recipient_roles.*' => 'string|in:admin,manager,crm,broker',
            'recipient_user_ids' => 'nullable|array',
            'recipient_user_ids.*' => 'integer|exists:users,id',
            'in_app_enabled' => 'nullable|boolean',
            'email_enabled' => 'nullable|boolean',
        ]);

        try {
            $oldConfig = $this->configService->getConfiguration();
            
            $data = [
                'notifications_enabled' => $request->has('notifications_enabled'),
                'recipient_roles' => $request->input('recipient_roles', []),
                'recipient_user_ids' => $request->input('recipient_user_ids', []),
                'in_app_enabled' => $request->has('in_app_enabled'),
                'email_enabled' => $request->has('email_enabled'),
            ];

            $this->configService->updateConfiguration($data);
            
            // Log configuration change
            $this->activityLog->logSystemConfig(
                'duplicate_notification',
                'Duplicate notification settings updated',
                $oldConfig->toArray(),
                $data
            );

            return back()->with('success', 'Duplicate notification settings updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update settings: ' . $e->getMessage()])
                ->withInput();
        }
    }
}

