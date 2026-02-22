@extends('layouts.app')

@section('title', 'Activity Log Details - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="bi bi-info-circle me-2"></i>Activity Log Details
                    </h1>
                    <p class="text-muted mb-0">Detailed view of activity log entry</p>
                </div>
                <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Back to Logs
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- Main Details Card -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Log Details</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Date & Time:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $log->created_at->format('F d, Y h:i:s A') }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>User:</strong>
                        </div>
                        <div class="col-md-8">
                            @if($log->user)
                                {{ $log->user->name ?? $log->user->username }} 
                                <span class="badge bg-secondary">{{ ucfirst($log->user->role) }}</span>
                            @else
                                <span class="text-muted">System</span>
                            @endif
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Action Type:</strong>
                        </div>
                        <div class="col-md-8">
                            <span class="badge bg-primary">{{ ucwords(str_replace('_', ' ', $log->action_type)) }}</span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Description:</strong>
                        </div>
                        <div class="col-md-8">
                            {{ $log->description }}
                        </div>
                    </div>

                    @if($log->entity_type && $log->entity_id)
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Entity:</strong>
                        </div>
                        <div class="col-md-8">
                            <span class="badge bg-info">{{ $log->entity_type }}</span> 
                            #{{ $log->entity_id }}
                            @if($log->entity_name)
                                - <strong>{{ $log->entity_name }}</strong>
                            @endif
                        </div>
                    </div>
                    @endif

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Status:</strong>
                        </div>
                        <div class="col-md-8">
                            @if($log->status === 'success')
                                <span class="badge bg-success">Success</span>
                            @elseif($log->status === 'failed')
                                <span class="badge bg-danger">Failed</span>
                            @elseif($log->status === 'warning')
                                <span class="badge bg-warning text-dark">Warning</span>
                            @else
                                <span class="badge bg-info">Info</span>
                            @endif
                        </div>
                    </div>

                    @if($log->error_message)
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Error Message:</strong>
                        </div>
                        <div class="col-md-8">
                            <div class="alert alert-danger mb-0">{{ $log->error_message }}</div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Request Information -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Request Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>IP Address:</strong>
                        </div>
                        <div class="col-md-8">
                            <code>{{ $log->ip_address ?? 'N/A' }}</code>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>User Agent:</strong>
                        </div>
                        <div class="col-md-8">
                            <small class="text-muted">{{ $log->user_agent ?? 'N/A' }}</small>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Request URL:</strong>
                        </div>
                        <div class="col-md-8">
                            <small><code>{{ $log->request_url ?? 'N/A' }}</code></small>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Request Method:</strong>
                        </div>
                        <div class="col-md-8">
                            <span class="badge bg-secondary">{{ $log->request_method ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Old Values -->
            @if($log->old_values && count($log->old_values) > 0)
            <div class="card mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Old Values (Before Change)</h5>
                </div>
                <div class="card-body">
                    <pre class="bg-light p-3 rounded" style="max-height: 300px; overflow-y: auto;">{{ json_encode($log->old_values, JSON_PRETTY_PRINT) }}</pre>
                </div>
            </div>
            @endif

            <!-- New Values -->
            @if($log->new_values && count($log->new_values) > 0)
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">New Values (After Change)</h5>
                </div>
                <div class="card-body">
                    <pre class="bg-light p-3 rounded" style="max-height: 300px; overflow-y: auto;">{{ json_encode($log->new_values, JSON_PRETTY_PRINT) }}</pre>
                </div>
            </div>
            @endif

            <!-- Metadata -->
            @if($log->metadata && count($log->metadata) > 0)
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Additional Metadata</h5>
                </div>
                <div class="card-body">
                    <pre class="bg-light p-3 rounded" style="max-height: 300px; overflow-y: auto;">{{ json_encode($log->metadata, JSON_PRETTY_PRINT) }}</pre>
                </div>
            </div>
            @endif
        </div>

        <!-- Quick Actions Sidebar -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('admin.activity-logs.index', ['user_id' => $log->user_id]) }}" class="btn btn-outline-primary w-100 mb-2">
                        <i class="bi bi-person me-2"></i>View All Logs by This User
                    </a>
                    <a href="{{ route('admin.activity-logs.index', ['action_type' => $log->action_type]) }}" class="btn btn-outline-info w-100 mb-2">
                        <i class="bi bi-funnel me-2"></i>View Similar Actions
                    </a>
                    @if($log->entity_type && $log->entity_id)
                        <a href="{{ route('admin.activity-logs.index', ['entity_type' => $log->entity_type, 'entity_id' => $log->entity_id]) }}" class="btn btn-outline-success w-100 mb-2">
                            <i class="bi bi-diagram-3 me-2"></i>View All Logs for This Entity
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

