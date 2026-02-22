@extends('layouts.app')

@section('title', 'Support Activity Logs - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="bi bi-clock-history me-2"></i>Support Activity Logs
                    </h1>
                    <p class="text-muted mb-0">Track all actions performed by support users</p>
                </div>
                <a href="{{ route('admin.support-access.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Back to Support Access
                </a>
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
            <form method="GET" action="{{ route('admin.support-access.activity-logs') }}" id="filtersForm">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Support User</label>
                        <select name="support_user_id" class="form-select">
                            <option value="">All Users</option>
                            @foreach($supportUsers as $user)
                                <option value="{{ $user->id }}" {{ request('support_user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name ?? $user->username }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Module</label>
                        <select name="module_name" class="form-select">
                            <option value="">All Modules</option>
                            @foreach($modules as $key => $label)
                                <option value="{{ $key }}" {{ request('module_name') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Action Type</label>
                        <select name="action_type" class="form-select">
                            <option value="">All Actions</option>
                            <option value="view" {{ request('action_type') == 'view' ? 'selected' : '' }}>View</option>
                            <option value="update" {{ request('action_type') == 'update' ? 'selected' : '' }}>Update</option>
                            <option value="create" {{ request('action_type') == 'create' ? 'selected' : '' }}>Create</option>
                            <option value="delete" {{ request('action_type') == 'delete' ? 'selected' : '' }}>Delete</option>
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
                        <label class="form-label">Per Page</label>
                        <select name="per_page" class="form-select" onchange="document.getElementById('filtersForm').submit();">
                            <option value="50" {{ ($filters['per_page'] ?? 50) == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ ($filters['per_page'] ?? 50) == 100 ? 'selected' : '' }}>100</option>
                            <option value="200" {{ ($filters['per_page'] ?? 50) == 200 ? 'selected' : '' }}>200</option>
                        </select>
                    </div>

                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="bi bi-search me-2"></i>Apply Filters
                        </button>
                        <a href="{{ route('admin.support-access.activity-logs') }}" class="btn btn-secondary">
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
                <i class="bi bi-list-ul me-2"></i>Support Activity Logs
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
                                <th>Support User</th>
                                <th>Module</th>
                                <th>Action</th>
                                <th>Description</th>
                                <th>Status</th>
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
                                        @if($log->supportUser)
                                            <strong>{{ $log->supportUser->name ?? $log->supportUser->username }}</strong>
                                        @else
                                            <span class="text-muted">Unknown</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-info">
                                            {{ ucwords(str_replace('_', ' ', $log->module_name)) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ ucfirst($log->action_type) }}
                                        </span>
                                    </td>
                                    <td>
                                        <small>{{ Str::limit($log->description, 80) }}</small>
                                    </td>
                                    <td>
                                        @if($log->status === 'success')
                                            <span class="badge bg-success">Success</span>
                                        @elseif($log->status === 'failed')
                                            <span class="badge bg-danger">Failed</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Blocked</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-primary" 
                                                onclick="showLogDetails({{ $log->id }})" title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </button>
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

<!-- Log Details Modal -->
<div class="modal fade" id="logDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Support Activity Log Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="logDetailsContent">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showLogDetails(logId) {
    // TODO: Implement log details view
    alert('Log details feature coming soon. Log ID: ' + logId);
}
</script>
@endsection

