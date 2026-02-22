@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>

    /* Dark Mode Styles for Dashboard */
    body.dark-mode {
        background: #1a1a1a !important;
        color: #ffffff;
    }

    body.dark-mode .card {
        background: #2d2d2d;
        border-color: #404040;
        color: #fff;
    }

    body.dark-mode .card-body {
        background: #2d2d2d;
        color: #fff;
    }

    body.dark-mode .card-header {
        background: #282828;
        border-bottom-color: #404040;
        color: #fff;
    }

    /* Recent Leads Section - Dark Mode */
    body.dark-mode .recent-leads-card {
        background: #282828;
        border-color: #404040;
    }

    body.dark-mode .recent-leads-card .card-header {
        background: #282828;
        border-bottom: 1px solid #404040;
        color: #fff;
        padding: 15px 20px;
    }

    body.dark-mode .recent-leads-card .card-body {
        background: #1a1a1a;
        padding: 0;
    }

    body.dark-mode .recent-leads-card .table {
        background: #1a1a1a;
        color: #fff;
        margin-bottom: 0;
    }

    body.dark-mode .recent-leads-card .table thead {
        background: #282828;
        color: #fff;
    }

    body.dark-mode .recent-leads-card .table thead th {
        background: #282828;
        color: #fff;
        border-color: #404040;
        font-weight: 600;
    }

    body.dark-mode .recent-leads-card .table tbody {
        background: #1a1a1a;
        color: #fff;
    }

    body.dark-mode .recent-leads-card .table td,
    body.dark-mode .recent-leads-card .table th {
        border-color: #404040;
        color: #fff;
        padding: 12px 15px;
    }

    body.dark-mode .recent-leads-card .table tbody tr {
        border-bottom: 1px solid #404040;
        background: #1a1a1a;
    }

    body.dark-mode .recent-leads-card .table tbody tr:nth-child(even) {
        background: #222222;
    }

    body.dark-mode .recent-leads-card .table tbody tr:last-child {
        border-bottom: none;
    }

    body.dark-mode .recent-leads-card .table-hover tbody tr:hover {
        background-color: #2d2d2d;
    }

    /* General table styles for dark mode (other tables) */
    body.dark-mode .table {
        background: #2d2d2d;
        color: #fff;
    }

    body.dark-mode .table thead {
        background: #1a1a1a;
        color: #fff;
    }

    body.dark-mode .table tbody {
        background: #2d2d2d;
        color: #fff;
    }

    body.dark-mode .table td,
    body.dark-mode .table th {
        border-color: #404040;
        color: #fff;
    }

    body.dark-mode .text-muted {
        color: #aaa !important;
    }

    body.dark-mode .badge {
        color: #fff;
    }

    /* Status Badge Colors */
    body.dark-mode .badge.bg-info,
    body.dark-mode .badge.bg-primary {
        background-color: #17a2b8 !important;
        color: #fff;
    }

    body.dark-mode .badge.bg-warning {
        background-color: #ffc107 !important;
        color: #000;
    }

    body.dark-mode .badge.bg-success {
        background-color: #28a745 !important;
        color: #fff;
    }

    body.dark-mode .btn-outline-primary {
        border-color: var(--primary-color);
        color: var(--primary-color);
        background: transparent;
    }

    body.dark-mode .btn-outline-primary:hover {
        background: var(--primary-color);
        color: #fff;
    }

    body.dark-mode .btn-primary,
    body.dark-mode .btn-sm.btn-primary {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        color: #fff;
    }

    body.dark-mode .btn-primary:hover,
    body.dark-mode .btn-sm.btn-primary:hover {
        background-color: var(--primary-hover);
        border-color: var(--primary-hover);
        color: #fff;
    }

    /* Card Title in Dark Mode */
    body.dark-mode .card-header h5 {
        color: #fff;
        margin: 0;
    }

    /* Table responsive wrapper */
    body.dark-mode .recent-leads-card .table-responsive {
        background: #1a1a1a;
    }

    body.dark-mode .table-responsive {
        background: #2d2d2d;
    }

    /* View button in dark mode */
    body.dark-mode .btn-sm.btn-outline-primary {
        border-color: var(--primary-color);
        color: var(--primary-color);
        background: transparent;
    }

    body.dark-mode .btn-sm.btn-outline-primary:hover {
        background: var(--primary-color);
        color: #fff;
        border-color: var(--primary-color);
    }

    /* Chart containers */
    .card canvas {
        max-height: 400px;
    }

    body.dark-mode .card canvas {
        background: transparent;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h1 class="h3 mb-0">
                        @if(auth()->user()->isBroker() && auth()->user()->broker)
                            {{ auth()->user()->broker->company_name ?? auth()->user()->name ?? auth()->user()->username }}
                        @else
                            {{ auth()->user()->name ?? auth()->user()->username }}
                        @endif
                    </h1>
                </div>
                <!-- Date Filter -->
                <div class="mt-3 mt-md-0">
                    <div class="card">
                        <div class="card-body p-2">
                            <form method="GET" action="{{ route('dashboard.index') }}" id="dateFilterForm" class="d-flex align-items-center gap-2 flex-wrap">
                                <div class="btn-group" role="group">
                                    <input type="radio" class="btn-check" name="filter" id="filter_week" value="week" {{ request('filter') == 'week' ? 'checked' : '' }} onchange="document.getElementById('dateFilterForm').submit();">
                                    <label class="btn btn-outline-primary btn-sm" for="filter_week">This Week</label>
                                    
                                    <input type="radio" class="btn-check" name="filter" id="filter_month" value="month" {{ request('filter') == 'month' ? 'checked' : '' }} onchange="document.getElementById('dateFilterForm').submit();">
                                    <label class="btn btn-outline-primary btn-sm" for="filter_month">This Month</label>
                                    
                                    <input type="radio" class="btn-check" name="filter" id="filter_year" value="year" {{ request('filter') == 'year' ? 'checked' : '' }} onchange="document.getElementById('dateFilterForm').submit();">
                                    <label class="btn btn-outline-primary btn-sm" for="filter_year">This Year</label>
                                    
                                    <input type="radio" class="btn-check" name="filter" id="filter_all" value="all" {{ (request('filter') == 'all' || !request()->has('filter')) ? 'checked' : '' }} onchange="document.getElementById('dateFilterForm').submit();">
                                    <label class="btn btn-outline-primary btn-sm" for="filter_all">Till Now</label>
                                    
                                    <input type="radio" class="btn-check" name="filter" id="filter_custom" value="custom" {{ request('filter') == 'custom' ? 'checked' : '' }} onchange="toggleCustomDateRange();">
                                    <label class="btn btn-outline-primary btn-sm" for="filter_custom">Custom</label>
                                </div>
                                
                                <!-- Custom Date Range (Hidden by default) -->
                                <div id="customDateRange" style="display: {{ request('filter') == 'custom' ? 'flex' : 'none' }}; gap: 10px; align-items: center;">
                                    <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}" placeholder="Start Date" style="width: 150px;">
                                    <span>to</span>
                                    <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}" placeholder="End Date" style="width: 150px;">
                                    <button type="submit" class="btn btn-primary btn-sm">Apply</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards - Now handled by Widget System -->

    @if(auth()->user()->isBroker())
        <!-- Channel Partner Specific Stats -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">New</h5>
                        <h2 class="text-info">{{ $data['new_leads'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Follow-up</h5>
                        <h2 class="text-warning">{{ $data['follow_up_leads'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Visit Done</h5>
                        <h2 class="text-primary">{{ $data['visit_done_leads'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Revisit</h5>
                        <h2 class="text-info">{{ $data['revisit_leads'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Won</h5>
                        <h2 class="text-success">{{ $data['won_leads'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            {{-- Lost card removed from broker dashboard --}}
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Active Customers</h5>
                        <h2 class="text-success">{{ $data['active_customers'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Total Employees</h5>
                        <h2 class="text-primary">{{ $data['total_employees'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>
        </div>

    @endif

    <!-- Custom Widgets Section - Available for All Roles (Including Admin Cards) -->
    @if(isset($widgetsGrouped) && $widgetsGrouped->count() > 0)
        @php
            // Separate widgets with custom positions from grid-based widgets
            $customPositionWidgets = collect();
            $gridWidgets = collect();
            
            foreach($widgetsGrouped as $rowNumber => $widgets) {
                foreach($widgets as $widget) {
                    if ($widget->use_custom_position && $widget->position_x !== null && $widget->position_y !== null && $widget->widget_type === 'card') {
                        $customPositionWidgets->push($widget);
                    } else {
                        if (!$gridWidgets->has($rowNumber)) {
                            $gridWidgets->put($rowNumber, collect());
                        }
                        $gridWidgets->get($rowNumber)->push($widget);
                    }
                }
            }
        @endphp
        
        <!-- Custom Position Widgets (Drag-and-Drop Cards) -->
        @if($customPositionWidgets->count() > 0)
            <div style="position: relative; min-height: 600px; margin-bottom: 20px;">
                @foreach($customPositionWidgets as $widget)
                    @php
                        // Hide specific widgets from broker role - only show to admin
                        $adminOnlyWidgets = ['Today Visit', 'Total CP', 'Total Closer', 'Near Closer', 'Lost Customer', 'Lost', 'Lost Leads', 'Lost Customers', 'CP Wise Visit'];
                        $adminOnlyDataSources = ['lost_leads', 'broker_wise_visits'];
                        $adminOnlyWidgetKeys = ['lost_leads_card'];
                        if (auth()->user()->isBroker() && (
                            in_array($widget->widget_title, $adminOnlyWidgets) || 
                            in_array($widget->data_source, $adminOnlyDataSources) ||
                            in_array($widget->widget_key, $adminOnlyWidgetKeys) ||
                            stripos($widget->widget_title, 'lost') !== false ||
                            (stripos($widget->widget_title, 'customer') !== false && stripos($widget->widget_title, 'lost') !== false) ||
                            (stripos($widget->widget_title, 'cp') !== false && stripos($widget->widget_title, 'visit') !== false) ||
                            stripos($widget->widget_title, 'cp wise') !== false
                        )) {
                            continue;
                        }
                        $widgetValue = $widgetData[$widget->widget_key] ?? 0;
                        // If widget data is an array (for charts), convert to count or skip
                        if (is_array($widgetValue)) {
                            // For arrays, try to get a count or summary
                            $widgetValue = count($widgetValue);
                        }
                        // Ensure it's a numeric value for display
                        if (!is_numeric($widgetValue)) {
                            $widgetValue = 0;
                        }
                    @endphp
                    <div style="position: absolute; left: {{ $widget->position_x }}px; top: {{ $widget->position_y }}px; width: 300px; z-index: {{ $loop->index + 1 }};">
                        <div class="card shadow-sm" style="background: {{ $widget->chart_config['background_color'] ?? '#dc3545' }}; color: {{ $widget->chart_config['text_color'] ?? '#ffffff' }};">
                            <div class="card-body p-3">
                                <h6 class="card-title mb-2" style="color: {{ $widget->chart_config['text_color'] ?? '#ffffff' }};">
                                    @if($widget->icon)
                                        <i class="{{ $widget->icon }}"></i>
                                    @endif
                                    {{ $widget->widget_title }}
                                </h6>
                                <div class="text-center">
                                    <h1 class="display-5 mb-0" style="color: {{ $widget->chart_config['text_color'] ?? '#ffffff' }};">
                                        {{ number_format($widgetValue) }}
                                    </h1>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
        
        <!-- Grid-Based Widgets (Charts and Non-Custom Cards) -->
        @if($gridWidgets->count() > 0)
            @foreach($gridWidgets as $rowNumber => $widgets)
                <div class="row mb-4">
                    @foreach($widgets as $widget)
                        @php
                            // Hide specific widgets from broker role - only show to admin
                            $adminOnlyWidgets = ['Today Visit', 'Total CP', 'Total Closer', 'Near Closer', 'Lost Customer', 'Lost', 'Lost Leads', 'Lost Customers', 'CP Wise Visit'];
                            $adminOnlyDataSources = ['lost_leads', 'broker_wise_visits'];
                            $adminOnlyWidgetKeys = ['lost_leads_card'];
                            if (auth()->user()->isBroker() && (
                                in_array($widget->widget_title, $adminOnlyWidgets) || 
                                in_array($widget->data_source, $adminOnlyDataSources) ||
                                in_array($widget->widget_key, $adminOnlyWidgetKeys) ||
                                stripos($widget->widget_title, 'lost') !== false ||
                                (stripos($widget->widget_title, 'customer') !== false && stripos($widget->widget_title, 'lost') !== false) ||
                                (stripos($widget->widget_title, 'cp') !== false && stripos($widget->widget_title, 'visit') !== false) ||
                                stripos($widget->widget_title, 'cp wise') !== false
                            )) {
                                continue;
                            }
                        @endphp
                        <div class="col-md-{{ $widget->column_width }} mb-4">
                            <div class="card">
                                <div class="card-header" style="background: #dc3545; color: white;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">
                                            @if($widget->icon)
                                                <i class="{{ $widget->icon }}"></i>
                                            @endif
                                            {{ $widget->widget_title }}
                                        </h5>
                                        @if($widget->widget_key === 'top_brokers_visits')
                                            @php
                                                $currentFilter = request()->get('filter', 'visits');
                                            @endphp
                                            <select class="form-select form-select-sm" id="top_brokers_filter" style="max-width: 150px;" onchange="filterTopBrokers(this.value)">
                                                <option value="visits" {{ $currentFilter === 'visits' ? 'selected' : '' }}>By Visits</option>
                                                <option value="closers" {{ $currentFilter === 'closers' ? 'selected' : '' }}>By Closers</option>
                                            </select>
                                        @endif
                                    </div>
                                </div>
                                <div class="card-body p-2 dashboard-widget">
                                    @if(in_array($widget->widget_type, ['bar', 'line', 'pie', 'doughnut', 'area', 'funnel', 'radar', 'heatmap', 'gauge', 'stacked_bar', 'combo', 'comparison']))
                                        @if($widget->widget_key === 'top_brokers_visits')
                                            <!-- Show count list alongside chart -->
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <canvas id="widget_{{ $widget->widget_key }}" height="120"></canvas>
                                                </div>
                                                <div class="col-md-6">
                                                    <div id="top_brokers_list">
                                                        @php
                                                        $topBrokersData = $widgetData[$widget->widget_key] ?? [];
                                                        $filterType = request()->get('filter', 'visits');
                                                    @endphp
                                                    <div id="top_brokers_list_content">
                                                        @if(!empty($topBrokersData) && is_array($topBrokersData))
                                                            <ul class="list-group list-group-flush">
                                                                @foreach($topBrokersData as $index => $broker)
                                                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                                                        <span>
                                                                            <strong>{{ $index + 1 }}.</strong>
                                                                            {{ is_array($broker) ? ($broker['name'] ?? 'Unknown') : $broker }}
                                                                        </span>
                                                                        <span class="badge bg-primary rounded-pill">
                                                                            {{ is_array($broker) ? ($broker['count'] ?? 0) : 0 }}
                                                                        </span>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        @else
                                                            <p class="text-muted text-center mt-4">No data available</p>
                                                        @endif
                                                    </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <canvas id="widget_{{ $widget->widget_key }}" height="120"></canvas>
                                        @endif
                                    @elseif($widget->widget_type === 'card')
                                        @php
                                            $cardColor = $widget->chart_config['background_color'] ?? '#dc3545';
                                            $textColor = $widget->chart_config['text_color'] ?? '#ffffff';
                                            $cardStyle = isset($widget->chart_config['card_style']) && $widget->chart_config['card_style'] === 'simple' ? 'simple' : 'featured';
                                            $value = $widgetData[$widget->widget_key] ?? 0;
                                        @endphp
                                        @if($cardStyle === 'featured')
                                            <div class="text-center" style="background: {{ $cardColor }}; color: {{ $textColor }}; padding: 20px; border-radius: 8px;">
                                                <h5 class="mb-3" style="color: {{ $textColor }};">{{ $widget->widget_title }}</h5>
                                                <h1 class="display-4 mb-0" style="color: {{ $textColor }};">{{ $value }}</h1>
                                            </div>
                                        @else
                                            <div class="text-center p-3">
                                                <h6 class="card-title mb-2">{{ $widget->widget_title }}</h6>
                                                <h2 class="mb-0" style="color: {{ $cardColor }};">{{ $value }}</h2>
                                            </div>
                                        @endif
                                    @elseif($widget->widget_type === 'table')
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <tbody>
                                                    @if(is_array($widgetData[$widget->widget_key] ?? []))
                                                        @foreach($widgetData[$widget->widget_key] as $key => $value)
                                                            <tr>
                                                                <td>{{ $key }}</td>
                                                                <td class="text-end"><strong>{{ $value }}</strong></td>
                                                            </tr>
                                                        @endforeach
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        @endif
    @endif

    <!-- Recent Leads -->
    <div class="row">
        <div class="col-12">
            <div class="card recent-leads-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Recent Leads</h5>
                    <a href="{{ route('leads.index') }}" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    @if(isset($data['recent_leads']) && $data['recent_leads']->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Client Name</th>
                                        <th>Contact</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($data['recent_leads'] as $lead)
                                        <tr>
                                            <td>{{ $lead->id }}</td>
                                            <td>{{ $lead->client_name }}</td>
                                            <td>
                                                @php
                                                    $phoneMaskingService = app(\App\Services\PhoneMaskingService::class);
                                                    echo $phoneMaskingService->getMaskedPhone($lead, auth()->user());
                                                @endphp
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $lead->status === 'new' ? 'info' : ($lead->status === 'completed' ? 'success' : 'warning') }}">
                                                    {{ ucfirst($lead->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $lead->created_at->format('M d, Y') }}</td>
                                            <td>
                                                <a href="{{ route('leads.show', $lead->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center">No recent leads found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<!-- Chart.js DataLabels Plugin -->
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

<script>
    // Dark Mode Toggle Function (uses header toggle)
    function toggleDarkMode() {
        const toggle = document.getElementById('darkModeToggleHeader') || document.getElementById('darkModeToggle');
        const body = document.body;
        
        if (toggle && toggle.checked) {
            body.classList.add('dark-mode');
            localStorage.setItem('darkMode', 'enabled');
        } else {
            body.classList.remove('dark-mode');
            localStorage.setItem('darkMode', 'disabled');
        }
        
        // Update charts if they exist
        if (window.leadsStatusChart) window.leadsStatusChart.update();
        if (window.topBrokersWinsChart) window.topBrokersWinsChart.update();
        if (window.topBrokersVisitsChart) window.topBrokersVisitsChart.update();
    }

    // Load dark mode preference on page load
    document.addEventListener('DOMContentLoaded', function() {
        const darkMode = localStorage.getItem('darkMode');
        const toggle = document.getElementById('darkModeToggleHeader') || document.getElementById('darkModeToggle');
        
        if (darkMode === 'enabled') {
            if (toggle) toggle.checked = true;
            document.body.classList.add('dark-mode');
        } else {
            if (toggle) toggle.checked = false;
            document.body.classList.remove('dark-mode');
        }

        @if(auth()->user()->isAdmin() || auth()->user()->isManager())
        // Initialize Charts
        initializeCharts();
        @endif
    });

    // Listen for dark mode changes from other pages
    window.addEventListener('storage', function(e) {
        if (e.key === 'darkMode') {
            const toggle = document.getElementById('darkModeToggle');
            if (e.newValue === 'enabled') {
                if (toggle) toggle.checked = true;
                document.body.classList.add('dark-mode');
            } else {
                if (toggle) toggle.checked = false;
                document.body.classList.remove('dark-mode');
            }
        }
    });

    @if(auth()->user()->isAdmin() || auth()->user()->isManager())
    function initializeCharts() {
        const isDarkMode = document.body.classList.contains('dark-mode');
        const textColor = isDarkMode ? '#ffffff' : '#333333';
        const gridColor = isDarkMode ? '#404040' : '#e0e0e0';

        // Chart.js default configuration
        Chart.defaults.color = textColor;
        Chart.defaults.borderColor = gridColor;

        // Red theme color scheme
        const redTheme = '#dc3545';
        const redShades = [
            '#dc3545', // Main red
            '#c82333', // Darker red
            '#e4606d', // Lighter red
            '#a02632', // Very dark red
            '#bd2130', // Medium dark red
            '#f8d7da', // Light red
            '#721c24', // Very dark
        ];

        // 1. Total Leads by Status - Donut Chart
        const statusData = @json($data['status_counts'] ?? []);
        const statusLabels = Object.keys(statusData).map(status => {
            return status.charAt(0).toUpperCase() + status.slice(1).replace(/-/g, ' ');
        });
        const statusValues = Object.values(statusData);
        
        // Use red shades for all statuses
        const statusBackgroundColors = Object.keys(statusData).map((status, index) => {
            return redShades[index % redShades.length];
        });

        const leadsStatusCtx = document.getElementById('leadsStatusChart');
        if (leadsStatusCtx) {
            window.leadsStatusChart = new Chart(leadsStatusCtx, {
                type: 'doughnut',
                data: {
                    labels: statusLabels,
                    datasets: [{
                        data: statusValues,
                        backgroundColor: statusBackgroundColors,
                        borderWidth: 3,
                        borderColor: isDarkMode ? '#1a1a1a' : '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    cutout: '60%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: textColor,
                                padding: 10,
                                usePointStyle: true,
                                font: {
                                    size: 9
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.parsed || 0;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                    return label + ': ' + value + ' (' + percentage + '%)';
                                }
                            }
                        },
                        datalabels: {
                            color: textColor,
                            font: {
                                weight: 'bold',
                                size: 12
                            },
                            formatter: function(value, context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                return value + '\n(' + percentage + '%)';
                            },
                            anchor: 'center',
                            align: 'center'
                        }
                    }
                },
                plugins: [ChartDataLabels]
            });
        }

        // 2. Top Performing Brokers by Wins - Donut Chart
        const topBrokersWins = @json($data['top_brokers_by_wins'] ?? []);
        const brokerWinsLabels = topBrokersWins.map(broker => broker.company_name.length > 15 ? broker.company_name.substring(0, 15) + '...' : broker.company_name);
        const brokerWinsData = topBrokersWins.map(broker => broker.wins);

        const topBrokersWinsCtx = document.getElementById('topBrokersWinsChart');
        if (topBrokersWinsCtx) {
            window.topBrokersWinsChart = new Chart(topBrokersWinsCtx, {
                type: 'doughnut',
                data: {
                    labels: brokerWinsLabels,
                    datasets: [{
                        data: brokerWinsData,
                        backgroundColor: redShades.slice(0, brokerWinsData.length),
                        borderWidth: 3,
                        borderColor: isDarkMode ? '#1a1a1a' : '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    cutout: '60%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: textColor,
                                padding: 10,
                                usePointStyle: true,
                                font: {
                                    size: 10
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.parsed || 0;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                    return label + ': ' + value + ' (' + percentage + '%)';
                                }
                            }
                        }
                    }
                }
            });
        }

        // 3. Top Brokers by Visits - Donut Chart
        const topBrokersVisits = @json($data['top_brokers_by_visits'] ?? []);
        const brokerVisitsLabels = topBrokersVisits.map(broker => broker.company_name.length > 15 ? broker.company_name.substring(0, 15) + '...' : broker.company_name);
        const brokerVisitsData = topBrokersVisits.map(broker => broker.visits);

        const topBrokersVisitsCtx = document.getElementById('topBrokersVisitsChart');
        if (topBrokersVisitsCtx) {
            window.topBrokersVisitsChart = new Chart(topBrokersVisitsCtx, {
                type: 'doughnut',
                data: {
                    labels: brokerVisitsLabels,
                    datasets: [{
                        data: brokerVisitsData,
                        backgroundColor: redShades.slice(0, brokerVisitsData.length),
                        borderWidth: 3,
                        borderColor: isDarkMode ? '#1a1a1a' : '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    cutout: '60%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: textColor,
                                padding: 10,
                                usePointStyle: true,
                                font: {
                                    size: 10
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.parsed || 0;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                    return label + ': ' + value + ' (' + percentage + '%)';
                                }
                            }
                        }
                    }
                }
            });
        }
    }
    @endif

    @if(isset($widgetsGrouped) && $widgetsGrouped->count() > 0)
    // Initialize Custom Widgets
    @foreach($widgetsGrouped as $rowNumber => $widgets)
        @foreach($widgets as $widget)
            @if(in_array($widget->widget_type, ['bar', 'line', 'pie', 'doughnut', 'area', 'funnel', 'radar', 'heatmap', 'gauge', 'stacked_bar', 'combo', 'comparison']))
                initializeCustomWidget_{{ $widget->id }}();
            @endif
        @endforeach
    @endforeach

    @foreach($widgetsGrouped as $rowNumber => $widgets)
        @foreach($widgets as $widget)
            @if(in_array($widget->widget_type, ['bar', 'line', 'pie', 'doughnut', 'area', 'funnel', 'radar', 'heatmap', 'gauge', 'stacked_bar', 'combo', 'comparison']))
                function initializeCustomWidget_{{ $widget->id }}() {
                    const ctx = document.getElementById('widget_{{ $widget->widget_key }}');
                    if (!ctx) return;

                    const widgetConfig = @json($widgetService->renderWidget($widget, $widgetData[$widget->widget_key] ?? []));
                    const isDarkMode = document.body.classList.contains('dark-mode');
                    const textColor = isDarkMode ? '#ffffff' : '#333333';
                    const gridColor = isDarkMode ? '#404040' : '#e0e0e0';

                    // Merge options with dark mode settings
                    const finalOptions = {
                        ...widgetConfig.options,
                        plugins: {
                            ...widgetConfig.options.plugins,
                            legend: {
                                ...widgetConfig.options.plugins?.legend,
                                labels: {
                                    ...widgetConfig.options.plugins?.legend?.labels,
                                    color: textColor
                                }
                            }
                        },
                        scales: widgetConfig.options.scales ? Object.keys(widgetConfig.options.scales).reduce((acc, key) => {
                            acc[key] = {
                                ...widgetConfig.options.scales[key],
                                ticks: {
                                    ...widgetConfig.options.scales[key].ticks,
                                    color: textColor
                                },
                                grid: {
                                    ...widgetConfig.options.scales[key].grid,
                                    color: gridColor
                                }
                            };
                            return acc;
                        }, {}) : {}
                    };

                    const config = {
                        type: widgetConfig['type'],
                        data: widgetConfig['data'],
                        options: finalOptions
                    };

                    new Chart(ctx, config);
                }
            @endif
        @endforeach
    @endforeach
    @endif

    // Filter Top Brokers function
    function filterTopBrokers(filterType) {
        // Update URL with filter parameter
        const url = new URL(window.location.href);
        url.searchParams.set('filter', filterType);
        window.location.href = url.toString();
    }

    // Toggle Custom Date Range function
    function toggleCustomDateRange() {
        const customDateRange = document.getElementById('customDateRange');
        if (customDateRange) {
            customDateRange.style.display = 'flex';
        }
    }
</script>
@endpush
@endsection

