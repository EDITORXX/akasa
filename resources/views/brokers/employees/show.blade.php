@extends('layouts.app')

@section('title', 'Employee Details')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h3 mb-0">{{ $employee->employee_name }}</h1>
                <p class="text-muted mb-0">Employee ID: {{ $employee->id }}</p>
            </div>
            <a href="{{ route('brokers.employees.index', $broker->id) }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Team
            </a>
        </div>
    </div>

    <!-- Status Badge -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-3 align-items-center">
                        <div>
                            <strong>Status:</strong>
                            @if($employee->status === 'active')
                                <span class="badge bg-success fs-6">Active</span>
                            @elseif($employee->status === 'inactive')
                                <span class="badge bg-secondary fs-6">Inactive</span>
                            @else
                                <span class="badge bg-danger fs-6">Suspended</span>
                            @endif
                        </div>
                        @if($employee->user)
                            <div>
                                <strong>Login Access:</strong>
                                <span class="badge bg-success fs-6">Active</span>
                            </div>
                        @endif
                        @if($employee->last_login_at)
                            <div>
                                <strong>Last Login:</strong>
                                <span>{{ $employee->last_login_at->format('M d, Y H:i') }}</span>
                            </div>
                        @endif
                        @if($employee->account_locked_until && $employee->account_locked_until->isFuture())
                            <div>
                                <strong>Account Locked Until:</strong>
                                <span class="badge bg-warning">{{ $employee->account_locked_until->format('M d, Y H:i') }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Left Column: Employee Information -->
        <div class="col-md-8">
            <!-- Basic Information -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-person-circle"></i> Basic Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Employee Name:</strong>
                            <p class="mb-0">{{ $employee->employee_name }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Mobile Number:</strong>
                            <p class="mb-0">{{ $employee->employee_number }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Email:</strong>
                            <p class="mb-0">{{ $employee->email ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Created:</strong>
                            <p class="mb-0">{{ $employee->created_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>

                    @if($employee->notes)
                        <div class="mb-3">
                            <strong>Notes:</strong>
                            <p class="mb-0">{{ $employee->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Login Information -->
            @if($employee->user)
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-key"></i> Login Account</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Username:</strong>
                            <p class="mb-0">{{ $employee->user->username }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Phone Number:</strong>
                            <p class="mb-0">{{ $employee->user->phone_number }}</p>
                        </div>
                    </div>
                    @if($employee->pin_reset_at)
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <strong>PIN Last Reset:</strong>
                                <p class="mb-0">{{ $employee->pin_reset_at->format('M d, Y H:i') }}</p>
                            </div>
                            @if($employee->pinResetBy)
                                <div class="col-md-6">
                                    <strong>Reset By:</strong>
                                    <p class="mb-0">{{ $employee->pinResetBy->username }}</p>
                                </div>
                            @endif
                        </div>
                    @endif
                    @if($employee->failed_login_attempts > 0)
                        <div class="alert alert-warning mt-3">
                            <strong>Failed Login Attempts:</strong> {{ $employee->failed_login_attempts }}
                        </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Permissions -->
            @if($employee->permissions)
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-shield-check"></i> Permissions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($employee->permissions as $permission => $allowed)
                            <div class="col-md-6 mb-2">
                                <i class="bi bi-{{ $allowed ? 'check-circle text-success' : 'x-circle text-danger' }}"></i>
                                <strong>{{ ucwords(str_replace('_', ' ', $permission)) }}:</strong>
                                <span class="badge bg-{{ $allowed ? 'success' : 'danger' }}">
                                    {{ $allowed ? 'Allowed' : 'Denied' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Admin Actions -->
            <div class="card mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-gear"></i> Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-warning" onclick="showResetPinModal()">
                            <i class="bi bi-key"></i> Reset PIN
                        </button>
                        
                        @if($employee->status === 'active')
                            <form action="{{ route('brokers.employees.deactivate', [$broker->id, $employee->id]) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Deactivate this employee?')">
                                    <i class="bi bi-x-circle"></i> Deactivate
                                </button>
                            </form>
                        @else
                            <form action="{{ route('brokers.employees.activate', [$broker->id, $employee->id]) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle"></i> Activate
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Statistics & Leads -->
        <div class="col-md-4">
            <!-- Statistics Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Leads:</span>
                            <strong>{{ $employee->customers->count() }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Active Leads:</span>
                            <strong class="text-success">{{ $employee->customers->where('is_expired', false)->count() }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Expired Leads:</span>
                            <strong class="text-danger">{{ $employee->customers->where('is_expired', true)->count() }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Leads -->
            @if($employee->customers->count() > 0)
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-list-ul"></i> Recent Leads</h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        @foreach($employee->customers->take(5) as $customer)
                            <a href="{{ route('leads.show', $customer->id) }}" class="list-group-item list-group-item-action">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <strong>{{ $customer->client_name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $customer->client_contact_number }}</small>
                                    </div>
                                    <span class="badge bg-{{ $customer->status === 'new' ? 'info' : ($customer->status === 'completed' ? 'success' : 'warning') }}">
                                        {{ ucfirst($customer->status) }}
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                    @if($employee->customers->count() > 5)
                        <div class="text-center mt-3">
                            <a href="{{ route('leads.index', ['employee_id' => $employee->id]) }}" class="btn btn-sm btn-outline-primary">
                                View All Leads
                            </a>
                        </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Reset PIN Modal -->
<div class="modal fade" id="resetPinModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reset PIN</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('brokers.employees.reset-pin', [$broker->id, $employee->id]) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Reset PIN for <strong>{{ $employee->employee_name }}</strong>?</p>
                    <div class="mb-3">
                        <label class="form-label">New PIN (leave empty for auto-generate)</label>
                        <input type="text" name="new_pin" class="form-control" placeholder="4-10 characters" minlength="4" maxlength="10">
                        <small class="form-text text-muted">If empty, system will generate a secure PIN</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Reset PIN</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function showResetPinModal() {
    new bootstrap.Modal(document.getElementById('resetPinModal')).show();
}
</script>
@endpush

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
@endpush
@endsection
