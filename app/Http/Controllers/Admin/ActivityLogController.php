<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Activity Log Controller
 * 
 * Admin panel for viewing and managing activity logs.
 */
class ActivityLogController extends Controller
{
    /**
     * Display activity logs with filters.
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $query = ActivityLog::with('user');

        // Restrict admins from seeing super admin logs
        $currentUser = auth()->user();
        if ($currentUser && $currentUser->role === 'admin') {
            $query->whereHas('user', function ($q) {
                $q->where('role', '!=', 'super_admin');
            });
        }

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by action type
        if ($request->filled('action_type')) {
            $query->where('action_type', $request->action_type);
        }

        // Filter by entity type
        if ($request->filled('entity_type')) {
            $query->where('entity_type', $request->entity_type);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Search in description
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('action_type', 'like', "%{$search}%")
                  ->orWhere('entity_type', 'like', "%{$search}%");
            });
        }

        // Get unique action types for filter
        $actionTypes = ActivityLog::distinct()->pluck('action_type')->sort()->values();
        
        // Get unique entity types for filter
        $entityTypes = ActivityLog::distinct()->pluck('entity_type')->filter()->sort()->values();

        // Get all users for filter
        $usersQuery = User::where('is_active', true);
        if ($currentUser && $currentUser->role === 'admin') {
            $usersQuery->where('role', '!=', 'super_admin');
        }
        $users = $usersQuery
            ->orderBy('name')
            ->orderBy('username')
            ->get(['id', 'name', 'username', 'role']);

        // Paginate results
        $perPage = $request->get('per_page', 50);
        $logs = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return view('admin.activity-logs.index', [
            'logs' => $logs,
            'users' => $users,
            'actionTypes' => $actionTypes,
            'entityTypes' => $entityTypes,
            'filters' => $request->only(['user_id', 'action_type', 'entity_type', 'status', 'date_from', 'date_to', 'search', 'per_page']),
        ]);
    }

    /**
     * Show details of a specific log entry.
     * 
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $log = ActivityLog::with('user')->findOrFail($id);

        // Restrict admins from viewing super admin logs
        $currentUser = auth()->user();
        if (
            $currentUser &&
            $currentUser->role === 'admin' &&
            $log->user &&
            $log->user->role === 'super_admin'
        ) {
            abort(403, 'You are not authorized to view this log.');
        }

        return view('admin.activity-logs.show', [
            'log' => $log,
        ]);
    }

    /**
     * Export logs (future feature).
     * 
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function export(Request $request)
    {
        // TODO: Implement CSV/Excel export
        return response()->json(['message' => 'Export feature coming soon']);
    }

    /**
     * Get statistics for dashboard.
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function statistics()
    {
        try {
            $stats = [
                'total_logs' => ActivityLog::count(),
                'today_logs' => ActivityLog::whereDate('created_at', today())->count(),
                'login_count' => ActivityLog::where('action_type', 'login')->whereDate('created_at', today())->count(),
                'failed_logins' => ActivityLog::where('action_type', 'login_attempt_failed')->whereDate('created_at', today())->count(),
                'top_users' => ActivityLog::select('user_id')
                    ->selectRaw('COUNT(*) as count')
                    ->whereDate('created_at', today())
                    ->whereNotNull('user_id')
                    ->groupBy('user_id')
                    ->orderBy('count', 'desc')
                    ->limit(5)
                    ->with('user')
                    ->get()
                    ->map(function($log) {
                        return [
                            'user' => $log->user ? [
                                'id' => $log->user->id,
                                'name' => $log->user->name ?? $log->user->username,
                                'username' => $log->user->username,
                                'role' => $log->user->role,
                            ] : null,
                            'count' => $log->count,
                        ];
                    }),
                'top_actions' => ActivityLog::select('action_type')
                    ->selectRaw('COUNT(*) as count')
                    ->whereDate('created_at', today())
                    ->groupBy('action_type')
                    ->orderBy('count', 'desc')
                    ->limit(10)
                    ->get(),
            ];

            return response()->json($stats);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to fetch statistics',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}

