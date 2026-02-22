@extends('layouts.app')

@section('title', 'Duplicate Notification Settings')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">Duplicate Notification Configuration</h1>
            <p class="text-muted">Configure who receives notifications when duplicate leads are detected within the lock-in period</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.duplicate-notification-settings.update') }}">
                @csrf

                <!-- Enable/Disable Notifications -->
                <div class="mb-4">
                    <h5 class="mb-3">Basic Settings</h5>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="notifications_enabled" id="notifications_enabled" 
                               value="1" {{ old('notifications_enabled', $config->notifications_enabled) ? 'checked' : '' }}>
                        <label class="form-check-label" for="notifications_enabled">
                            <strong>Enable Duplicate Notifications</strong>
                        </label>
                        <small class="form-text text-muted d-block mt-1">
                            When enabled, configured recipients will receive notifications when duplicate leads are detected within the lock-in period.
                        </small>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Notification Recipients by Role -->
                <div class="mb-4">
                    <h5 class="mb-3">Select Notification Recipients by Role</h5>
                    <p class="text-muted mb-3">All users with the selected roles will automatically receive duplicate notifications.</p>
                    
                    <div class="row">
                        @foreach($availableRoles as $role)
                            <div class="col-md-6 col-lg-3 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="recipient_roles[]" 
                                           id="role_{{ $role }}" value="{{ $role }}"
                                           {{ in_array($role, old('recipient_roles', $config->recipient_roles ?? [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="role_{{ $role }}">
                                        <strong>{{ ucfirst($role) }}</strong>
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <hr class="my-4">

                <!-- Select Specific Users -->
                <div class="mb-4">
                    <h5 class="mb-3">Select Specific Users (Optional)</h5>
                    <p class="text-muted mb-3">Add exceptions or specific people who should also receive duplicate notifications.</p>
                    
                    <select class="form-select" name="recipient_user_ids[]" id="recipient_user_ids" multiple size="8">
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" 
                                    {{ in_array($user->id, old('recipient_user_ids', $config->recipient_user_ids ?? [])) ? 'selected' : '' }}>
                                {{ $user->name ?? $user->username }} ({{ ucfirst($user->role) }}){{ $user->email ? ' - ' . $user->email : '' }}
                            </option>
                        @endforeach
                    </select>
                    <small class="form-text text-muted mt-2">
                        Hold Ctrl (Windows) or Cmd (Mac) to select multiple users.
                    </small>
                </div>

                <hr class="my-4">

                <!-- Notification Channels -->
                <div class="mb-4">
                    <h5 class="mb-3">Notification Channels</h5>
                    <p class="text-muted mb-3">Choose how notifications are sent to recipients.</p>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" name="in_app_enabled" id="in_app_enabled" 
                                       value="1" {{ old('in_app_enabled', $config->in_app_enabled) ? 'checked' : '' }}>
                                <label class="form-check-label" for="in_app_enabled">
                                    <strong>In-App Notifications</strong>
                                </label>
                                <small class="form-text text-muted d-block mt-1">
                                    Recipients will see notifications in their dashboard.
                                </small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" name="email_enabled" id="email_enabled" 
                                       value="1" {{ old('email_enabled', $config->email_enabled) ? 'checked' : '' }}>
                                <label class="form-check-label" for="email_enabled">
                                    <strong>Email Notifications</strong>
                                </label>
                                <small class="form-text text-muted d-block mt-1">
                                    Recipients will receive email notifications (requires email address).
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Information Box -->
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Note:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Duplicate notifications are sent when a broker or individual submits a visit/form for a customer already under an active lock-in period.</li>
                        <li>The broker submitting the duplicate will <strong>not</strong> see any warning or rejection - the submission is accepted silently.</li>
                        <li>Only the recipients configured above will receive notifications about the duplicate.</li>
                        <li>All duplicate attempts are logged in the lead timeline for audit purposes.</li>
                        <li>Changes to settings take effect immediately - no restart required.</li>
                    </ul>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('dashboard.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-2"></i>Save & Apply Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

