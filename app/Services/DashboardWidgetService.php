<?php

namespace App\Services;

use App\Models\DashboardWidget;
use App\Models\Customer;
use App\Models\Broker;
use Illuminate\Support\Facades\DB;

class DashboardWidgetService
{
    /**
     * Get data for a widget based on data_source.
     * 
     * @param string $dataSource
     * @param array $filters May include 'user', 'role', 'type', etc.
     */
    public function getWidgetData(string $dataSource, array $filters = [])
    {
        $user = $filters['user'] ?? null;
        $role = $filters['role'] ?? null;
        $dateFilter = $filters['date_filter'] ?? [];
        
        switch ($dataSource) {
            // Chart data sources
            case 'leads_by_status':
                return $this->getLeadsByStatus($user, $role, $dateFilter);
            
            case 'top_brokers_wins':
                return $this->getTopBrokersWins($user, $role, $dateFilter);
            
            case 'top_brokers_visits':
                $filter = $filters['type'] ?? 'visits'; // 'visits' or 'closers'
                return $filter === 'closers' ? $this->getTopBrokersClosers($user, $role, $dateFilter) : $this->getTopBrokersVisits($user, $role, $dateFilter);
            
            case 'broker_wise_visits':
                return $this->getBrokerWiseVisits($user, $role, $dateFilter);
            
            // Card data sources (counts)
            case 'total_leads':
                return $this->getTotalLeads($user, $role, $dateFilter);
            
            case 'today_leads':
                return $this->getTodayLeads($user, $role, $dateFilter);
            
            case 'new_leads':
                return $this->getNewLeads($user, $role, $dateFilter);
            
            case 'follow_up_leads':
                return $this->getFollowUpLeads($user, $role, $dateFilter);
            
            case 'visit_done_leads':
                return $this->getVisitDoneLeads($user, $role, $dateFilter);
            
            case 'revisit_leads':
                return $this->getRevisitLeads($user, $role, $dateFilter);
            
            case 'negotiation_leads':
                return $this->getNegotiationLeads($user, $role, $dateFilter);
            
            case 'in_progress_leads':
                return $this->getInProgressLeads($user, $role, $dateFilter);
            
            case 'completed_leads':
                return $this->getCompletedLeads($user, $role, $dateFilter);
            
            case 'won_leads':
                return $this->getWonLeads($user, $role, $dateFilter);
            
            case 'lost_leads':
                return $this->getLostLeads($user, $role, $dateFilter);
            
            case 'booked_customers':
                return $this->getBookedCustomers($user, $role, $dateFilter);
            
            case 'locked_customers':
                return $this->getLockedCustomers($user, $role, $dateFilter);
            
            case 'active_customers':
                return $this->getActiveCustomers($user, $role, $dateFilter);
            
            case 'expired_customers':
                return $this->getExpiredCustomers($user, $role, $dateFilter);
            
            case 'total_brokers':
                return $this->getTotalBrokers($user, $role, $dateFilter);
            
            case 'pending_brokers':
                return $this->getPendingBrokers($user, $role, $dateFilter);
            
            case 'verified_brokers':
                return $this->getVerifiedBrokers($user, $role, $dateFilter);
            
            case 'duplicate_leads':
                return $this->getDuplicateLeads($user, $role, $dateFilter);
            
            case 'total_employees':
                return $this->getTotalEmployees($user, $role, $dateFilter);
            
            case 'assigned_brokers':
                return $this->getAssignedBrokers($user, $role, $dateFilter);
            
            case 'comparison_custom':
                return $this->getComparisonData($filters);
            
            default:
                return [];
        }
    }

    /**
     * Render widget configuration based on type.
     */
    public function renderWidget(DashboardWidget $widget, $data)
    {
        $baseConfig = [
            'responsive' => true,
            'maintainAspectRatio' => true,
        ];

        switch ($widget->widget_type) {
            case 'bar':
                return $this->getBarChartConfig($data, $baseConfig, $widget);
            
            case 'line':
                return $this->getLineChartConfig($data, $baseConfig, $widget);
            
            case 'pie':
                return $this->getPieChartConfig($data, $baseConfig, $widget);
            
            case 'doughnut':
                return $this->getDoughnutChartConfig($data, $baseConfig, $widget);
            
            case 'area':
                return $this->getAreaChartConfig($data, $baseConfig, $widget);
            
            case 'funnel':
                return $this->getFunnelChartConfig($data, $baseConfig, $widget);
            
            case 'radar':
                return $this->getRadarChartConfig($data, $baseConfig, $widget);
            
            case 'gauge':
                return $this->getGaugeChartConfig($data, $baseConfig, $widget);
            
            case 'stacked_bar':
                return $this->getStackedBarChartConfig($data, $baseConfig, $widget);
            
            case 'combo':
                return $this->getComboChartConfig($data, $baseConfig, $widget);
            
            case 'comparison':
                return $this->getComparisonChartConfig($data, $baseConfig, $widget);
            
            default:
                return ['type' => $widget->widget_type, 'data' => [], 'options' => $baseConfig];
        }
    }

    /**
     * Get base query for customers based on user role.
     */
    private function getBaseCustomerQuery($user = null, $role = null, $dateFilter = [])
    {
        $query = Customer::query();
        
        // Apply role-based filtering using visibleTo scope
        if ($user) {
            $query = Customer::visibleTo($user);
        }
        
        // Apply date filter
        if (!empty($dateFilter['start_date'])) {
            $query->whereDate('customers.created_at', '>=', $dateFilter['start_date']);
        }
        if (!empty($dateFilter['end_date'])) {
            $query->whereDate('customers.created_at', '<=', $dateFilter['end_date']);
        }
        
        return $query;
    }

    private function getLeadsByStatus($user = null, $role = null, $dateFilter = [])
    {
        $query = $this->getBaseCustomerQuery($user, $role, $dateFilter);
        
        return $query->select('customers.status', DB::raw('count(*) as count'))
            ->groupBy('customers.status')
            ->pluck('count', 'customers.status')
            ->toArray();
    }

    private function getTopBrokersWins($user = null, $role = null, $dateFilter = [])
    {
        $query = Customer::select('brokers.id', 'brokers.company_name', DB::raw('count(*) as wins'))
            ->join('brokers', 'customers.broker_id', '=', 'brokers.id')
            ->whereIn('customers.status', ['completed', 'won'])
            ->whereNotNull('customers.broker_id');
        
        // Apply date filter
        if (!empty($dateFilter['start_date'])) {
            $query->whereDate('customers.created_at', '>=', $dateFilter['start_date']);
        }
        
        if (!empty($dateFilter['end_date'])) {
            $query->whereDate('customers.created_at', '<=', $dateFilter['end_date']);
        }
        
        if ($role === 'manager' && $user) {
            $assignedBrokerIds = DB::table('manager_broker_assignments')
                ->where('manager_id', $user->id)
                ->pluck('broker_id')
                ->toArray();
            
            $directAssignedBrokerIds = \App\Models\Broker::where('assigned_manager_id', $user->id)
                ->pluck('id')
                ->toArray();
            
            $allAssignedBrokerIds = array_unique(array_merge($assignedBrokerIds, $directAssignedBrokerIds));
            
            if (!empty($allAssignedBrokerIds)) {
                $query->whereIn('customers.broker_id', $allAssignedBrokerIds);
            } else {
                // No assigned brokers, return empty
                return [];
            }
        }
        
        return $query->groupBy('brokers.id', 'brokers.company_name')
            ->orderBy('wins', 'desc')
            ->limit(10)
            ->get()
            ->map(function($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->company_name ?? 'Unknown',
                    'count' => $item->wins
                ];
            })
            ->toArray();
    }

    private function getTopBrokersVisits($user = null, $role = null, $dateFilter = [])
    {
        // Count customers with visit_date (actual visits done)
        $query = Customer::select('brokers.id', 'brokers.company_name', DB::raw('count(*) as visits'))
            ->join('brokers', 'customers.broker_id', '=', 'brokers.id')
            ->whereNotNull('customers.visit_date')
            ->whereNotNull('customers.broker_id');
        
        // Apply date filter
        if (!empty($dateFilter['start_date'])) {
            $query->whereDate('customers.created_at', '>=', $dateFilter['start_date']);
        }
        
        if (!empty($dateFilter['end_date'])) {
            $query->whereDate('customers.created_at', '<=', $dateFilter['end_date']);
        }
        
        if ($role === 'manager' && $user) {
            $assignedBrokerIds = DB::table('manager_broker_assignments')
                ->where('manager_id', $user->id)
                ->pluck('broker_id')
                ->toArray();
            
            $directAssignedBrokerIds = \App\Models\Broker::where('assigned_manager_id', $user->id)
                ->pluck('id')
                ->toArray();
            
            $allAssignedBrokerIds = array_unique(array_merge($assignedBrokerIds, $directAssignedBrokerIds));
            
            if (!empty($allAssignedBrokerIds)) {
                $query->whereIn('customers.broker_id', $allAssignedBrokerIds);
            } else {
                // No assigned brokers, return empty
                return [];
            }
        }
        
        return $query->groupBy('brokers.id', 'brokers.company_name')
            ->orderBy('visits', 'desc')
            ->limit(10)
            ->get()
            ->map(function($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->company_name ?? 'Unknown',
                    'count' => $item->visits
                ];
            })
            ->toArray();
    }

    private function getTopBrokersClosers($user = null, $role = null, $dateFilter = [])
    {
        // Count customers with completed/won status (bookings/closers)
        $query = Customer::select('brokers.id', 'brokers.company_name', DB::raw('count(*) as closers'))
            ->join('brokers', 'customers.broker_id', '=', 'brokers.id')
            ->whereIn('customers.status', ['completed', 'won'])
            ->whereNotNull('customers.broker_id');
        
        // Apply date filter
        if (!empty($dateFilter['start_date'])) {
            $query->whereDate('customers.created_at', '>=', $dateFilter['start_date']);
        }
        
        if (!empty($dateFilter['end_date'])) {
            $query->whereDate('customers.created_at', '<=', $dateFilter['end_date']);
        }
        
        if ($role === 'manager' && $user) {
            $assignedBrokerIds = DB::table('manager_broker_assignments')
                ->where('manager_id', $user->id)
                ->pluck('broker_id')
                ->toArray();
            
            $directAssignedBrokerIds = \App\Models\Broker::where('assigned_manager_id', $user->id)
                ->pluck('id')
                ->toArray();
            
            $allAssignedBrokerIds = array_unique(array_merge($assignedBrokerIds, $directAssignedBrokerIds));
            
            if (!empty($allAssignedBrokerIds)) {
                $query->whereIn('customers.broker_id', $allAssignedBrokerIds);
            } else {
                // No assigned brokers, return empty
                return [];
            }
        }
        
        return $query->groupBy('brokers.id', 'brokers.company_name')
            ->orderBy('closers', 'desc')
            ->limit(10)
            ->get()
            ->map(function($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->company_name ?? 'Unknown',
                    'count' => $item->closers
                ];
            })
            ->toArray();
    }

    private function getTotalLeads($user = null, $role = null, $dateFilter = [])
    {
        return $this->getBaseCustomerQuery($user, $role, $dateFilter)->count();
    }

    private function getBookedCustomers($user = null, $role = null, $dateFilter = [])
    {
        return $this->getBaseCustomerQuery($user, $role, $dateFilter)
            ->whereIn('status', ['booking', 'completed', 'won'])
            ->count();
    }

    private function getLostLeads($user = null, $role = null, $dateFilter = [])
    {
        return $this->getBaseCustomerQuery($user, $role, $dateFilter)
            ->where('customers.status', 'lost')
            ->count();
    }

    private function getLockedCustomers($user = null, $role = null, $dateFilter = [])
    {
        return $this->getBaseCustomerQuery($user, $role, $dateFilter)
            ->whereNotNull('customers.lockin_start')
            ->whereNotNull('customers.lockin_end')
            ->where('customers.lockin_end', '>=', now())
            ->count();
    }

    // Additional card data source methods
    private function getTodayLeads($user = null, $role = null, $dateFilter = [])
    {
        return $this->getBaseCustomerQuery($user, $role, $dateFilter)
            ->whereDate('customers.created_at', today())
            ->count();
    }

    private function getNewLeads($user = null, $role = null, $dateFilter = [])
    {
        return $this->getBaseCustomerQuery($user, $role, $dateFilter)
            ->where('customers.status', 'new')
            ->count();
    }

    private function getFollowUpLeads($user = null, $role = null, $dateFilter = [])
    {
        return $this->getBaseCustomerQuery($user, $role, $dateFilter)
            ->where('customers.status', 'follow-up')
            ->count();
    }

    private function getVisitDoneLeads($user = null, $role = null, $dateFilter = [])
    {
        return $this->getBaseCustomerQuery($user, $role, $dateFilter)
            ->whereIn('customers.status', ['visit-done', 'visit_done'])
            ->count();
    }

    private function getRevisitLeads($user = null, $role = null, $dateFilter = [])
    {
        return $this->getBaseCustomerQuery($user, $role, $dateFilter)
            ->where('customers.status', 'revisit')
            ->count();
    }

    private function getNegotiationLeads($user = null, $role = null, $dateFilter = [])
    {
        return $this->getBaseCustomerQuery($user, $role, $dateFilter)
            ->where('customers.status', 'negotiation')
            ->count();
    }

    private function getInProgressLeads($user = null, $role = null, $dateFilter = [])
    {
        return $this->getBaseCustomerQuery($user, $role, $dateFilter)
            ->where('customers.status', 'in-progress')
            ->count();
    }

    private function getCompletedLeads($user = null, $role = null, $dateFilter = [])
    {
        return $this->getBaseCustomerQuery($user, $role, $dateFilter)
            ->where('customers.status', 'completed')
            ->count();
    }

    private function getWonLeads($user = null, $role = null, $dateFilter = [])
    {
        return $this->getBaseCustomerQuery($user, $role, $dateFilter)
            ->where('customers.status', 'won')
            ->count();
    }

    private function getActiveCustomers($user = null, $role = null, $dateFilter = [])
    {
        return $this->getBaseCustomerQuery($user, $role, $dateFilter)
            ->where('customers.is_expired', false)
            ->count();
    }

    private function getExpiredCustomers($user = null, $role = null, $dateFilter = [])
    {
        return $this->getBaseCustomerQuery($user, $role, $dateFilter)
            ->where('customers.is_expired', true)
            ->count();
    }

    private function getTotalBrokers($user = null, $role = null, $dateFilter = [])
    {
        if ($role === 'manager' && $user) {
            $assignedBrokerIds = \DB::table('manager_broker_assignments')
                ->where('manager_id', $user->id)
                ->pluck('broker_id')
                ->toArray();
            $directAssignedBrokerIds = \App\Models\Broker::where('assigned_manager_id', $user->id)
                ->pluck('id')
                ->toArray();
            $allAssignedBrokerIds = array_unique(array_merge($assignedBrokerIds, $directAssignedBrokerIds));
            return \App\Models\Broker::whereIn('id', $allAssignedBrokerIds)->count();
        }
        return \App\Models\Broker::count();
    }

    private function getPendingBrokers($user = null, $role = null, $dateFilter = [])
    {
        if ($role === 'manager' && $user) {
            $assignedBrokerIds = \DB::table('manager_broker_assignments')
                ->where('manager_id', $user->id)
                ->pluck('broker_id')
                ->toArray();
            $directAssignedBrokerIds = \App\Models\Broker::where('assigned_manager_id', $user->id)
                ->pluck('id')
                ->toArray();
            $allAssignedBrokerIds = array_unique(array_merge($assignedBrokerIds, $directAssignedBrokerIds));
            return \App\Models\Broker::whereIn('id', $allAssignedBrokerIds)
                ->where('verification_status', 'pending')
                ->count();
        }
        return \App\Models\Broker::where('verification_status', 'pending')->count();
    }

    private function getVerifiedBrokers($user = null, $role = null, $dateFilter = [])
    {
        if ($role === 'manager' && $user) {
            $assignedBrokerIds = \DB::table('manager_broker_assignments')
                ->where('manager_id', $user->id)
                ->pluck('broker_id')
                ->toArray();
            $directAssignedBrokerIds = \App\Models\Broker::where('assigned_manager_id', $user->id)
                ->pluck('id')
                ->toArray();
            $allAssignedBrokerIds = array_unique(array_merge($assignedBrokerIds, $directAssignedBrokerIds));
            return \App\Models\Broker::whereIn('id', $allAssignedBrokerIds)
                ->where('verification_status', 'verified')
                ->count();
        }
        return \App\Models\Broker::where('verification_status', 'verified')->count();
    }

    private function getDuplicateLeads($user = null, $role = null, $dateFilter = [])
    {
        $query = $this->getBaseCustomerQuery($user, $role, $dateFilter);
        return $query->where('customers.is_duplicate', true)->count();
    }

    private function getTotalEmployees($user = null, $role = null, $dateFilter = [])
    {
        if ($role === 'broker' && $user && $user->broker_id) {
            return \DB::table('broker_employees')
                ->where('broker_id', $user->broker_id)
                ->count();
        }
        return \DB::table('broker_employees')->count();
    }

    private function getAssignedBrokers($user = null, $role = null, $dateFilter = [])
    {
        if ($role === 'manager' && $user) {
            $assignedBrokerIds = \DB::table('manager_broker_assignments')
                ->where('manager_id', $user->id)
                ->pluck('broker_id')
                ->toArray();
            $directAssignedBrokerIds = \App\Models\Broker::where('assigned_manager_id', $user->id)
                ->pluck('id')
                ->toArray();
            $allAssignedBrokerIds = array_unique(array_merge($assignedBrokerIds, $directAssignedBrokerIds));
            return count($allAssignedBrokerIds);
        }
        return 0;
    }

    private function getBrokerWiseVisits($user = null, $role = null, $dateFilter = [])
    {
        // Get visits by agent/employee
        $query = Customer::select(
                'broker_employees.id',
                'broker_employees.employee_name as agent_name',
                'brokers.company_name as broker_name',
                DB::raw('count(*) as visits')
            )
            ->join('broker_employees', 'customers.employee_id', '=', 'broker_employees.id')
            ->join('brokers', 'customers.broker_id', '=', 'brokers.id')
            ->whereNotNull('customers.visit_date')
            ->whereNotNull('customers.employee_id')
            ->whereNotNull('customers.broker_id');
        
        // Apply date filter
        if (!empty($dateFilter['start_date'])) {
            $query->whereDate('customers.created_at', '>=', $dateFilter['start_date']);
        }
        if (!empty($dateFilter['end_date'])) {
            $query->whereDate('customers.created_at', '<=', $dateFilter['end_date']);
        }
        
        // Filter by manager's assigned brokers if manager role
        if ($role === 'manager' && $user) {
            $assignedBrokerIds = DB::table('manager_broker_assignments')
                ->where('manager_id', $user->id)
                ->pluck('broker_id')
                ->toArray();
            
            $directAssignedBrokerIds = \App\Models\Broker::where('assigned_manager_id', $user->id)
                ->pluck('id')
                ->toArray();
            
            $allAssignedBrokerIds = array_unique(array_merge($assignedBrokerIds, $directAssignedBrokerIds));
            
            if (!empty($allAssignedBrokerIds)) {
                $query->whereIn('customers.broker_id', $allAssignedBrokerIds);
            } else {
                return [];
            }
        }
        
        return $query->groupBy('broker_employees.id', 'broker_employees.employee_name', 'brokers.company_name')
            ->orderBy('visits', 'desc')
            ->limit(20)
            ->get()
            ->map(function($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->agent_name . ' (' . $item->broker_name . ')',
                    'agent_name' => $item->agent_name,
                    'broker_name' => $item->broker_name,
                    'count' => $item->visits
                ];
            })
            ->toArray();
    }

    // Chart Config Methods
    private function getBarChartConfig($data, $baseConfig, $widget)
    {
        $colors = $widget->chart_config['colors'] ?? ['#dc3545'];
        
        return [
            'type' => 'bar',
            'data' => [
                'labels' => array_keys($data),
                'datasets' => [[
                    'label' => $widget->widget_title,
                    'data' => array_values($data),
                    'backgroundColor' => $colors[0],
                    'borderColor' => '#c82333',
                    'borderWidth' => 1
                ]]
            ],
            'options' => array_merge($baseConfig, [
                'scales' => [
                    'y' => ['beginAtZero' => true]
                ]
            ])
        ];
    }

    private function getLineChartConfig($data, $baseConfig, $widget)
    {
        return [
            'type' => 'line',
            'data' => [
                'labels' => array_keys($data),
                'datasets' => [[
                    'label' => $widget->widget_title,
                    'data' => array_values($data),
                    'borderColor' => '#dc3545',
                    'backgroundColor' => 'rgba(220, 53, 69, 0.1)',
                    'fill' => false,
                    'tension' => 0.4
                ]]
            ],
            'options' => array_merge($baseConfig, [
                'scales' => [
                    'y' => ['beginAtZero' => true]
                ]
            ])
        ];
    }

    private function getPieChartConfig($data, $baseConfig, $widget)
    {
        return [
            'type' => 'pie',
            'data' => [
                'labels' => array_keys($data),
                'datasets' => [[
                    'data' => array_values($data),
                    'backgroundColor' => $this->getColorPalette(count($data))
                ]]
            ],
            'options' => $baseConfig
        ];
    }

    private function getDoughnutChartConfig($data, $baseConfig, $widget)
    {
        // Handle both old format (key-value) and new format (array with id, name, count)
        if (!empty($data) && isset($data[0]) && is_array($data[0]) && isset($data[0]['name'])) {
            // New format: array of objects with id, name, count
            $labels = array_column($data, 'name');
            $values = array_column($data, 'count');
        } else {
            // Old format: associative array (key => value)
            $labels = array_keys($data);
            $values = array_values($data);
        }

        return [
            'type' => 'doughnut',
            'data' => [
                'labels' => $labels,
                'datasets' => [[
                    'data' => $values,
                    'backgroundColor' => $this->getColorPalette(count($values))
                ]]
            ],
            'options' => array_merge($baseConfig, [
                'cutout' => '60%',
                'plugins' => [
                    'datalabels' => [
                        'color' => '#333333',
                        'font' => [
                            'weight' => 'bold',
                            'size' => 12
                        ],
                        'formatter' => function($value, $context) use ($values) {
                            $total = array_sum($values);
                            $percentage = $total > 0 ? round(($value / $total) * 100, 1) : 0;
                            return $value . '\n(' . $percentage . '%)';
                        },
                        'anchor' => 'center',
                        'align' => 'center'
                    ]
                ]
            ])
        ];
    }

    private function getAreaChartConfig($data, $baseConfig, $widget)
    {
        return [
            'type' => 'line',
            'data' => [
                'labels' => array_keys($data),
                'datasets' => [[
                    'label' => $widget->widget_title,
                    'data' => array_values($data),
                    'borderColor' => '#dc3545',
                    'backgroundColor' => 'rgba(220, 53, 69, 0.3)',
                    'fill' => true,
                    'tension' => 0.4
                ]]
            ],
            'options' => array_merge($baseConfig, [
                'scales' => [
                    'y' => ['beginAtZero' => true]
                ]
            ])
        ];
    }

    private function getFunnelChartConfig($data, $baseConfig, $widget)
    {
        return [
            'type' => 'bar',
            'data' => [
                'labels' => array_keys($data),
                'datasets' => [[
                    'label' => $widget->widget_title,
                    'data' => array_values($data),
                    'backgroundColor' => $this->getFunnelColors(count($data)),
                    'borderWidth' => 0
                ]]
            ],
            'options' => array_merge($baseConfig, [
                'indexAxis' => 'y',
                'scales' => [
                    'x' => ['beginAtZero' => true]
                ]
            ])
        ];
    }

    private function getRadarChartConfig($data, $baseConfig, $widget)
    {
        return [
            'type' => 'radar',
            'data' => [
                'labels' => array_keys($data),
                'datasets' => [[
                    'label' => $widget->widget_title,
                    'data' => array_values($data),
                    'borderColor' => '#dc3545',
                    'backgroundColor' => 'rgba(220, 53, 69, 0.2)',
                    'pointBackgroundColor' => '#dc3545'
                ]]
            ],
            'options' => array_merge($baseConfig, [
                'scales' => [
                    'r' => ['beginAtZero' => true]
                ]
            ])
        ];
    }

    private function getGaugeChartConfig($data, $baseConfig, $widget)
    {
        $value = is_array($data) ? array_sum($data) : $data;
        $max = $widget->chart_config['max_value'] ?? 100;
        
        return [
            'type' => 'doughnut',
            'data' => [
                'labels' => ['Value', 'Remaining'],
                'datasets' => [[
                    'data' => [$value, max(0, $max - $value)],
                    'backgroundColor' => ['#dc3545', '#e9ecef'],
                    'borderWidth' => 0
                ]]
            ],
            'options' => array_merge($baseConfig, [
                'cutout' => '75%',
                'rotation' => -90,
                'circumference' => 180
            ])
        ];
    }

    private function getStackedBarChartConfig($data, $baseConfig, $widget)
    {
        return [
            'type' => 'bar',
            'data' => [
                'labels' => array_keys($data),
                'datasets' => [
                    [
                        'label' => 'Dataset 1',
                        'data' => array_values($data),
                        'backgroundColor' => '#dc3545'
                    ],
                    [
                        'label' => 'Dataset 2',
                        'data' => array_map(function($v) { return $v * 0.7; }, array_values($data)),
                        'backgroundColor' => '#c82333'
                    ]
                ]
            ],
            'options' => array_merge($baseConfig, [
                'scales' => [
                    'x' => ['stacked' => true],
                    'y' => ['stacked' => true, 'beginAtZero' => true]
                ]
            ])
        ];
    }

    private function getComboChartConfig($data, $baseConfig, $widget)
    {
        return [
            'type' => 'bar',
            'data' => [
                'labels' => array_keys($data),
                'datasets' => [
                    [
                        'type' => 'bar',
                        'label' => 'Bar Data',
                        'data' => array_values($data),
                        'backgroundColor' => '#dc3545'
                    ],
                    [
                        'type' => 'line',
                        'label' => 'Line Data',
                        'data' => array_values($data),
                        'borderColor' => '#0dcaf0',
                        'backgroundColor' => 'transparent'
                    ]
                ]
            ],
            'options' => array_merge($baseConfig, [
                'scales' => [
                    'y' => ['beginAtZero' => true]
                ]
            ])
        ];
    }

    // Helper methods
    private function getColorPalette($count)
    {
        $colors = [
            '#dc3545', '#c82333', '#e4606d', '#a02632', '#bd2130',
            '#fd7e14', '#e4606d', '#0dcaf0', '#0aa2c0', '#17a2b8'
        ];
        
        $result = [];
        for ($i = 0; $i < $count; $i++) {
            $result[] = $colors[$i % count($colors)];
        }
        return $result;
    }

    private function getFunnelColors($count)
    {
        $colors = [];
        for ($i = 0; $i < $count; $i++) {
            $opacity = 1 - ($i * 0.1);
            $colors[] = "rgba(220, 53, 69, {$opacity})";
        }
        return $colors;
    }

    /**
     * Get comparison data for comparison widgets.
     * Handles multiple metrics comparison (2-4 metrics).
     */
    private function getComparisonData(array $filters)
    {
        $user = $filters['user'] ?? null;
        $role = $filters['role'] ?? null;
        $dateFilter = $filters['date_filter'] ?? [];
        
        // Get comparison_metrics from widget config (passed via filters)
        $metrics = $filters['comparison_metrics'] ?? [];
        
        if (empty($metrics) || !is_array($metrics)) {
            return [];
        }
        
        $results = [];
        
        foreach ($metrics as $metric) {
            if (!isset($metric['type']) || !isset($metric['value']) || !isset($metric['label'])) {
                continue;
            }
            
            $label = $metric['label'];
            $type = $metric['type'];
            $value = $metric['value'];
            
            switch ($type) {
                case 'data_source':
                    // Use existing data source
                    $data = $this->getWidgetData($value, $filters);
                    // If data is array, get sum or count
                    if (is_array($data)) {
                        if (isset($data[0]) && is_array($data[0]) && isset($data[0]['count'])) {
                            // Array of objects with count
                            $results[$label] = array_sum(array_column($data, 'count'));
                        } else {
                            // Simple array - sum values
                            $results[$label] = is_numeric(array_sum($data)) ? array_sum($data) : count($data);
                        }
                    } else {
                        $results[$label] = is_numeric($data) ? $data : 0;
                    }
                    break;
                    
                case 'status':
                    // Filter by status
                    $results[$label] = $this->getBaseCustomerQuery($user, $role, $dateFilter)
                        ->where('status', $value)
                        ->count();
                    break;
                    
                case 'broker':
                    // Filter by broker
                    $results[$label] = $this->getBaseCustomerQuery($user, $role, $dateFilter)
                        ->where('broker_id', $value)
                        ->count();
                    break;
                    
                case 'project':
                    // Filter by project (if project_name exists)
                    $results[$label] = $this->getBaseCustomerQuery($user, $role, $dateFilter)
                        ->where('project_name', $value)
                        ->count();
                    break;
                    
                case 'lead_source':
                    // Filter by lead source
                    $results[$label] = $this->getBaseCustomerQuery($user, $role, $dateFilter)
                        ->where('lead_source', $value)
                        ->count();
                    break;
                    
                case 'is_direct_visit':
                    // Direct visit vs non-direct visit
                    $isDirect = $value === '1' || $value === 'true' || $value === true;
                    $results[$label] = $this->getBaseCustomerQuery($user, $role, $dateFilter)
                        ->where('is_direct_visit', $isDirect)
                        ->count();
                    break;
                    
                default:
                    $results[$label] = 0;
                    break;
            }
        }
        
        return $results; // Returns: ['Site Visit' => 50, 'Follow-up' => 30, 'Closure' => 20]
    }

    /**
     * Get comparison chart configuration.
     */
    private function getComparisonChartConfig($data, $baseConfig, $widget)
    {
        // Data format: ['Site Visit' => 50, 'Follow-up' => 30, 'Closure' => 20]
        
        if (empty($data) || !is_array($data)) {
            $data = ['No Data' => 0];
        }
        
        $comparisonType = $widget->chart_config['comparison_type'] ?? 'side_by_side';
        $showPercentage = $widget->chart_config['show_percentage'] ?? true;
        $customColors = $widget->chart_config['colors'] ?? null;
        
        $labels = array_keys($data);
        $values = array_values($data);
        $colors = $customColors ?? $this->getColorPalette(count($data));
        
        $chartType = 'bar'; // Default for comparison
        
        $datasets = [[
            'label' => $widget->widget_title,
            'data' => $values,
            'backgroundColor' => $colors,
            'borderColor' => array_map(function($color) {
                // Darken border color slightly
                return is_string($color) && strpos($color, 'rgba') === false ? $color : $color;
            }, $colors),
            'borderWidth' => 2
        ]];
        
        // Handle stacked comparison
        if ($comparisonType === 'stacked') {
            // For stacked, we might want multiple datasets
            // For now, keep single dataset but enable stacking
        }
        
        $options = array_merge($baseConfig, [
            'indexAxis' => 'x', // Horizontal bars
            'scales' => [
                'y' => [
                    'beginAtZero' => true
                ]
            ],
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'top'
                ],
                'datalabels' => [
                    'display' => $showPercentage,
                    'color' => '#333333',
                    'font' => [
                        'weight' => 'bold',
                        'size' => 12
                    ],
                    'formatter' => function($value, $context) use ($values, $showPercentage) {
                        if ($showPercentage) {
                            $total = array_sum($values);
                            $percentage = $total > 0 ? round(($value / $total) * 100, 1) : 0;
                            return $value . "\n(" . $percentage . "%)";
                        }
                        return $value;
                    },
                    'anchor' => 'end',
                    'align' => 'end'
                ],
                'tooltip' => [
                    'callbacks' => [
                        'label' => function($context) use ($values, $showPercentage) {
                            $label = $context.label || '';
                            $value = $context.parsed.y ?? $context.parsed ?? 0;
                            if ($showPercentage) {
                                $total = array_sum($values);
                                $percentage = $total > 0 ? round(($value / $total) * 100, 1) : 0;
                                return $label . ': ' . $value . ' (' . $percentage . '%)';
                            }
                            return $label . ': ' . $value;
                        }
                    ]
                ]
            ]
        ]);
        
        // Enable stacking if comparison type is stacked
        if ($comparisonType === 'stacked') {
            $options['scales']['x'] = ['stacked' => true];
            $options['scales']['y'] = array_merge($options['scales']['y'], ['stacked' => true]);
        }
        
        return [
            'type' => $chartType,
            'data' => [
                'labels' => $labels,
                'datasets' => $datasets
            ],
            'options' => $options
        ];
    }
}

