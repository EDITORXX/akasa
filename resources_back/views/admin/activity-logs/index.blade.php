@extends('layouts.app')

@section('title', 'Activity Logs - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="bi bi-clock-history me-2"></i>Activity Logs
                    </h1>
                    <p class="text-muted mb-0">Comprehensive system activity tracking and audit trail</p>
                </div>
                <div>
                    <button type="button" class="btn btn-info" onclick="refreshStats()">
                        <i class="bi bi-arrow-clockwise me-2"></i>Refresh Stats
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">Total Logs</h6>
                            <h3 class="mb-0" id="statTotalLogs">-</h3>
                        </div>
                        <i class="bi bi-list-ul fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">Today's Logs</h6>
                            <h3 class="mb-0" id="statTodayLogs">-</h3>
                        </div>
                        <i class="bi bi-calendar-day fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">Today's Logins</h6>
                            <h3 class="mb-0" id="statTodayLogins">-</h3>
                        </div>
                        <i class="bi bi-box-arrow-in-right fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0">Failed Logins</h6>
                            <h3 class="mb-0" id="statFailedLogins">-</h3>
                        </div>
                        <i class="bi bi-exclamation-triangle fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="bi bi-funnel me-2"></i>Filters
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.activity-logs.index') }}" id="filtersForm">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">User</label>
                        <select name="user_id" class="form-select">
                            <option value="">All Users</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name ?? $user->username }} ({{ ucfirst($user->role) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Action Type</label>
                        <select name="action_type" class="form-select">
                            <option value="">All Actions</option>
                            @foreach($actionTypes as $actionType)
                                <option value="{{ $actionType }}" {{ request('action_type') == $actionType ? 'selected' : '' }}>
                                    {{ ucwords(str_replace('_', ' ', $actionType)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Entity Type</label>
                        <select name="entity_type" class="form-select">
                            <option value="">All Entities</option>
                            @foreach($entityTypes as $entityType)
                                <option value="{{ $entityType }}" {{ request('entity_type') == $entityType ? 'selected' : '' }}>
                                    {{ $entityType }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="success" {{ request('status') == 'success' ? 'selected' : '' }}>Success</option>
                            <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                            <option value="warning" {{ request('status') == 'warning' ? 'selected' : '' }}>Warning</option>
                            <option value="info" {{ request('status') == 'info' ? 'selected' : '' }}>Info</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Date From</label>
                        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Date To</label>
                        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control" placeholder="Search in description..." value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Per Page</label>
                        <select name="per_page" class="form-select" onchange="document.getElementById('filtersForm').submit();">
                            <option value="50" {{ ($filters['per_page'] ?? 50) == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ ($filters['per_page'] ?? 50) == 100 ? 'selected' : '' }}>100</option>
                            <option value="200" {{ ($filters['per_page'] ?? 50) == 200 ? 'selected' : '' }}>200</option>
                            <option value="all" {{ isset($filters['per_page']) && $filters['per_page'] == 'all' ? 'selected' : '' }}>All</option>
                        </select>
                    </div>

                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="bi bi-search me-2"></i>Apply Filters
                        </button>
                        <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i>Clear Filters
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Activity Logs Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="bi bi-list-ul me-2"></i>Activity Logs
                <span class="badge bg-primary ms-2">{{ $logs->total() }} total</span>
            </h5>
        </div>
        <div class="card-body p-0">
            @if($logs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Date & Time</th>
                                <th>User</th>
                                <th>Action</th>
                                <th>Entity</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>IP Address</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($logs as $log)
                                <tr>
                                    <td>
                                        <small>
                                            {{ $log->created_at->format('M d, Y') }}<br>
                                            <span class="text-muted">{{ $log->created_at->format('H:i:s') }}</span>
                                        </small>
                                    </td>
                                    <td>
                                        @if($log->user)
                                            <strong>{{ $log->user->name ?? $log->user->username }}</strong><br>
                                            <small class="text-muted">{{ ucfirst($log->user->role) }}</small>
                                        @else
                                            <span class="text-muted">System</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ ucwords(str_replace('_', ' ', $log->action_type)) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($log->entity_type && $log->entity_id)
                                            <span class="badge bg-info">{{ $log->entity_type }}</span><br>
                                            <small class="text-muted">#{{ $log->entity_id }}</small>
                                            @if($log->entity_name)
                                                <br><small><strong>{{ $log->entity_name }}</strong></small>
                                            @endif
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small>{{ Str::limit($log->description, 80) }}</small>
                                    </td>
                                    <td>
                                        @if($log->status === 'success')
                                            <span class="badge bg-success">Success</span>
                                        @elseif($log->status === 'failed')
                                            <span class="badge bg-danger">Failed</span>
                                        @elseif($log->status === 'warning')
                                            <span class="badge bg-warning text-dark">Warning</span>
                                        @else
                                            <span class="badge bg-info">Info</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $log->ip_address ?? '-' }}</small>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.activity-logs.show', $log->id) }}" class="btn btn-sm btn-outline-primary" title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="card-footer">
                    {{ $logs->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-inbox fs-1 text-muted"></i>
                    <p class="text-muted mt-3">No activity logs found matching your filters.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function refreshStats() {
    fetch('{{ route("admin.activity-logs.statistics") }}')
        .then(response => response.json())
        .then(data => {
            document.getElementById('statTotalLogs').textContent = data.total_logs || 0;
            document.getElementById('statTodayLogs').textContent = data.today_logs || 0;
            document.getElementById('statTodayLogins').textContent = data.login_count || 0;
            document.getElementById('statFailedLogins').textContent = data.failed_logins || 0;
        })
        .catch(error => {
            console.error('Error fetching statistics:', error);
        });
}

// Load statistics on page load
document.addEventListener('DOMContentLoaded', function() {
    refreshStats();
});
</script>
@endsection

