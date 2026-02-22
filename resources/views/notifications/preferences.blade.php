@extends('layouts.app')

@section('title', 'Notification Preferences')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">Notification Preferences</h1>
            <p class="text-muted">Manage how you receive notifications</p>
        </div>
    </div>

    @php
        $user = auth()->user();
        $broker = $user->isBroker() && $user->broker_id ? \App\Models\Broker::find($user->broker_id) : null;
        $preferences = $broker ? \App\Models\BrokerNotificationPreference::firstOrCreate(['broker_id' => $broker->id]) : null;
    @endphp

    @if(!$broker)
        <div class="alert alert-warning">
            You are not associated with a channel partner account.
        </div>
    @else
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('notifications.preferences.update') }}">
                    @csrf

                    <h5 class="mb-3">Delivery Channels</h5>
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="in_app_enabled" id="in_app_enabled" value="1" {{ ($preferences->in_app_enabled ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="in_app_enabled">
                                    <strong>In-App Notifications</strong>
                                    <br><small class="text-muted">Show notifications in dashboard</small>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="email_enabled" id="email_enabled" value="1" {{ ($preferences->email_enabled ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="email_enabled">
                                    <strong>Email Notifications</strong>
                                    <br><small class="text-muted">Receive notifications via email</small>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="sms_enabled" id="sms_enabled" value="1" {{ ($preferences->sms_enabled ?? false) ? 'checked' : '' }}>
                                <label class="form-check-label" for="sms_enabled">
                                    <strong>SMS Notifications</strong>
                                    <br><small class="text-muted">Receive notifications via SMS</small>
                                </label>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h5 class="mb-3">Notification Types</h5>
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="notify_registration_successful" id="notify_registration_successful" value="1" {{ ($preferences->notify_registration_successful ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="notify_registration_successful">
                                    Registration Successful
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="notify_verification_approved" id="notify_verification_approved" value="1" {{ ($preferences->notify_verification_approved ?? true) ? 'checked' : '' }} disabled>
                                <label class="form-check-label" for="notify_verification_approved">
                                    Verification Approved <span class="badge bg-info">Mandatory</span>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="notify_verification_rejected" id="notify_verification_rejected" value="1" {{ ($preferences->notify_verification_rejected ?? true) ? 'checked' : '' }} disabled>
                                <label class="form-check-label" for="notify_verification_rejected">
                                    Verification Rejected <span class="badge bg-info">Mandatory</span>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="notify_new_lead" id="notify_new_lead" value="1" {{ ($preferences->notify_new_lead ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="notify_new_lead">
                                    New Lead Assigned
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="notify_direct_visit_assigned" id="notify_direct_visit_assigned" value="1" {{ ($preferences->notify_direct_visit_assigned ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="notify_direct_visit_assigned">
                                    Direct Visit Assigned
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="notify_lockin_expires_soon" id="notify_lockin_expires_soon" value="1" {{ ($preferences->notify_lockin_expires_soon ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="notify_lockin_expires_soon">
                                    Lock-in Expires Soon
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="notify_employee_added" id="notify_employee_added" value="1" {{ ($preferences->notify_employee_added ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="notify_employee_added">
                                    Employee Added
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="notify_pin_reset" id="notify_pin_reset" value="1" {{ ($preferences->notify_pin_reset ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="notify_pin_reset">
                                    PIN Reset
                                </label>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h5 class="mb-3">Digest Settings</h5>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" name="daily_digest_enabled" id="daily_digest_enabled" value="1" {{ ($preferences->daily_digest_enabled ?? false) ? 'checked' : '' }}>
                                <label class="form-check-label" for="daily_digest_enabled">
                                    <strong>Daily Digest</strong>
                                    <br><small class="text-muted">Receive a daily summary instead of individual notifications</small>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Digest Time</label>
                            <input type="time" name="digest_time" class="form-control" value="{{ $preferences->digest_time ?? '09:00' }}">
                        </div>
                    </div>

                    <hr class="my-4">

                    <h5 class="mb-3">Language</h5>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Notification Language</label>
                            <select name="language" class="form-select">
                                <option value="en" {{ ($preferences->language ?? 'en') === 'en' ? 'selected' : '' }}>English</option>
                                <option value="hi" {{ ($preferences->language ?? 'en') === 'hi' ? 'selected' : '' }}>Hindi</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('dashboard.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save Preferences</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
