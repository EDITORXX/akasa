<?php

namespace App\Http\Controllers;

use App\Services\LockInConfigurationService;
use App\Services\ActivityLogService;
use App\Services\AdminPermissionService;
use Illuminate\Http\Request;

/**
 * Lock-In Configuration Controller
 * 
 * Handles admin settings for lock-in system.
 */
class LockInConfigurationController extends Controller
{
    protected $configService;
    protected $activityLog;
    protected $adminPermissionService;

    public function __construct(
        LockInConfigurationService $configService,
        ActivityLogService $activityLog,
        AdminPermissionService $adminPermissionService
    ) {
        $this->configService = $configService;
        $this->activityLog = $activityLog;
        $this->adminPermissionService = $adminPermissionService;
    }

    /**
     * Show global lock-in settings.
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = auth()->user();
        
        // Check if Admin user has permission to access this section
        if (!$this->adminPermissionService->canAccessSection($user, 'lockin_settings')) {
            abort(403, 'You do not have permission to access Lock-In Configuration settings.');
        }
        
        // Check if Admin user can view this feature
        if (!$this->adminPermissionService->canAccessFeature($user, 'lockin_settings', 'global_settings')) {
            abort(403, 'You do not have permission to view global lock-in settings.');
        }
        
        $globalConfig = $this->configService->getGlobalConfiguration();
        
        return view('lockin.settings', [
            'config' => $globalConfig,
            'canUpdateGlobal' => $this->adminPermissionService->canPerformAction($user, 'lockin_settings', 'update_global'),
            'canUpdateBroker' => $this->adminPermissionService->canPerformAction($user, 'lockin_settings', 'update_broker'),
            'canViewBrokerSettings' => $this->adminPermissionService->canPerformAction($user, 'lockin_settings', 'view_broker_settings'),
        ]);
    }

    /**
     * Update global lock-in settings.
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $user = auth()->user();
        
        // Check if Admin user can update global settings
        if (!$this->adminPermissionService->canPerformAction($user, 'lockin_settings', 'update_global')) {
            abort(403, 'You do not have permission to update global lock-in settings.');
        }
        
        $request->validate([
            'lock_duration_days' => 'required|integer|min:0|max:365',
            'start_trigger' => 'required|in:creation,first_contact,booking',
            'notification_lead_times' => 'nullable|array',
            'notification_lead_times.*' => 'integer|min:0|max:30',
            'allowed_override_roles' => 'nullable|array',
            'allowed_override_roles.*' => 'string|in:admin,manager,crm',
            'merge_behavior' => 'required|in:prefer_longer,prefer_target,manual',
            'timezone' => 'required|string|max:50',
        ]);

        try {
            $oldConfig = $this->configService->getGlobalConfiguration();
            
            // Force broker and associate override to false - only admin can set lock-in
            $data = $request->all();
            $data['allow_broker_override'] = false;
            $data['allow_associate_override'] = false;
            
            $this->configService->updateGlobalConfiguration($data);
            
            // Log configuration change
            $this->activityLog->logSystemConfig(
                'lock_in',
                'Global lock-in settings updated',
                $oldConfig->toArray(),
                $data
            );

            return back()->with('success', 'Global lock-in settings updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Show broker-specific lock-in settings.
     * 
     * @param int $brokerId
     * @return \Illuminate\View\View
     */
    public function showBroker($brokerId)
    {
        $user = auth()->user();
        
        // Check if Admin user can view broker settings
        if (!$this->adminPermissionService->canPerformAction($user, 'lockin_settings', 'view_broker_settings')) {
            abort(403, 'You do not have permission to view broker-specific lock-in settings.');
        }
        
        $broker = \App\Models\Broker::findOrFail($brokerId);
        $brokerConfig = $this->configService->getBrokerConfiguration($brokerId);
        $globalConfig = $this->configService->getGlobalConfiguration();
        
        return view('lockin.broker-settings', [
            'broker' => $broker,
            'brokerConfig' => $brokerConfig,
            'globalConfig' => $globalConfig,
            'canUpdate' => $this->adminPermissionService->canPerformAction($user, 'lockin_settings', 'update_broker'),
        ]);
    }

    /**
     * Update broker-specific lock-in settings.
     * 
     * @param Request $request
     * @param int $brokerId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateBroker(Request $request, $brokerId)
    {
        $user = auth()->user();
        
        // Check if Admin user can update broker settings
        if (!$this->adminPermissionService->canPerformAction($user, 'lockin_settings', 'update_broker')) {
            abort(403, 'You do not have permission to update channel partner-specific lock-in settings.');
        }
        
        $request->validate([
            'lock_duration_days' => 'required|integer|min:0|max:365',
            'start_trigger' => 'required|in:creation,first_contact,booking',
            'is_active' => 'nullable|boolean',
        ]);

        try {
            $oldConfig = $this->configService->getBrokerConfiguration($brokerId);
            $broker = \App\Models\Broker::findOrFail($brokerId);
            
            $this->configService->updateBrokerConfiguration($brokerId, $request->all());
            
            // Log configuration change
            $this->activityLog->logSystemConfig(
                'lock_in_broker',
                "Channel partner lock-in settings updated for {$broker->company_name} (Channel Partner #{$brokerId})",
                $oldConfig ? $oldConfig->toArray() : null,
                $request->all()
            );

            return back()->with('success', 'Channel partner lock-in settings updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }
}

