@extends('layouts.app')

@section('title', 'Edit Announcement - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Edit Announcement</h2>
                <a href="{{ route('admin.announcements.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Announcements
                </a>
            </div>

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.announcements.update', $announcement->id) }}" id="announcementForm">
                        @csrf
                        @method('PUT')

                        <!-- Basic Information -->
                        <div class="mb-4">
                            <h5 class="mb-3">Basic Information</h5>
                            
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" 
                                           value="{{ old('title', $announcement->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Message <span class="text-danger">*</span></label>
                                    <textarea name="message" class="form-control @error('message') is-invalid @enderror" 
                                              rows="5" required>{{ old('message', $announcement->message) }}</textarea>
                                    @error('message')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label class="form-label">Description (Optional)</label>
                                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                              rows="3">{{ old('description', $announcement->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Recipients -->
                        <div class="mb-4">
                            <h5 class="mb-3">Recipients</h5>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Recipient Roles</label>
                                    <select name="recipient_roles[]" class="form-select @error('recipient_roles') is-invalid @enderror" multiple>
                                        <option value="admin" {{ in_array('admin', old('recipient_roles', $announcement->recipient_roles ?? [])) ? 'selected' : '' }}>Admin</option>
                                        <option value="manager" {{ in_array('manager', old('recipient_roles', $announcement->recipient_roles ?? [])) ? 'selected' : '' }}>Manager</option>
                                        <option value="broker" {{ in_array('broker', old('recipient_roles', $announcement->recipient_roles ?? [])) ? 'selected' : '' }}>Channel Partner</option>
                                        <option value="crm" {{ in_array('crm', old('recipient_roles', $announcement->recipient_roles ?? [])) ? 'selected' : '' }}>CRM</option>
                                    </select>
                                    <small class="text-muted">Hold Ctrl/Cmd to select multiple</small>
                                    @error('recipient_roles')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Specific Users</label>
                                    <select name="recipient_user_ids[]" class="form-select @error('recipient_user_ids') is-invalid @enderror" multiple>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ in_array($user->id, old('recipient_user_ids', $announcement->recipient_user_ids ?? [])) ? 'selected' : '' }}>
                                                {{ $user->username }} ({{ $user->role }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Hold Ctrl/Cmd to select multiple</small>
                                    @error('recipient_user_ids')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Specific Channel Partners</label>
                                    <select name="recipient_broker_ids[]" class="form-select @error('recipient_broker_ids') is-invalid @enderror" multiple>
                                        @foreach($brokers as $broker)
                                            <option value="{{ $broker->id }}" {{ in_array($broker->id, old('recipient_broker_ids', $announcement->recipient_broker_ids ?? [])) ? 'selected' : '' }}>
                                                {{ $broker->company_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Hold Ctrl/Cmd to select multiple</small>
                                    @error('recipient_broker_ids')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Publishing -->
                        <div class="mb-4">
                            <h5 class="mb-3">Publishing</h5>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Status <span class="text-danger">*</span></label>
                                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                        <option value="draft" {{ old('status', $announcement->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="published" {{ old('status', $announcement->status) === 'published' ? 'selected' : '' }}>Published</option>
                                        <option value="archived" {{ old('status', $announcement->status) === 'archived' ? 'selected' : '' }}>Archived</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Expires At (Optional)</label>
                                    <input type="datetime-local" name="expires_at" class="form-control @error('expires_at') is-invalid @enderror" 
                                           value="{{ old('expires_at', $announcement->expires_at ? $announcement->expires_at->format('Y-m-d\TH:i') : '') }}">
                                    @error('expires_at')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Popup Settings -->
                        @if($settings->popup_feature_enabled && $canUsePopupSettings)
                        <div class="mb-4">
                            <h5 class="mb-3">Popup Settings</h5>
                            
                            @if(!$settings->popup_feature_enabled)
                                <div class="alert alert-warning">
                                    <i class="bi bi-exclamation-triangle"></i> Popup feature is disabled by admin.
                                </div>
                            @elseif(!$canUsePopupSettings)
                                <div class="alert alert-info">
                                    <i class="bi bi-info-circle"></i> You don't have permission to use popup settings.
                                </div>
                            @else
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="popup_enabled" id="popup_enabled" 
                                                   value="1" {{ old('popup_enabled', $announcement->popup_enabled) ? 'checked' : '' }}
                                                   onchange="togglePopupSettings()">
                                            <label class="form-check-label" for="popup_enabled">
                                                Show popup on login
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div id="popup_settings_section" style="{{ old('popup_enabled', $announcement->popup_enabled) ? '' : 'display: none;' }}">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Frequency</label>
                                            <select name="popup_frequency" id="popup_frequency" 
                                                    class="form-select @error('popup_frequency') is-invalid @enderror"
                                                    onchange="toggleFrequencyValue()">
                                                <option value="once" {{ old('popup_frequency', $announcement->popup_frequency) === 'once' ? 'selected' : '' }}>Show Once</option>
                                                <option value="n_times" {{ old('popup_frequency', $announcement->popup_frequency) === 'n_times' ? 'selected' : '' }}>Show N times</option>
                                                <option value="next_n_logins" {{ old('popup_frequency', $announcement->popup_frequency) === 'next_n_logins' ? 'selected' : '' }}>Show on next N logins</option>
                                                <option value="every_x_hours" {{ old('popup_frequency', $announcement->popup_frequency) === 'every_x_hours' ? 'selected' : '' }}>Show every X hours</option>
                                                <option value="until_acknowledged" {{ old('popup_frequency', $announcement->popup_frequency) === 'until_acknowledged' ? 'selected' : '' }}>Show until acknowledged</option>
                                            </select>
                                            @error('popup_frequency')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3" id="frequency_value_section" style="display: none;">
                                            <label class="form-label" id="frequency_value_label">N / X Value</label>
                                            <input type="number" name="popup_frequency_value" id="popup_frequency_value" 
                                                   class="form-control @error('popup_frequency_value') is-invalid @enderror" 
                                                   min="1" max="99" value="{{ old('popup_frequency_value', $announcement->popup_frequency_value) }}">
                                            @error('popup_frequency_value')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Per-User Limit Override (Optional)</label>
                                            <input type="number" name="popup_max_shows_per_user" 
                                                   class="form-control @error('popup_max_shows_per_user') is-invalid @enderror" 
                                                   min="1" value="{{ old('popup_max_shows_per_user', $announcement->popup_max_shows_per_user) }}"
                                                   placeholder="Max shows per user">
                                            <small class="text-muted">Leave empty to use frequency value or global max</small>
                                            @error('popup_max_shows_per_user')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-12 mb-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="popup_sticky_until_acknowledged" 
                                                       id="popup_sticky_until_acknowledged" value="1" 
                                                       {{ old('popup_sticky_until_acknowledged', $announcement->popup_sticky_until_acknowledged) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="popup_sticky_until_acknowledged">
                                                    Make popup sticky until acknowledged (High Priority)
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Schedule Window Start (Optional)</label>
                                            <input type="datetime-local" name="popup_start_datetime" 
                                                   class="form-control @error('popup_start_datetime') is-invalid @enderror" 
                                                   value="{{ old('popup_start_datetime', $announcement->popup_start_datetime ? $announcement->popup_start_datetime->format('Y-m-d\TH:i') : '') }}">
                                            @error('popup_start_datetime')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Schedule Window End (Optional)</label>
                                            <input type="datetime-local" name="popup_end_datetime" 
                                                   class="form-control @error('popup_end_datetime') is-invalid @enderror" 
                                                   value="{{ old('popup_end_datetime', $announcement->popup_end_datetime ? $announcement->popup_end_datetime->format('Y-m-d\TH:i') : '') }}">
                                            @error('popup_end_datetime')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        @endif

                        <!-- Notification & Email -->
                        <div class="mb-4">
                            <h5 class="mb-3">Notification & Email</h5>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="send_notification" id="send_notification" 
                                               value="1" {{ old('send_notification', $announcement->send_notification) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="send_notification">
                                            Show in bell/notification
                                        </label>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="send_email" id="send_email" 
                                               value="1" {{ old('send_email', $announcement->send_email) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="send_email">
                                            Send Email
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Reset Tracking -->
                        <div class="mb-4">
                            <h5 class="mb-3">Tracking</h5>
                            <div class="alert alert-warning">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="reset_tracking_on_update" 
                                           id="reset_tracking_on_update" value="1">
                                    <label class="form-check-label" for="reset_tracking_on_update">
                                        Reset popup counts for recipients (All users will see popup again)
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Update Announcement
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
function togglePopupSettings() {
    const popupEnabled = document.getElementById('popup_enabled').checked;
    const popupSection = document.getElementById('popup_settings_section');
    popupSection.style.display = popupEnabled ? 'block' : 'none';
    if (popupEnabled) {
        toggleFrequencyValue();
    }
}

function toggleFrequencyValue() {
    const frequency = document.getElementById('popup_frequency').value;
    const valueSection = document.getElementById('frequency_value_section');
    const valueLabel = document.getElementById('frequency_value_label');
    const valueInput = document.getElementById('popup_frequency_value');

    if (frequency === 'once' || frequency === 'until_acknowledged') {
        valueSection.style.display = 'none';
        if (frequency === 'once') {
            valueInput.value = '';
        }
    } else {
        valueSection.style.display = 'block';
        if (frequency === 'n_times' || frequency === 'next_n_logins') {
            valueLabel.textContent = 'N Value (1-99)';
        } else if (frequency === 'every_x_hours') {
            valueLabel.textContent = 'X Hours (e.g., 24)';
        }
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    togglePopupSettings();
    toggleFrequencyValue();
});
</script>
@endpush
@endsection

