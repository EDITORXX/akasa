<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Broker;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Dashboard Controller
 * 
 * Handles dashboard display for all roles.
 * Shows different data based on user role:
 * - Admin: All leads, all brokers, all users
 * - Manager: Assigned leads, assigned brokers
 * - Broker: Own leads, own employees
 * - CRM: All leads for data entry
 */
class DashboardController extends Controller
{
    /**
     * Show dashboard.
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $role = $user->role;

        // Get date filter from request
        $dateFilter = $this->getDateFilter($request);

        // Get dashboard data based on role with date filter
        $data = $this->getDashboardData($user, $dateFilter);

        // Get customizable widgets for this role (grouped by row)
        $widgetsGrouped = \App\Models\DashboardWidget::getVisibleWidgets($role);
        
        // Flatten for data fetching
        $allWidgets = $widgetsGrouped->flatten();
        
        // Get data for each widget
        $widgetService = app(\App\Services\DashboardWidgetService::class);
        $widgetData = [];
        
        foreach ($allWidgets as $widget) {
            $filters = $widget->filters ?? [];
            
            // Add filter from request if it's the top_brokers_visits widget
            if ($widget->widget_key === 'top_brokers_visits' && $request->has('filter')) {
                $filters['type'] = $request->get('filter', 'visits');
            }
            
            // Pass user context and date filter for role-based filtering
            $filters['user'] = $user;
            $filters['role'] = $role;
            $filters['date_filter'] = $dateFilter;
            
            // For comparison widgets, pass comparison_metrics from chart_config
            if ($widget->widget_type === 'comparison' && $widget->data_source === 'comparison_custom') {
                $filters['comparison_metrics'] = $widget->chart_config['comparison_metrics'] ?? [];
            }
            
            $widgetData[$widget->widget_key] = $widgetService->getWidgetData(
                $widget->data_source,
                $filters
            );
        }

        return view('dashboard.index', [
            'user' => $user,
            'role' => $role,
            'data' => $data,
            'widgetsGrouped' => $widgetsGrouped,
            'widgetData' => $widgetData,
            'widgetService' => $widgetService,
            'dateFilter' => $dateFilter,
        ]);
    }

    /**
     * Get date filter parameters from request.
     * 
     * @param Request $request
     * @return array ['start_date', 'end_date']
     */
    protected function getDateFilter(Request $request)
    {
        $filter = $request->get('filter', 'all'); // Default to 'all' (Till Now)
        
        $now = now();
        
        switch ($filter) {
            case 'week':
                return [
                    'start_date' => $now->copy()->startOfWeek()->format('Y-m-d'),
                    'end_date' => $now->copy()->endOfWeek()->format('Y-m-d'),
                ];
            
            case 'month':
                return [
                    'start_date' => $now->copy()->startOfMonth()->format('Y-m-d'),
                    'end_date' => $now->copy()->endOfMonth()->format('Y-m-d'),
                ];
            
            case 'year':
                return [
                    'start_date' => $now->copy()->startOfYear()->format('Y-m-d'),
                    'end_date' => $now->copy()->endOfYear()->format('Y-m-d'),
                ];
            
            case 'all':
                return [
                    'start_date' => null,
                    'end_date' => null,
                ];
            
            case 'custom':
                // Validate date format before using in queries
                $startDate = $request->get('start_date');
                $endDate = $request->get('end_date');
                
                // Validate date format (Y-m-d) using Carbon/DateTime
                $validStartDate = null;
                $validEndDate = null;
                
                if ($startDate) {
                    try {
                        $date = \Carbon\Carbon::createFromFormat('Y-m-d', $startDate);
                        $validStartDate = $date->format('Y-m-d');
                    } catch (\Exception $e) {
                        // Invalid date format, ignore and use null
                        $validStartDate = null;
                    }
                }
                
                if ($endDate) {
                    try {
                        $date = \Carbon\Carbon::createFromFormat('Y-m-d', $endDate);
                        $validEndDate = $date->format('Y-m-d');
                    } catch (\Exception $e) {
                        // Invalid date format, ignore and use null
                        $validEndDate = null;
                    }
                }
                
                return [
                    'start_date' => $validStartDate,
                    'end_date' => $validEndDate,
                ];
            
            default:
                return [
                    'start_date' => null,
                    'end_date' => null,
                ];
        }
    }

    /**
     * Get dashboard data based on user role.
     * 
     * @param User $user
     * @param array $dateFilter
     * @return array
     */
    protected function getDashboardData(User $user, array $dateFilter = [])
    {
        $data = [];

        switch ($user->role) {
            case 'admin':
                $data = $this->getAdminData($dateFilter);
                break;
            case 'manager':
                $data = $this->getManagerData($user, $dateFilter);
                break;
            case 'broker':
                $data = $this->getBrokerData($user, $dateFilter);
                break;
            case 'crm':
                $data = $this->getCrmData($dateFilter);
                break;
        }

        return $data;
    }

    /**
     * Get admin dashboard data.
     * 
     * @param array $dateFilter
     * @return array
     */
    protected function getAdminData(array $dateFilter = [])
    {
        $baseQuery = Customer::query();
        
        // Apply date filter to base query
        if (!empty($dateFilter['start_date'])) {
            $baseQuery->whereDate('customers.created_at', '>=', $dateFilter['start_date']);
        }
        if (!empty($dateFilter['end_date'])) {
            $baseQuery->whereDate('customers.created_at', '<=', $dateFilter['end_date']);
        }
        
        // Get status-wise lead counts for pie chart
        $statusCounts = (clone $baseQuery)->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Get top performing brokers by customer wins (completed/won status)
        $topBrokersByWinsQuery = Customer::select('brokers.id', 'brokers.company_name', DB::raw('count(*) as wins'))
            ->join('brokers', 'customers.broker_id', '=', 'brokers.id')
            ->whereIn('customers.status', ['completed', 'won'])
            ->whereNotNull('customers.broker_id');
        
        // Apply date filter
        if (!empty($dateFilter['start_date'])) {
            $topBrokersByWinsQuery->whereDate('customers.created_at', '>=', $dateFilter['start_date']);
        }
        if (!empty($dateFilter['end_date'])) {
            $topBrokersByWinsQuery->whereDate('customers.created_at', '<=', $dateFilter['end_date']);
        }
        
        $topBrokersByWins = $topBrokersByWinsQuery
            ->groupBy('brokers.id', 'brokers.company_name')
            ->orderBy('wins', 'desc')
            ->limit(10)
            ->get();

        // Get top brokers by visits (customers with visit_date)
        $topBrokersByVisitsQuery = Customer::select('brokers.id', 'brokers.company_name', DB::raw('count(*) as visits'))
            ->join('brokers', 'customers.broker_id', '=', 'brokers.id')
            ->whereNotNull('customers.visit_date')
            ->whereNotNull('customers.broker_id');
        
        // Apply date filter
        if (!empty($dateFilter['start_date'])) {
            $topBrokersByVisitsQuery->whereDate('customers.created_at', '>=', $dateFilter['start_date']);
        }
        if (!empty($dateFilter['end_date'])) {
            $topBrokersByVisitsQuery->whereDate('customers.created_at', '<=', $dateFilter['end_date']);
        }
        
        $topBrokersByVisits = $topBrokersByVisitsQuery
            ->groupBy('brokers.id', 'brokers.company_name')
            ->orderBy('visits', 'desc')
            ->limit(10)
            ->get();

        // Get locked customers count (customers with active lock-in period)
        $lockedCustomersQuery = (clone $baseQuery)->whereNotNull('customers.lockin_end')
            ->where('customers.lockin_end', '>', now())
            ->where(function($q) {
                $q->whereNull('customers.is_force_unlocked')
                  ->orWhere('customers.is_force_unlocked', false);
            });
        
        return [
            'total_leads' => (clone $baseQuery)->count(),
            'new_leads' => (clone $baseQuery)->where('customers.status', 'new')->count(),
            'in_progress_leads' => (clone $baseQuery)->where('customers.status', 'in-progress')->count(),
            'completed_leads' => (clone $baseQuery)->where('customers.status', 'completed')->count(),
            'booked_customers' => (clone $baseQuery)->whereIn('customers.status', ['booking', 'completed', 'won'])->count(),
            'lost_leads' => (clone $baseQuery)->where('customers.status', 'lost')->count(),
            'locked_customers' => $lockedCustomersQuery->count(),
            'total_brokers' => Broker::count(),
            'pending_brokers' => Broker::where('verification_status', 'pending')->count(),
            'verified_brokers' => Broker::where('verification_status', 'verified')->count(),
            'duplicate_leads' => (clone $baseQuery)->where('customers.is_duplicate', true)->count(),
            'recent_leads' => (clone $baseQuery)->orderBy('customers.created_at', 'desc')->limit(10)->get(),
            // Chart data
            'status_counts' => $statusCounts,
            'top_brokers_by_wins' => $topBrokersByWins,
            'top_brokers_by_visits' => $topBrokersByVisits,
        ];
    }

    /**
     * Apply date filter to a query.
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param array $dateFilter
     * @return \Illuminate\Database\Eloquent\Builder
     */
    protected function applyDateFilter($query, array $dateFilter = [])
    {
        if (!empty($dateFilter['start_date'])) {
            $query->whereDate('created_at', '>=', $dateFilter['start_date']);
        }
        
        if (!empty($dateFilter['end_date'])) {
            $query->whereDate('created_at', '<=', $dateFilter['end_date']);
        }
        
        return $query;
    }

    /**
     * Get manager dashboard data.
     * 
     * @param User $user
     * @param array $dateFilter
     * @return array
     */
    protected function getManagerData(User $user, array $dateFilter = [])
    {
        // Get assigned broker IDs (from both pivot table and direct assignment)
        $assignedBrokerIds = DB::table('manager_broker_assignments')
            ->where('manager_id', $user->id)
            ->pluck('broker_id')
            ->toArray();
        
        $directAssignedBrokerIds = Broker::where('assigned_manager_id', $user->id)
            ->pluck('id')
            ->toArray();
        
        $allAssignedBrokerIds = array_unique(array_merge($assignedBrokerIds, $directAssignedBrokerIds));

        // Build query for direct visit leads assigned to this manager
        $directVisitQuery = Customer::where('assigned_manager_id', $user->id)
            ->where('is_direct_visit', true);

        // Apply date filter to direct visit leads
        if (!empty($dateFilter['start_date'])) {
            $directVisitQuery->whereDate('customers.created_at', '>=', $dateFilter['start_date']);
        }
        if (!empty($dateFilter['end_date'])) {
            $directVisitQuery->whereDate('customers.created_at', '<=', $dateFilter['end_date']);
        }

        // Build query for leads from assigned brokers
        $brokerLeadsQuery = Customer::whereIn('broker_id', $allAssignedBrokerIds);
        
        // Apply date filter to broker leads
        if (!empty($dateFilter['start_date'])) {
            $brokerLeadsQuery->whereDate('customers.created_at', '>=', $dateFilter['start_date']);
        }
        if (!empty($dateFilter['end_date'])) {
            $brokerLeadsQuery->whereDate('customers.created_at', '<=', $dateFilter['end_date']);
        }

        // Get leads
        $directVisitLeads = $directVisitQuery->get();
        $brokerLeads = $brokerLeadsQuery->get();

        // Combine all leads
        $allLeads = $directVisitLeads->merge($brokerLeads)->unique('id');
        
        // Get assigned brokers
        $assignedBrokers = Broker::whereIn('id', $allAssignedBrokerIds)->get();

        // Get locked customers count for manager
        // Check directly in customers table for active locks
        $lockedCustomersCount = $allLeads->filter(function($lead) {
            return $lead->lockin_end && 
                   $lead->lockin_end > now() && 
                   !($lead->is_force_unlocked ?? false);
        })->count();

        // Calculate metrics from filtered leads (date filters already applied in queries)
        return [
            'total_leads' => $allLeads->count(),
            'today_leads' => $allLeads->filter(function($lead) use ($dateFilter) {
                // If date filter is set, respect it; otherwise show today's leads
                if (!empty($dateFilter['start_date']) || !empty($dateFilter['end_date'])) {
                    $leadDate = $lead->created_at->startOfDay();
                    $startDate = !empty($dateFilter['start_date']) ? \Carbon\Carbon::parse($dateFilter['start_date'])->startOfDay() : null;
                    $endDate = !empty($dateFilter['end_date']) ? \Carbon\Carbon::parse($dateFilter['end_date'])->endOfDay() : null;
                    $isInRange = (!$startDate || $leadDate >= $startDate) && (!$endDate || $leadDate <= $endDate);
                    return $isInRange && $lead->created_at >= today();
                }
                return $lead->created_at >= today();
            })->count(),
            'new_leads' => $allLeads->where('status', 'new')->count(),
            'follow_up_leads' => $allLeads->where('status', 'follow-up')->count(),
            'visit_done_leads' => $allLeads->whereIn('status', ['visit-done', 'visit_done'])->count(),
            'revisit_leads' => $allLeads->where('status', 'revisit')->count(),
            'negotiation_leads' => $allLeads->where('status', 'negotiation')->count(),
            'in_progress_leads' => $allLeads->where('status', 'in-progress')->count(),
            'completed_leads' => $allLeads->where('status', 'completed')->count(),
            'won_leads' => $allLeads->where('status', 'won')->count(),
            'lost_leads' => $allLeads->where('status', 'lost')->count(),
            'booked_customers' => $allLeads->whereIn('status', ['completed', 'won'])->count(),
            'locked_customers' => $lockedCustomersCount,
            'assigned_brokers' => $assignedBrokers->count(),
            'assigned_brokers_list' => $assignedBrokers,
            'recent_leads' => $allLeads->sortByDesc('created_at')->take(10)->values(),
        ];
    }

    /**
     * Get broker dashboard data.
     * 
     * @param User $user
     * @param array $dateFilter
     * @return array
     */
    protected function getBrokerData(User $user, array $dateFilter = [])
    {
        $brokerId = $user->broker_id;

        if (!$brokerId) {
            return [
                'total_leads' => 0,
                'today_leads' => 0,
                'new_leads' => 0,
                'follow_up_leads' => 0,
                'visit_done_leads' => 0,
                'booking_leads' => 0,
                'won_leads' => 0,
                'lost_leads' => 0,
                'in_progress_leads' => 0,
                'completed_leads' => 0,
                'total_employees' => 0,
                'active_customers' => 0,
                'expired_customers' => 0,
                'recent_leads' => collect(),
                'broker' => null,
            ];
        }

        $broker = Broker::find($brokerId);
        $leadsQuery = Customer::where('broker_id', $brokerId);
        
        // Apply date filter
        if (!empty($dateFilter['start_date'])) {
            $leadsQuery->whereDate('customers.created_at', '>=', $dateFilter['start_date']);
        }
        if (!empty($dateFilter['end_date'])) {
            $leadsQuery->whereDate('customers.created_at', '<=', $dateFilter['end_date']);
        }

        return [
            'total_leads' => (clone $leadsQuery)->count(),
            'today_leads' => (clone $leadsQuery)->whereDate('customers.created_at', today())->count(),
            'new_leads' => (clone $leadsQuery)->where('customers.status', 'new')->count(),
            'follow_up_leads' => (clone $leadsQuery)->where('customers.status', 'follow-up')->count(),
            'visit_done_leads' => (clone $leadsQuery)->where('customers.status', 'visit_done')->count(),
            'booking_leads' => (clone $leadsQuery)->where('customers.status', 'booking')->count(),
            'won_leads' => (clone $leadsQuery)->where('customers.status', 'won')->count(),
            'lost_leads' => (clone $leadsQuery)->where('customers.status', 'lost')->count(),
            'in_progress_leads' => (clone $leadsQuery)->where('customers.status', 'in-progress')->count(),
            'completed_leads' => (clone $leadsQuery)->where('customers.status', 'completed')->count(),
            'total_employees' => DB::table('broker_employees')->where('broker_id', $brokerId)->count(),
            'active_customers' => (clone $leadsQuery)->where('customers.is_expired', false)->count(),
            'expired_customers' => (clone $leadsQuery)->where('customers.is_expired', true)->count(),
            'recent_leads' => Customer::where('broker_id', $brokerId)
                ->when(!empty($dateFilter['start_date']), function($q) use ($dateFilter) {
                    $q->whereDate('customers.created_at', '>=', $dateFilter['start_date']);
                })
                ->when(!empty($dateFilter['end_date']), function($q) use ($dateFilter) {
                    $q->whereDate('customers.created_at', '<=', $dateFilter['end_date']);
                })
                ->orderBy('customers.created_at', 'desc')
                ->limit(10)
                ->get(),
            'broker' => $broker,
        ];
    }

    /**
     * Get CRM dashboard data.
     * 
     * @param array $dateFilter
     * @return array
     */
    protected function getCrmData(array $dateFilter = [])
    {
        $baseQuery = Customer::query();
        
        // Apply date filter
        if (!empty($dateFilter['start_date'])) {
            $baseQuery->whereDate('customers.created_at', '>=', $dateFilter['start_date']);
        }
        if (!empty($dateFilter['end_date'])) {
            $baseQuery->whereDate('customers.created_at', '<=', $dateFilter['end_date']);
        }
        
        // CRM can see all leads
        return [
            'total_leads' => (clone $baseQuery)->count(),
            'new_leads' => (clone $baseQuery)->where('customers.status', 'new')->count(),
            'in_progress_leads' => (clone $baseQuery)->where('customers.status', 'in-progress')->count(),
            'completed_leads' => (clone $baseQuery)->where('customers.status', 'completed')->count(),
            'recent_leads' => (clone $baseQuery)->orderBy('customers.created_at', 'desc')->limit(10)->get(),
        ];
    }
}

