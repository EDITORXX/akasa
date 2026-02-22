@extends('layouts.app')

@section('title', 'Broker Profile')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h3 mb-0">{{ $broker->company_name }}</h1>
                <p class="text-muted mb-0">Broker ID: {{ $broker->id }}</p>
            </div>
            <div>
                @php
                    $canEdit = auth()->user()->isAdmin() || 
                               (auth()->user()->isBroker() && 
                                $broker->user_id === auth()->id() && 
                                $broker->verification_status === 'verified' &&
                                \App\Models\GeneralSetting::getValue('broker_profile_editing_enabled', '0') === '1');
                @endphp
                @if($canEdit)
                    <a href="{{ route('brokers.edit', $broker->id) }}" class="btn btn-primary">
                        <i class="bi bi-pencil"></i> Edit Profile
                    </a>
                @endif
                {{-- Manage Team button hidden as per requirements --}}
                {{-- @if(auth()->user()->isBroker() && $broker->user_id === auth()->id() && $broker->registration_type === 'firm')
                    <a href="{{ route('brokers.employees.index', $broker->id) }}" class="btn btn-success">
                        <i class="bi bi-people"></i> Manage Team
                    </a>
                @endif --}}
                <a href="{{ route('brokers.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    <!-- Status Badges -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-3 align-items-center">
                        <div>
                            <strong>Verification Status:</strong>
                            @if($broker->verification_status === 'pending')
                                <span class="badge bg-warning fs-6">Pending</span>
                            @elseif($broker->verification_status === 'verified')
                                <span class="badge bg-success fs-6">Verified</span>
                            @else
                                <span class="badge bg-danger fs-6">Rejected</span>
                            @endif
                        </div>
                        <div>
                            <strong>Account Status:</strong>
                            @if($broker->status === 'active')
                                <span class="badge bg-success fs-6">Active</span>
                            @elseif($broker->status === 'inactive')
                                <span class="badge bg-secondary fs-6">Inactive</span>
                            @else
                                <span class="badge bg-danger fs-6">Suspended</span>
                            @endif
                        </div>
                        <div>
                            <strong>Registration Type:</strong>
                            <span class="badge bg-info fs-6">{{ ucfirst($broker->registration_type) }}</span>
                        </div>
                        @if($broker->user)
                            <div>
                                <strong>Login Access:</strong>
                                <span class="badge bg-success fs-6">Active</span>
                            </div>
                        @else
                            <div>
                                <strong>Login Access:</strong>
                                <span class="badge bg-secondary fs-6">Not Created</span>
                            </div>
                        @endif
                        @if($broker->assignedManager)
                            <div>
                                <strong>Assigned Manager:</strong>
                                <span class="badge bg-primary fs-6">{{ $broker->assignedManager->username }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Left Column: Broker Information -->
        <div class="col-md-8">
            <!-- Basic Information -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-info-circle"></i> Basic Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>{{ $broker->registration_type === 'individual' ? 'Name' : 'Company/Firm Name' }}:</strong>
                            <p class="mb-0">{{ $broker->company_name }}</p>
                        </div>
                        @if($broker->registration_type === 'firm')
                            <div class="col-md-6">
                                <strong>Owner Name:</strong>
                                <p class="mb-0">{{ $broker->owner_name ?? 'N/A' }}</p>
                            </div>
                        @else
                            <div class="col-md-6">
                                <strong>Owner Name:</strong>
                                <p class="mb-0">{{ $broker->company_name }}</p>
                            </div>
                        @endif
                    </div>
                    
                    @if($broker->registration_type === 'individual')
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Aadhar Number:</strong>
                                <p class="mb-0">{{ $broker->aadhar_number ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-6">
                                <strong>PAN Number:</strong>
                                <p class="mb-0">{{ $broker->pan_number ?? 'N/A' }}</p>
                            </div>
                        </div>
                        @if($broker->photo)
                            <div class="mb-3">
                                <strong>Photo:</strong>
                                <br>
                                <img src="{{ asset($broker->photo) }}" alt="Photo" style="max-width: 200px; max-height: 200px; border-radius: 8px;">
                            </div>
                        @endif
                    @endif

                    <div class="mb-3">
                        <strong>Work Address:</strong>
                        <p class="mb-0">{{ $broker->address }}</p>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Contact Number:</strong>
                            <p class="mb-0">{{ $broker->contact_number }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Alternate Number:</strong>
                            <p class="mb-0">{{ $broker->alternate_number ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Email:</strong>
                            <p class="mb-0">{{ $broker->email ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>Created:</strong>
                            <p class="mb-0">{{ $broker->created_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>

                    @if($broker->verified_at)
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Verified At:</strong>
                                <p class="mb-0">{{ $broker->verified_at->format('M d, Y H:i') }}</p>
                            </div>
                            @if($broker->verifiedBy)
                                <div class="col-md-6">
                                    <strong>Verified By:</strong>
                                    <p class="mb-0">{{ $broker->verifiedBy->username }}</p>
                                </div>
                            @endif
                        </div>
                    @endif

                    @if($broker->last_activity_at)
                        <div class="mb-3">
                            <strong>Last Activity:</strong>
                            <p class="mb-0">{{ $broker->last_activity_at->format('M d, Y H:i') }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Financial & Legal Information -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-bank"></i> Financial & Legal Information</h5>
                </div>
                <div class="card-body">
                    @if($broker->account_details)
                        <div class="mb-3">
                            <strong>Account Details:</strong>
                            <p class="mb-0">{{ $broker->account_details }}</p>
                        </div>
                    @endif

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>GST Number:</strong>
                            <p class="mb-0">{{ $broker->gst ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <strong>RERA Registration:</strong>
                            <p class="mb-0">{{ $broker->rera_reg_no ?? 'N/A' }}</p>
                        </div>
                    </div>

                    @if($broker->documents_path)
                        <div class="mb-3">
                            <strong>Documents:</strong>
                            <br>
                            <a href="{{ asset($broker->documents_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-file-earmark"></i> View Document
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Login Account Information -->
            @if($broker->user)
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-person-circle"></i> Login Account</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <strong>Username:</strong>
                            <p class="mb-0">{{ $broker->user->username }}</p>
                        </div>
                        <div class="col-md-4">
                            <strong>Phone Number:</strong>
                            <p class="mb-0">{{ $broker->user->phone_number }}</p>
                        </div>
                        <div class="col-md-4">
                            <strong>Account Status:</strong>
                            <p class="mb-0">
                                @if($broker->user->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Manager Assignment (Firm and Individual, Admin only) -->
            @if(auth()->user()->isAdmin() && ($broker->registration_type === 'firm' || $broker->registration_type === 'individual'))
            <div class="card mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-person-badge"></i> Manager Assignment</h5>
                </div>
                <div class="card-body">
                    @if($broker->assignedManager)
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>Assigned Manager:</strong>
                                <p class="mb-0">{{ $broker->assignedManager->username }}</p>
                            </div>
                            <form action="{{ route('brokers.remove-manager', $broker->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Remove manager assignment?')">
                                    <i class="bi bi-x-circle"></i> Remove Manager
                                </button>
                            </form>
                        </div>
                    @else
                        <form action="{{ route('brokers.assign-manager', $broker->id) }}" method="POST" class="row g-3">
                            @csrf
                            <div class="col-md-8">
                                <select name="manager_id" class="form-select" required>
                                    <option value="">Select Manager</option>
                                    @foreach($managers as $manager)
                                        <option value="{{ $manager->id }}">{{ $manager->username }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-plus-circle"></i> Assign Manager
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
            @endif

            <!-- Admin Actions -->
            @if(auth()->user()->isAdmin())
            <div class="card mb-4">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="bi bi-gear"></i> Admin Actions</h5>
                </div>
                <div class="card-body">
                    @if($broker->verification_status === 'pending')
                        <div class="d-flex gap-2 mb-3">
                            <form action="{{ route('brokers.verify', $broker->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success" onclick="return confirm('Approve this broker?')">
                                    <i class="bi bi-check-circle"></i> Approve Broker
                                </button>
                            </form>
                            <form action="{{ route('brokers.reject', $broker->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Reject this broker?')">
                                    <i class="bi bi-x-circle"></i> Reject Broker
                                </button>
                            </form>
                        </div>
                    @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <form action="{{ route('brokers.status', $broker->id) }}" method="POST">
                                @csrf
                                <label class="form-label"><strong>Change Status:</strong></label>
                                <div class="input-group">
                                    <select name="status" class="form-select">
                                        <option value="active" {{ $broker->status === 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ $broker->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        <option value="suspended" {{ $broker->status === 'suspended' ? 'selected' : '' }}>Suspended</option>
                                    </select>
                                    <button type="submit" class="btn btn-primary">Update Status</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Right Column: Statistics & Summary -->
        <div class="col-md-4">
            <!-- Statistics Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Customers:</span>
                            <strong>{{ $stats['total_customers'] ?? 0 }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Active Customers:</span>
                            <strong class="text-success">{{ $stats['active_customers'] ?? 0 }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Expired Customers:</span>
                            <strong class="text-danger">{{ $stats['expired_customers'] ?? 0 }}</strong>
                        </div>
                        @if($broker->registration_type === 'firm')
                            <div class="d-flex justify-content-between mb-2">
                                <span>Total Employees:</span>
                                <strong>{{ $stats['total_employees'] ?? 0 }}</strong>
                            </div>
                        @endif
                    </div>

                    @if(isset($stats['status_breakdown']) && count($stats['status_breakdown']) > 0)
                        <hr>
                        <h6>Status Breakdown:</h6>
                        @foreach($stats['status_breakdown'] as $status => $count)
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-capitalize">{{ $status }}:</span>
                                <strong>{{ $count }}</strong>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            <!-- Employees Card (Only for Firm) -->
            @if($broker->registration_type === 'firm')
            <div class="card mb-4">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-people"></i> Employees ({{ $broker->employees->count() }})</h5>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('brokers.employees.index', $broker->id) }}" class="btn btn-sm btn-light">
                            <i class="bi bi-plus-circle"></i> Manage
                        </a>
                    @endif
                    {{-- Broker team management hidden as per requirements --}}
                </div>
                <div class="card-body">
                    @if($broker->employees->count() > 0)
                        <div class="list-group">
                            @foreach($broker->employees->take(5) as $employee)
                                <a href="{{ route('brokers.employees.show', [$broker->id, $employee->id]) }}" class="list-group-item list-group-item-action">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <strong>{{ $employee->employee_name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $employee->employee_number }}</small>
                                        </div>
                                        <span class="badge bg-{{ $employee->status === 'active' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($employee->status) }}
                                        </span>
                                    </div>
                                </a>
                            @endforeach
                            @if($broker->employees->count() > 5)
                                <div class="list-group-item text-center">
                                    @if(auth()->user()->isAdmin())
                                        <a href="{{ route('brokers.employees.index', $broker->id) }}" class="text-decoration-none">
                                            <small>+{{ $broker->employees->count() - 5 }} more employees</small>
                                        </a>
                                    @else
                                        <small>+{{ $broker->employees->count() - 5 }} more employees</small>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @else
                        <p class="text-muted text-center mb-0">No employees added yet.</p>
                        @if(auth()->user()->isAdmin() || (auth()->user()->isBroker() && $broker->user_id === auth()->id()))
                            <div class="text-center mt-3">
                                <a href="{{ route('brokers.employees.create', $broker->id) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-plus-circle"></i> Add First Employee
                                </a>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
            @endif

            <!-- Recent Leads -->
            @if($broker->customers->count() > 0)
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-list-ul"></i> Recent Leads</h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        @foreach($broker->customers->take(5) as $customer)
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
                    @if($broker->customers->count() > 5)
                        <div class="text-center mt-3">
                            <a href="{{ route('leads.index', ['broker_id' => $broker->id]) }}" class="btn btn-sm btn-outline-primary">
                                View All Leads
                            </a>
                        </div>
                    @endif
                </div>
            </div>
            @endif

            @if(auth()->user()->isAdmin())
            <!-- Lock-In Configuration Section -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-lock"></i> Lock-In Period Configuration</h5>
                </div>
                <div class="card-body">
                    @php
                        $lockInService = app(\App\Services\LockInConfigurationService::class);
                        $brokerLockInConfig = $lockInService->getBrokerConfiguration($broker->id);
                        $globalLockInConfig = $lockInService->getGlobalConfiguration();
                    @endphp
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Current Lock-In Period:</strong></p>
                            @if($brokerLockInConfig->is_active && $brokerLockInConfig->level === 'broker')
                                <p class="text-success">
                                    <strong>{{ $brokerLockInConfig->lock_duration_days }} days</strong> (Broker-Specific)
                                </p>
                                <small class="text-muted">
                                    Start Trigger: {{ ucfirst(str_replace('_', ' ', $brokerLockInConfig->start_trigger)) }}
                                </small>
                            @else
                                <p class="text-info">
                                    <strong>{{ $globalLockInConfig->lock_duration_days }} days</strong> (Global Setting)
                                </p>
                                <small class="text-muted">
                                    Start Trigger: {{ ucfirst(str_replace('_', ' ', $globalLockInConfig->start_trigger)) }}
                                </small>
                            @endif
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="{{ route('lockin.broker.show', $broker->id) }}" class="btn btn-primary">
                                <i class="bi bi-gear"></i> Configure Lock-In Period
                            </a>
                        </div>
                    </div>
                    <div class="alert alert-warning mt-3 mb-0">
                        <i class="bi bi-exclamation-triangle"></i> 
                        <strong>Note:</strong> Only Admin can set lock-in periods. 
                        Brokers cannot modify their own lock-in settings.
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
@endpush
@endsection
