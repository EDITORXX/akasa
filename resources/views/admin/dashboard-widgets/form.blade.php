@extends('layouts.app')

@section('title', ($widget->id ? 'Edit' : 'Create') . ' Dashboard Widget')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>{{ $widget->id ? 'Edit' : 'Create' }} Dashboard Widget</h2>
                <a href="{{ route('admin.widgets.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
            </div>

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ $widget->id ? route('admin.widgets.update', $widget->id) : route('admin.widgets.store') }}">
                        @csrf
                        @if($widget->id)
                            @method('PUT')
                        @endif

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Widget Key <span class="text-danger">*</span></label>
                                <input type="text" name="widget_key" class="form-control @error('widget_key') is-invalid @enderror" 
                                       value="{{ old('widget_key', $widget->widget_key) }}" 
                                       {{ $widget->id ? 'readonly' : 'required' }} 
                                       placeholder="e.g., total_leads_chart">
                                <small class="text-muted">Unique identifier (snake_case, cannot be changed after creation)</small>
                                @error('widget_key')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Widget Title <span class="text-danger">*</span></label>
                                <input type="text" name="widget_title" class="form-control @error('widget_title') is-invalid @enderror" 
                                       value="{{ old('widget_title', $widget->widget_title) }}" required 
                                       placeholder="e.g., Total Leads by Status">
                                @error('widget_title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Chart Type <span class="text-danger">*</span></label>
                                <select name="widget_type" class="form-select @error('widget_type') is-invalid @enderror" required>
                                    <option value="bar" {{ old('widget_type', $widget->widget_type) === 'bar' ? 'selected' : '' }}>Bar Chart</option>
                                    <option value="line" {{ old('widget_type', $widget->widget_type) === 'line' ? 'selected' : '' }}>Line Chart</option>
                                    <option value="pie" {{ old('widget_type', $widget->widget_type) === 'pie' ? 'selected' : '' }}>Pie Chart</option>
                                    <option value="doughnut" {{ old('widget_type', $widget->widget_type) === 'doughnut' ? 'selected' : '' }}>Doughnut Chart</option>
                                    <option value="area" {{ old('widget_type', $widget->widget_type) === 'area' ? 'selected' : '' }}>Area Chart</option>
                                    <option value="funnel" {{ old('widget_type', $widget->widget_type) === 'funnel' ? 'selected' : '' }}>Funnel Chart</option>
                                    <option value="radar" {{ old('widget_type', $widget->widget_type) === 'radar' ? 'selected' : '' }}>Radar Chart</option>
                                    <option value="heatmap" {{ old('widget_type', $widget->widget_type) === 'heatmap' ? 'selected' : '' }}>Heatmap Chart</option>
                                    <option value="gauge" {{ old('widget_type', $widget->widget_type) === 'gauge' ? 'selected' : '' }}>Gauge Chart</option>
                                    <option value="stacked_bar" {{ old('widget_type', $widget->widget_type) === 'stacked_bar' ? 'selected' : '' }}>Stacked Bar Chart</option>
                                    <option value="combo" {{ old('widget_type', $widget->widget_type) === 'combo' ? 'selected' : '' }}>Combo Chart (Bar + Line)</option>
                                    <option value="card" {{ old('widget_type', $widget->widget_type) === 'card' ? 'selected' : '' }}>Card (Number Display)</option>
                                    <option value="table" {{ old('widget_type', $widget->widget_type) === 'table' ? 'selected' : '' }}>Table</option>
                                    <option value="comparison" {{ old('widget_type', $widget->widget_type) === 'comparison' ? 'selected' : '' }}>VS Comparison Widget</option>
                                </select>
                                @error('widget_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Data Source <span class="text-danger">*</span></label>
                                <select name="data_source" class="form-select @error('data_source') is-invalid @enderror" required>
                                    <optgroup label="Chart Data Sources">
                                        <option value="leads_by_status" {{ old('data_source', $widget->data_source) === 'leads_by_status' ? 'selected' : '' }}>Leads by Status</option>
                                        <option value="top_brokers_wins" {{ old('data_source', $widget->data_source) === 'top_brokers_wins' ? 'selected' : '' }}>Top Channel Partners (Wins)</option>
                                        <option value="top_brokers_visits" {{ old('data_source', $widget->data_source) === 'top_brokers_visits' ? 'selected' : '' }}>Top Channel Partners (Visits)</option>
                                        <option value="broker_wise_visits" {{ old('data_source', $widget->data_source) === 'broker_wise_visits' ? 'selected' : '' }}>Channel Partner Wise Visits</option>
                                    </optgroup>
                                    <optgroup label="Card Data Sources (Count)">
                                        <option value="total_leads" {{ old('data_source', $widget->data_source) === 'total_leads' ? 'selected' : '' }}>Total Leads</option>
                                        <option value="today_leads" {{ old('data_source', $widget->data_source) === 'today_leads' ? 'selected' : '' }}>Today's Leads</option>
                                        <option value="new_leads" {{ old('data_source', $widget->data_source) === 'new_leads' ? 'selected' : '' }}>New Leads</option>
                                        <option value="follow_up_leads" {{ old('data_source', $widget->data_source) === 'follow_up_leads' ? 'selected' : '' }}>Follow-up Leads</option>
                                        <option value="visit_done_leads" {{ old('data_source', $widget->data_source) === 'visit_done_leads' ? 'selected' : '' }}>Visit Done Leads</option>
                                        <option value="revisit_leads" {{ old('data_source', $widget->data_source) === 'revisit_leads' ? 'selected' : '' }}>Revisit Leads</option>
                                        <option value="negotiation_leads" {{ old('data_source', $widget->data_source) === 'negotiation_leads' ? 'selected' : '' }}>Negotiation Leads</option>
                                        <option value="in_progress_leads" {{ old('data_source', $widget->data_source) === 'in_progress_leads' ? 'selected' : '' }}>In Progress Leads</option>
                                        <option value="completed_leads" {{ old('data_source', $widget->data_source) === 'completed_leads' ? 'selected' : '' }}>Completed Leads</option>
                                        <option value="won_leads" {{ old('data_source', $widget->data_source) === 'won_leads' ? 'selected' : '' }}>Won Leads</option>
                                        <option value="lost_leads" {{ old('data_source', $widget->data_source) === 'lost_leads' ? 'selected' : '' }}>Lost Leads</option>
                                        <option value="booked_customers" {{ old('data_source', $widget->data_source) === 'booked_customers' ? 'selected' : '' }}>Booked Customers</option>
                                        <option value="locked_customers" {{ old('data_source', $widget->data_source) === 'locked_customers' ? 'selected' : '' }}>Locked Customers</option>
                                        <option value="active_customers" {{ old('data_source', $widget->data_source) === 'active_customers' ? 'selected' : '' }}>Active Customers</option>
                                        <option value="expired_customers" {{ old('data_source', $widget->data_source) === 'expired_customers' ? 'selected' : '' }}>Expired Customers</option>
                                        <option value="total_brokers" {{ old('data_source', $widget->data_source) === 'total_brokers' ? 'selected' : '' }}>Total Channel Partners</option>
                                        <option value="pending_brokers" {{ old('data_source', $widget->data_source) === 'pending_brokers' ? 'selected' : '' }}>Pending Channel Partners</option>
                                        <option value="verified_brokers" {{ old('data_source', $widget->data_source) === 'verified_brokers' ? 'selected' : '' }}>Verified Channel Partners</option>
                                        <option value="duplicate_leads" {{ old('data_source', $widget->data_source) === 'duplicate_leads' ? 'selected' : '' }}>Duplicate Leads</option>
                                        <option value="total_employees" {{ old('data_source', $widget->data_source) === 'total_employees' ? 'selected' : '' }}>Total Employees</option>
                                        <option value="assigned_brokers" {{ old('data_source', $widget->data_source) === 'assigned_brokers' ? 'selected' : '' }}>Assigned Channel Partners</option>
                                    </optgroup>
                                    <optgroup label="Comparison Widget">
                                        <option value="comparison_custom" {{ old('data_source', $widget->data_source) === 'comparison_custom' ? 'selected' : '' }}>Custom Comparison (Select 2-4 Metrics)</option>
                                    </optgroup>
                                </select>
                                @error('data_source')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Select the data source for this widget. Card widgets show counts, Chart widgets show visualizations.</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Visible To Roles</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="visible_to_roles[]" value="admin" id="role_admin" 
                                           {{ in_array('admin', old('visible_to_roles', $widget->visible_to_roles ?? [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="role_admin">Admin</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="visible_to_roles[]" value="manager" id="role_manager" 
                                           {{ in_array('manager', old('visible_to_roles', $widget->visible_to_roles ?? [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="role_manager">Manager</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="visible_to_roles[]" value="broker" id="role_broker" 
                                           {{ in_array('broker', old('visible_to_roles', $widget->visible_to_roles ?? [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="role_broker">Channel Partner</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="visible_to_roles[]" value="crm" id="role_crm" 
                                           {{ in_array('crm', old('visible_to_roles', $widget->visible_to_roles ?? [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="role_crm">CRM</label>
                                </div>
                                <small class="text-muted">Leave all unchecked to show to all roles</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Column Width <span class="text-danger">*</span></label>
                                <select name="column_width" class="form-select @error('column_width') is-invalid @enderror" required>
                                    @for($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ old('column_width', $widget->column_width ?? 3) == $i ? 'selected' : '' }}>
                                            {{ $i }}/12 columns
                                        </option>
                                    @endfor
                                </select>
                                @error('column_width')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Row Number</label>
                                <input type="number" name="row_number" class="form-control" 
                                       value="{{ old('row_number', $widget->row_number ?? 1) }}" min="1">
                                <small class="text-muted">Which row this widget appears in (1, 2, 3, etc.)</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Display Order</label>
                                <input type="number" name="display_order" class="form-control" 
                                       value="{{ old('display_order', $widget->display_order ?? 0) }}" min="0">
                                <small class="text-muted">Order within the row (lower numbers appear first)</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="start_new_row" id="start_new_row" value="1" 
                                           {{ old('start_new_row', $widget->start_new_row ?? false) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="start_new_row">
                                        <strong>Start New Row</strong>
                                        <br><small class="text-muted">Force this widget to start on a new row</small>
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Icon (Bootstrap Icon Class)</label>
                                <input type="text" name="icon" class="form-control" 
                                       value="{{ old('icon', $widget->icon) }}" 
                                       placeholder="e.g., bi-pie-chart">
                                <small class="text-muted">Optional: Bootstrap icon class name</small>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="2">{{ old('description', $widget->description) }}</textarea>
                            </div>

                            <div id="card_config_section" style="display: {{ old('widget_type', $widget->widget_type) === 'card' ? 'block' : 'none' }};">
                                <hr>
                                <h5>Card Styling (For Card Widgets)</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Card Style</label>
                                        <select name="chart_config[card_style]" class="form-select">
                                            <option value="featured" {{ (old('chart_config.card_style', $widget->chart_config['card_style'] ?? 'featured')) === 'featured' ? 'selected' : '' }}>Featured (Colored Background)</option>
                                            <option value="simple" {{ (old('chart_config.card_style', $widget->chart_config['card_style'] ?? '')) === 'simple' ? 'selected' : '' }}>Simple (Text Color Only)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Background Color (Featured Style)</label>
                                        <input type="color" name="chart_config[background_color]" class="form-control form-control-color" 
                                               value="{{ old('chart_config.background_color', $widget->chart_config['background_color'] ?? '#dc3545') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Text Color</label>
                                        <input type="color" name="chart_config[text_color]" class="form-control form-control-color" 
                                               value="{{ old('chart_config.text_color', $widget->chart_config['text_color'] ?? '#ffffff') }}">
                                    </div>
                                </div>
                            </div>

                            <!-- Comparison Widget Configuration -->
                            <div id="comparison_config_section" style="display: {{ old('widget_type', $widget->widget_type) === 'comparison' ? 'block' : 'none' }};">
                                <hr>
                                <h5>VS Comparison Widget Configuration</h5>
                                <p class="text-muted">Select 2-4 metrics to compare side by side</p>
                                
                                <div class="mb-3">
                                    <label class="form-label">Comparison Type</label>
                                    <select name="chart_config[comparison_type]" class="form-select">
                                        <option value="side_by_side" {{ (old('chart_config.comparison_type', $widget->chart_config['comparison_type'] ?? 'side_by_side')) === 'side_by_side' ? 'selected' : '' }}>
                                            Side by Side (Bar Chart)
                                        </option>
                                        <option value="stacked" {{ (old('chart_config.comparison_type', $widget->chart_config['comparison_type'] ?? '')) === 'stacked' ? 'selected' : '' }}>
                                            Stacked (Stacked Bar)
                                        </option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Metrics to Compare (2-4 metrics)</label>
                                    <div id="comparison-metrics-container">
                                        @php
                                            $metrics = old('chart_config.comparison_metrics', $widget->chart_config['comparison_metrics'] ?? []);
                                            if (empty($metrics)) {
                                                $metrics = [
                                                    ['type' => '', 'value' => '', 'label' => ''],
                                                    ['type' => '', 'value' => '', 'label' => '']
                                                ];
                                            }
                                        @endphp
                                        
                                        @foreach($metrics as $index => $metric)
                                            <div class="row mb-2 metric-row" data-index="{{ $index }}">
                                                <div class="col-md-4">
                                                    <select name="chart_config[comparison_metrics][{{ $index }}][type]" class="form-select metric-type" onchange="updateMetricOptions(this, {{ $index }})">
                                                        <option value="">Select Type</option>
                                                        <option value="data_source" {{ ($metric['type'] ?? '') === 'data_source' ? 'selected' : '' }}>Existing Data Source</option>
                                                        <option value="status" {{ ($metric['type'] ?? '') === 'status' ? 'selected' : '' }}>Lead Status</option>
                                                        <option value="broker" {{ ($metric['type'] ?? '') === 'broker' ? 'selected' : '' }}>Channel Partner</option>
                                                        <option value="project" {{ ($metric['type'] ?? '') === 'project' ? 'selected' : '' }}>Project</option>
                                                        <option value="lead_source" {{ ($metric['type'] ?? '') === 'lead_source' ? 'selected' : '' }}>Lead Source</option>
                                                        <option value="is_direct_visit" {{ ($metric['type'] ?? '') === 'is_direct_visit' ? 'selected' : '' }}>Direct Visit</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <select name="chart_config[comparison_metrics][{{ $index }}][value]" class="form-select metric-value" id="metric-value-{{ $index }}">
                                                        <option value="">Select Value</option>
                                                        @if(isset($metric['type']) && $metric['type'] === 'data_source')
                                                            @php
                                                                $dataSources = [
                                                                    'total_leads', 'new_leads', 'follow_up_leads', 'visit_done_leads',
                                                                    'completed_leads', 'won_leads', 'lost_leads', 'total_brokers',
                                                                    'pending_brokers', 'verified_brokers', 'duplicate_leads'
                                                                ];
                                                            @endphp
                                                            @foreach($dataSources as $ds)
                                                                <option value="{{ $ds }}" {{ ($metric['value'] ?? '') === $ds ? 'selected' : '' }}>
                                                                    {{ ucwords(str_replace('_', ' ', $ds)) }}
                                                                </option>
                                                            @endforeach
                                                        @elseif(isset($metric['type']) && $metric['type'] === 'status')
                                                            @php
                                                                $statuses = ['new', 'in-progress', 'follow-up', 'negotiation', 'completed', 'won', 'lost'];
                                                            @endphp
                                                            @foreach($statuses as $status)
                                                                <option value="{{ $status }}" {{ ($metric['value'] ?? '') === $status ? 'selected' : '' }}>
                                                                    {{ ucfirst($status) }}
                                                                </option>
                                                            @endforeach
                                                        @elseif(isset($metric['type']) && $metric['type'] === 'broker')
                                                            @foreach(\App\Models\Broker::orderBy('company_name')->get() as $broker)
                                                                <option value="{{ $broker->id }}" {{ ($metric['value'] ?? '') == $broker->id ? 'selected' : '' }}>
                                                                    {{ $broker->company_name }}
                                                                </option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <input type="text" name="chart_config[comparison_metrics][{{ $index }}][label]" class="form-control" placeholder="Display Label" value="{{ $metric['label'] ?? '' }}">
                                                </div>
                                                <div class="col-md-1">
                                                    @if($index > 0)
                                                        <button type="button" class="btn btn-sm btn-danger" onclick="removeMetric({{ $index }})">×</button>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-sm btn-secondary mt-2" onclick="addMetric()" id="add-metric-btn">
                                        <i class="bi bi-plus"></i> Add Metric
                                    </button>
                                    <small class="text-muted d-block mt-1">Select 2-4 metrics to compare</small>
                                </div>
                                
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input type="checkbox" name="chart_config[show_percentage]" class="form-check-input" value="1" {{ (old('chart_config.show_percentage', $widget->chart_config['show_percentage'] ?? true)) ? 'checked' : '' }}>
                                        <label class="form-check-label">Show Percentage</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_enabled" id="is_enabled" value="1" 
                                           {{ old('is_enabled', $widget->is_enabled ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_enabled">
                                        <strong>Enabled</strong>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const widgetTypeSelect = document.querySelector('select[name="widget_type"]');
                                const cardConfigSection = document.getElementById('card_config_section');
                                const comparisonConfigSection = document.getElementById('comparison_config_section');
                                
                                function toggleConfigSections() {
                                    if (widgetTypeSelect) {
                                        if (widgetTypeSelect.value === 'card') {
                                            if (cardConfigSection) cardConfigSection.style.display = 'block';
                                            if (comparisonConfigSection) comparisonConfigSection.style.display = 'none';
                                        } else if (widgetTypeSelect.value === 'comparison') {
                                            if (cardConfigSection) cardConfigSection.style.display = 'none';
                                            if (comparisonConfigSection) comparisonConfigSection.style.display = 'block';
                                        } else {
                                            if (cardConfigSection) cardConfigSection.style.display = 'none';
                                            if (comparisonConfigSection) comparisonConfigSection.style.display = 'none';
                                        }
                                    }
                                }
                                
                                if (widgetTypeSelect) {
                                    widgetTypeSelect.addEventListener('change', toggleConfigSections);
                                    toggleConfigSections(); // Initialize on page load
                                }
                            });
                            
                            let metricCount = {{ count($metrics ?? [['type' => '', 'value' => '', 'label' => ''], ['type' => '', 'value' => '', 'label' => '']]) }};
                            const maxMetrics = 4;
                            
                            function addMetric() {
                                if (metricCount >= maxMetrics) {
                                    alert('Maximum 4 metrics allowed');
                                    return;
                                }
                                
                                const container = document.getElementById('comparison-metrics-container');
                                const newRow = document.createElement('div');
                                newRow.className = 'row mb-2 metric-row';
                                newRow.setAttribute('data-index', metricCount);
                                newRow.innerHTML = `
                                    <div class="col-md-4">
                                        <select name="chart_config[comparison_metrics][${metricCount}][type]" class="form-select metric-type" onchange="updateMetricOptions(this, ${metricCount})">
                                            <option value="">Select Type</option>
                                            <option value="data_source">Existing Data Source</option>
                                            <option value="status">Lead Status</option>
                                            <option value="broker">Channel Partner</option>
                                            <option value="project">Project</option>
                                            <option value="lead_source">Lead Source</option>
                                            <option value="is_direct_visit">Direct Visit</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <select name="chart_config[comparison_metrics][${metricCount}][value]" class="form-select metric-value" id="metric-value-${metricCount}">
                                            <option value="">Select Value</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="chart_config[comparison_metrics][${metricCount}][label]" class="form-control" placeholder="Display Label">
                                    </div>
                                    <div class="col-md-1">
                                        <button type="button" class="btn btn-sm btn-danger" onclick="removeMetric(${metricCount})">×</button>
                                    </div>
                                `;
                                container.appendChild(newRow);
                                metricCount++;
                                updateAddButton();
                            }
                            
                            function removeMetric(index) {
                                const row = document.querySelector(`.metric-row[data-index="${index}"]`);
                                if (row) {
                                    row.remove();
                                    metricCount--;
                                    updateAddButton();
                                }
                            }
                            
                            function updateMetricOptions(select, index) {
                                const type = select.value;
                                const valueSelect = document.getElementById(`metric-value-${index}`);
                                if (!valueSelect) return;
                                
                                valueSelect.innerHTML = '<option value="">Select Value</option>';
                                
                                if (type === 'data_source') {
                                    const dataSources = [
                                        ['total_leads', 'Total Leads'],
                                        ['new_leads', 'New Leads'],
                                        ['follow_up_leads', 'Follow-up Leads'],
                                        ['visit_done_leads', 'Visit Done Leads'],
                                        ['completed_leads', 'Completed Leads'],
                                        ['won_leads', 'Won Leads'],
                                        ['lost_leads', 'Lost Leads'],
                                        ['total_brokers', 'Total Channel Partners'],
                                        ['pending_brokers', 'Pending Channel Partners'],
                                        ['verified_brokers', 'Verified Channel Partners'],
                                        ['duplicate_leads', 'Duplicate Leads']
                                    ];
                                    dataSources.forEach(([value, label]) => {
                                        valueSelect.innerHTML += `<option value="${value}">${label}</option>`;
                                    });
                                } else if (type === 'status') {
                                    const statuses = ['new', 'in-progress', 'follow-up', 'negotiation', 'completed', 'won', 'lost'];
                                    statuses.forEach(status => {
                                        valueSelect.innerHTML += `<option value="${status}">${ucfirst(status)}</option>`;
                                    });
                                } else if (type === 'broker') {
                                    // Fetch brokers via AJAX
                                    fetch('/api/brokers')
                                        .then(r => r.json())
                                        .then(brokers => {
                                            brokers.forEach(broker => {
                                                valueSelect.innerHTML += `<option value="${broker.id}">${broker.company_name}</option>`;
                                            });
                                        })
                                        .catch(() => {
                                            // Fallback if API fails
                                            valueSelect.innerHTML += '<option value="">Load brokers...</option>';
                                        });
                                } else if (type === 'project') {
                                    valueSelect.innerHTML += '<option value="">Enter project name in label</option>';
                                } else if (type === 'lead_source') {
                                    const sources = ['website', 'referral', 'walk_in', 'social_media', 'other'];
                                    sources.forEach(source => {
                                        valueSelect.innerHTML += `<option value="${source}">${ucfirst(source.replace('_', ' '))}</option>`;
                                    });
                                } else if (type === 'is_direct_visit') {
                                    valueSelect.innerHTML += '<option value="1">Yes (Direct Visit)</option>';
                                    valueSelect.innerHTML += '<option value="0">No (Not Direct Visit)</option>';
                                }
                            }
                            
                            function updateAddButton() {
                                const btn = document.getElementById('add-metric-btn');
                                if (btn) {
                                    if (metricCount >= maxMetrics) {
                                        btn.disabled = true;
                                        btn.innerHTML = '<i class="bi bi-plus"></i> Maximum Reached (4)';
                                    } else {
                                        btn.disabled = false;
                                        btn.innerHTML = '<i class="bi bi-plus"></i> Add Metric';
                                    }
                                }
                            }
                            
                            function ucfirst(str) {
                                return str.charAt(0).toUpperCase() + str.slice(1);
                            }
                            
                            // Initialize add button state
                            updateAddButton();
                        </script>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.widgets.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> {{ $widget->id ? 'Update' : 'Create' }} Widget
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

