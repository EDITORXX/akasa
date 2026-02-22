@extends('layouts.app')

@section('title', 'Support Access Configuration - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="bi bi-shield-lock me-2"></i> Technical Support Access
                    </h1>
                    <p class="text-muted mb-0">Manage time-bound technical support access</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Alert -->
    @if($config->is_enabled && $config->isActive())
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Support Access Active:</strong> 
            Valid from <strong>{{ $config->start_date->format('F d, Y') }}</strong> 
            to <strong>{{ $config->end_date->format('F d, Y') }}</strong>
            @if($config->getRemainingDays() !== null)
                - <strong>{{ $config->getRemainingDays() }} days remaining</strong>
            @endif
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @elseif($config->status === 'expired')
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>Support Access Expired:</strong> 
            Access expired on <strong>{{ $config->end_date->format('F d, Y') }}</strong> and was auto-disabled.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @else
        <div class="alert alert-secondary" role="alert">
            <i class="bi bi-shield-x me-2"></i>
            <strong>Support Access Disabled:</strong> No active support access period configured.
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <!-- Support Access Configuration Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-gear me-2"></i> Support Access Configuration
                    </h5>
                </div>
                <div class="card-body">
                    @if(!$config->is_enabled || !$config->isActive())
                        <!-- Enable Form -->
                        <form method="POST" action="{{ route('admin.support-access.enable') }}" id="enableForm">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Start Date <span class="text-danger">*</span></label>
                                <input type="date" name="start_date" class="form-control" 
                                       value="{{ old('start_date', now()->toDateString()) }}" 
                                       min="{{ now()->toDateString() }}" required>
                                <small class="form-text text-muted">Support access will be active from this date</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">End Date <span class="text-danger">*</span></label>
                                <input type="date" name="end_date" class="form-control" 
                                       value="{{ old('end_date') }}" 
                                       min="{{ now()->addDay()->toDateString() }}" required>
                                <small class="form-text text-muted">Support access will automatically expire on this date</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Allowed Modules <span class="text-danger">*</span></label>
                                <small class="form-text text-muted d-block mb-2">Select which settings modules support users can access</small>
                                
                                @php
                                    $availableModules = [
                                        'system_settings' => 'System Settings (Lock-in, Duplicate Window, Feature Flags)',
                                        'notification_settings' => 'Notification Settings (Duplicate Recipients, Email Templates)',
                                        'user_settings' => 'User Settings (User-wise visibility configuration)',
                                        'lockin_settings' => 'Lock-In Configuration',
                                        'duplicate_notification_settings' => 'Duplicate Notification Settings',
                                        'color_settings' => 'Color Settings',
                                    ];
                                @endphp

                                @foreach($availableModules as $moduleKey => $moduleLabel)
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" 
                                               name="allowed_modules[]" 
                                               value="{{ $moduleKey }}" 
                                               id="module_{{ $moduleKey }}"
                                               {{ in_array($moduleKey, old('allowed_modules', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="module_{{ $moduleKey }}">
                                            {{ $moduleLabel }}
                                        </label>
                                    </div>
                                @endforeach
                                @error('allowed_modules')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Notes (Optional)</label>
                                <textarea name="notes" class="form-control" rows="3" 
                                          placeholder="Add notes about this support access period...">{{ old('notes') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-shield-check me-2"></i> Enable Support Access
                            </button>
                        </form>
                    @else
                        <!-- Current Configuration Display -->
                        <div class="mb-3">
                            <strong>Start Date:</strong> {{ $config->start_date->format('F d, Y') }}
                        </div>
                        <div class="mb-3">
                            <strong>End Date:</strong> {{ $config->end_date->format('F d, Y') }}
                        </div>
                        <div class="mb-3">
                            <strong>Remaining Days:</strong> 
                            <span class="badge bg-{{ $config->getRemainingDays() > 3 ? 'success' : ($config->getRemainingDays() > 0 ? 'warning' : 'danger') }}">
                                {{ $config->getRemainingDays() ?? 'N/A' }} days
                            </span>
                        </div>
                        <div class="mb-3">
                            <strong>Allowed Modules:</strong>
                            <ul class="list-unstyled mt-2">
                                @foreach($config->allowed_modules ?? [] as $module)
                                    <li><i class="bi bi-check-circle text-success me-2"></i>{{ $availableModules[$module] ?? $module }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @if($config->notes)
                            <div class="mb-3">
                                <strong>Notes:</strong>
                                <p class="text-muted">{{ $config->notes }}</p>
                            </div>
                        @endif

                        <!-- Disable Form -->
                        <form method="POST" action="{{ route('admin.support-access.disable') }}" id="disableForm" class="mt-4">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Disable Reason (Optional)</label>
                                <textarea name="reason" class="form-control" rows="2" 
                                          placeholder="Enter reason for disabling support access..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to disable support access? All support users will be logged out.')">
                                <i class="bi bi-shield-x me-2"></i> Disable Support Access
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <!-- Information Sidebar -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle me-2"></i> Information
                    </h5>
                </div>
                <div class="card-body">
                    <h6 class="mb-3">How It Works:</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            Enable support access with a time period
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            Select which settings modules are accessible
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            Access automatically expires on end date
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check-circle text-success me-2"></i>
                            All support actions are logged
                        </li>
                    </ul>

                    <hr>

                    <h6 class="mb-3">Security:</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="bi bi-shield-check text-primary me-2"></i>
                            Support users cannot access Leads, Bookings, or Reports
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-shield-check text-primary me-2"></i>
                            Only allowed settings modules are visible
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-shield-check text-primary me-2"></i>
                            All actions are logged for audit
                        </li>
                    </ul>

                    <hr>

                    <div class="d-grid">
                        <a href="{{ route('admin.support-access.activity-logs') }}" class="btn btn-outline-primary">
                            <i class="bi bi-clock-history me-2"></i> View Activity Logs
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

