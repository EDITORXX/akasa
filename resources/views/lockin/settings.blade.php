@extends('layouts.app')

@section('title', 'Lock-In Settings')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">Lead Lock-In Configuration</h1>
            <p class="text-muted">Configure global lock-in settings for lead protection</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('lockin.settings.update') }}">
                @csrf

                <h5 class="mb-3">Basic Settings</h5>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Lock Duration (Days) <span class="text-danger">*</span></label>
                        <input type="number" 
                               name="lock_duration_days" 
                               class="form-control @error('lock_duration_days') is-invalid @enderror" 
                               value="{{ old('lock_duration_days', $config->lock_duration_days) }}" 
                               min="0" 
                               max="365" 
                               required>
                        <small class="form-text text-muted">Number of days a lead is protected (0 = no lock)</small>
                        @error('lock_duration_days')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Start Trigger <span class="text-danger">*</span></label>
                        <select name="start_trigger" class="form-select @error('start_trigger') is-invalid @enderror" required>
                            <option value="creation" {{ old('start_trigger', $config->start_trigger) === 'creation' ? 'selected' : '' }}>On Lead Creation</option>
                            <option value="first_contact" {{ old('start_trigger', $config->start_trigger) === 'first_contact' ? 'selected' : '' }}>On First Contact</option>
                            <option value="booking" {{ old('start_trigger', $config->start_trigger) === 'booking' ? 'selected' : '' }}>On Booking Confirmation</option>
                        </select>
                        <small class="form-text text-muted">When the lock-in period starts</small>
                        @error('start_trigger')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> <strong>Note:</strong> Only Admin can configure lock-in periods. 
                    Channel Partners and Associates cannot set their own lock-in periods. 
                    You can set a global lock-in period (applies to all) or configure individual broker lock-in periods.
                </div>

                <hr class="my-4">

                <h5 class="mb-3">Notification Settings</h5>
                <div class="row mb-4">
                    <div class="col-md-12">
                        <label class="form-label">Reminder Lead Times (Days Before Expiry)</label>
                        <div class="input-group">
                            <input type="number" name="notification_lead_times[]" class="form-control" placeholder="7" value="{{ old('notification_lead_times.0', ($config->notification_lead_times ?? [7, 3, 1])[0] ?? 7) }}" min="0" max="30">
                            <input type="number" name="notification_lead_times[]" class="form-control" placeholder="3" value="{{ old('notification_lead_times.1', ($config->notification_lead_times ?? [7, 3, 1])[1] ?? 3) }}" min="0" max="30">
                            <input type="number" name="notification_lead_times[]" class="form-control" placeholder="1" value="{{ old('notification_lead_times.2', ($config->notification_lead_times ?? [7, 3, 1])[2] ?? 1) }}" min="0" max="30">
                        </div>
                        <small class="form-text text-muted">Send reminders X days before lock expiry (e.g., 7, 3, 1)</small>
                    </div>
                </div>

                <hr class="my-4">

                <h5 class="mb-3">Force Unlock Permissions</h5>
                <div class="row mb-4">
                    <div class="col-md-12">
                        <label class="form-label">Roles Allowed to Force Unlock</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="allowed_override_roles[]" id="role_admin" value="admin" {{ in_array('admin', old('allowed_override_roles', $config->allowed_override_roles ?? ['admin'])) ? 'checked' : '' }}>
                            <label class="form-check-label" for="role_admin">Admin</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="allowed_override_roles[]" id="role_manager" value="manager" {{ in_array('manager', old('allowed_override_roles', $config->allowed_override_roles ?? ['admin'])) ? 'checked' : '' }}>
                            <label class="form-check-label" for="role_manager">Manager</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="allowed_override_roles[]" id="role_crm" value="crm" {{ in_array('crm', old('allowed_override_roles', $config->allowed_override_roles ?? ['admin'])) ? 'checked' : '' }}>
                            <label class="form-check-label" for="role_crm">CRM</label>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <h5 class="mb-3">Merge Behavior</h5>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label">When Merging Locked Leads</label>
                        <select name="merge_behavior" class="form-select" required>
                            <option value="prefer_longer" {{ old('merge_behavior', $config->merge_behavior) === 'prefer_longer' ? 'selected' : '' }}>Prefer Longer Remaining Lock</option>
                            <option value="prefer_target" {{ old('merge_behavior', $config->merge_behavior) === 'prefer_target' ? 'selected' : '' }}>Prefer Target Lead's Lock</option>
                            <option value="manual" {{ old('merge_behavior', $config->merge_behavior) === 'manual' ? 'selected' : '' }}>Require Manual Admin Decision</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Timezone</label>
                        <select name="timezone" class="form-select" required>
                            <option value="UTC" {{ old('timezone', $config->timezone) === 'UTC' ? 'selected' : '' }}>UTC</option>
                            <option value="Asia/Kolkata" {{ old('timezone', $config->timezone) === 'Asia/Kolkata' ? 'selected' : '' }}>Asia/Kolkata (IST)</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('dashboard.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save Settings</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

