@extends('layouts.app')

@section('title', 'Announcement Settings - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Announcement Settings</h2>
                <a href="{{ route('admin.announcements.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Announcements
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.announcements.update-settings') }}">
                        @csrf

                        <!-- Global Controls -->
                        <div class="mb-4">
                            <h5 class="mb-3">Global Controls</h5>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="announcements_module_enabled" id="announcements_module_enabled" 
                                               value="1" {{ old('announcements_module_enabled', $settings->announcements_module_enabled) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="announcements_module_enabled">
                                            Enable Announcements Module
                                        </label>
                                    </div>
                                    <small class="text-muted">When OFF, announcement UI hidden for non-admins</small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="popup_feature_enabled" id="popup_feature_enabled" 
                                               value="1" {{ old('popup_feature_enabled', $settings->popup_feature_enabled) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="popup_feature_enabled">
                                            Enable Popup Feature
                                        </label>
                                    </div>
                                    <small class="text-muted">When OFF, popup option removed from create form</small>
                                </div>
                            </div>
                        </div>

                        <!-- Who Can Create -->
                        <div class="mb-4">
                            <h5 class="mb-3">Who Can Create Announcements</h5>
                            
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Allowed Creator Roles</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="allowed_creator_roles[]" id="allowed_admin" 
                                               value="admin" {{ in_array('admin', old('allowed_creator_roles', $settings->allowed_creator_roles ?? [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="allowed_admin">Admin</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="allowed_creator_roles[]" id="allowed_manager" 
                                               value="manager" {{ in_array('manager', old('allowed_creator_roles', $settings->allowed_creator_roles ?? [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="allowed_manager">Manager</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="allowed_creator_roles[]" id="allowed_crm" 
                                               value="crm" {{ in_array('crm', old('allowed_creator_roles', $settings->allowed_creator_roles ?? [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="allowed_crm">CRM</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Popup Settings Access -->
                        <div class="mb-4">
                            <h5 class="mb-3">Popup Settings Access</h5>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Who Can Use Popup Settings</label>
                                    <select name="popup_settings_access" class="form-select @error('popup_settings_access') is-invalid @enderror" required>
                                        <option value="all_creators" {{ old('popup_settings_access', $settings->popup_settings_access) === 'all_creators' ? 'selected' : '' }}>All Allowed Creators</option>
                                        <option value="admin_only" {{ old('popup_settings_access', $settings->popup_settings_access) === 'admin_only' ? 'selected' : '' }}>Only Admin</option>
                                        <option value="admin_manager" {{ old('popup_settings_access', $settings->popup_settings_access) === 'admin_manager' ? 'selected' : '' }}>Admin + Manager</option>
                                    </select>
                                    @error('popup_settings_access')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Default Popup Behavior -->
                        <div class="mb-4">
                            <h5 class="mb-3">Default Popup Behavior</h5>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Default Popup Frequency</label>
                                    <select name="default_popup_frequency" id="default_popup_frequency" 
                                            class="form-select @error('default_popup_frequency') is-invalid @enderror" required
                                            onchange="toggleDefaultFrequencyValue()">
                                        <option value="once" {{ old('default_popup_frequency', $settings->default_popup_frequency) === 'once' ? 'selected' : '' }}>Show Once</option>
                                        <option value="n_times" {{ old('default_popup_frequency', $settings->default_popup_frequency) === 'n_times' ? 'selected' : '' }}>Show N times</option>
                                        <option value="next_n_logins" {{ old('default_popup_frequency', $settings->default_popup_frequency) === 'next_n_logins' ? 'selected' : '' }}>Show on next N logins</option>
                                        <option value="every_x_hours" {{ old('default_popup_frequency', $settings->default_popup_frequency) === 'every_x_hours' ? 'selected' : '' }}>Show every X hours</option>
                                        <option value="until_acknowledged" {{ old('default_popup_frequency', $settings->default_popup_frequency) === 'until_acknowledged' ? 'selected' : '' }}>Show until acknowledged</option>
                                    </select>
                                    @error('default_popup_frequency')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3" id="default_frequency_value_section">
                                    <label class="form-label" id="default_frequency_value_label">Default N / X Value</label>
                                    <input type="number" name="default_popup_frequency_value" id="default_popup_frequency_value" 
                                           class="form-control @error('default_popup_frequency_value') is-invalid @enderror" 
                                           min="1" max="99" value="{{ old('default_popup_frequency_value', $settings->default_popup_frequency_value ?? 1) }}">
                                    @error('default_popup_frequency_value')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Global Limits -->
                        <div class="mb-4">
                            <h5 class="mb-3">Global Limits</h5>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Global Max Shows Per User</label>
                                    <input type="number" name="global_max_shows_per_user" 
                                           class="form-control @error('global_max_shows_per_user') is-invalid @enderror" 
                                           min="1" value="{{ old('global_max_shows_per_user', $settings->global_max_shows_per_user) }}"
                                           placeholder="Leave empty for unlimited">
                                    <small class="text-muted">Max shows per user across all announcements</small>
                                    @error('global_max_shows_per_user')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Min Interval Between Popups (Minutes)</label>
                                    <input type="number" name="min_interval_between_popups_minutes" 
                                           class="form-control @error('min_interval_between_popups_minutes') is-invalid @enderror" 
                                           min="1" value="{{ old('min_interval_between_popups_minutes', $settings->min_interval_between_popups_minutes ?? 60) }}" required>
                                    <small class="text-muted">Min time between popups for same user (e.g., 60 = 1 hour)</small>
                                    @error('min_interval_between_popups_minutes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Default Email Behavior -->
                        <div class="mb-4">
                            <h5 class="mb-3">Default Email Behavior</h5>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="default_send_email" id="default_send_email" 
                                               value="1" {{ old('default_send_email', $settings->default_send_email) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="default_send_email">
                                            Default Send Email
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Update Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function toggleDefaultFrequencyValue() {
    const frequency = document.getElementById('default_popup_frequency').value;
    const valueSection = document.getElementById('default_frequency_value_section');
    const valueLabel = document.getElementById('default_frequency_value_label');
    const valueInput = document.getElementById('default_popup_frequency_value');

    if (frequency === 'once' || frequency === 'until_acknowledged') {
        valueSection.style.display = 'none';
        valueInput.value = '';
    } else {
        valueSection.style.display = 'block';
        if (frequency === 'n_times' || frequency === 'next_n_logins') {
            valueLabel.textContent = 'Default N Value (1-99)';
        } else if (frequency === 'every_x_hours') {
            valueLabel.textContent = 'Default X Hours (e.g., 24)';
        }
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    toggleDefaultFrequencyValue();
});
</script>
@endpush
@endsection

