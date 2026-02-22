<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SupportAccessService;
use Illuminate\Http\Request;

/**
 * Support Access Controller
 * 
 * Admin panel for managing technical support access.
 */
class SupportAccessController extends Controller
{
    protected $supportAccessService;

    public function __construct(SupportAccessService $supportAccessService)
    {
        $this->supportAccessService = $supportAccessService;
        // Allow Super Admin and Admin to access
        $this->middleware(function ($request, $next) {
            $user = auth()->user();
            if (!$user->isSuperAdmin() && !$user->isAdmin()) {
                abort(403, 'Access denied.');
            }
            return $next($request);
        });
    }

    /**
     * Display support access configuration page.
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $config = $this->supportAccessService->getConfiguration();
        
        // Get available modules
        $availableModules = $this->getAvailableModules();

        return view('admin.support-access.index', [
            'config' => $config,
            'availableModules' => $availableModules,
        ]);
    }

    /**
     * Enable support access.
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function enable(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'allowed_modules' => 'required|array|min:1',
            'allowed_modules.*' => 'string|in:' . implode(',', array_keys($this->getAvailableModules())),
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $this->supportAccessService->enableAccess([
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'allowed_modules' => $request->allowed_modules,
                'notes' => $request->notes,
            ], auth()->id());

            return back()->with('success', 'Support access enabled successfully from ' . 
                date('F d, Y', strtotime($request->start_date)) . ' to ' . 
                date('F d, Y', strtotime($request->end_date)) . '.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to enable support access: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Disable support access.
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function disable(Request $request)
    {
        $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        try {
            $this->supportAccessService->disableAccess(auth()->id(), $request->reason);

            return back()->with('success', 'Support access disabled successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to disable support access: ' . $e->getMessage()]);
        }
    }

    /**
     * Get support activity logs.
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function activityLogs(Request $request)
    {
        $query = \App\Models\SupportActivityLog::with('supportUser');

        // Filter by support user
        if ($request->filled('support_user_id')) {
            $query->where('support_user_id', $request->support_user_id);
        }

        // Filter by module
        if ($request->filled('module_name')) {
            $query->where('module_name', $request->module_name);
        }

        // Filter by action type
        if ($request->filled('action_type')) {
            $query->where('action_type', $request->action_type);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $perPage = $request->get('per_page', 50);
        $logs = $query->orderBy('created_at', 'desc')->paginate($perPage);

        $supportUsers = \App\Models\User::where('role', 'support')
            ->where('is_active', true)
            ->orderBy('username')
            ->get(['id', 'username', 'name']);

        $modules = $this->getAvailableModules();

        return view('admin.support-access.activity-logs', [
            'logs' => $logs,
            'supportUsers' => $supportUsers,
            'modules' => $modules,
            'filters' => $request->only(['support_user_id', 'module_name', 'action_type', 'date_from', 'date_to', 'per_page']),
        ]);
    }

    /**
     * Get available settings modules.
     * 
     * @return array
     */
    protected function getAvailableModules(): array
    {
        return [
            'system_settings' => 'System Settings (Lock-in, Duplicate Window, Feature Flags)',
            'notification_settings' => 'Notification Settings (Duplicate Recipients, Email Templates)',
            'user_settings' => 'User Settings (User-wise visibility configuration)',
            'lockin_settings' => 'Lock-In Configuration',
            'duplicate_notification_settings' => 'Duplicate Notification Settings',
            'color_settings' => 'Color Settings',
        ];
    }
}

