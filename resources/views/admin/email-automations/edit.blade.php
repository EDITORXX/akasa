@extends('layouts.app')

@section('title', 'Edit Email Automation - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Edit Email Automation</h2>
                <a href="{{ route('admin.email-automations.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Automations
                </a>
            </div>

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.email-automations.update', $automation->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Automation Key</label>
                                @if($automation->is_system_automation)
                                    <input type="text" class="form-control" value="{{ $automation->automation_key }}" disabled>
                                    <small class="text-muted">System automations cannot change key</small>
                                @else
                                    <input type="text" name="automation_key" class="form-control @error('automation_key') is-invalid @enderror" 
                                           value="{{ old('automation_key', $automation->automation_key) }}" required>
                                    @error('automation_key')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Automation Name <span class="text-danger">*</span></label>
                                <input type="text" name="automation_name" class="form-control @error('automation_name') is-invalid @enderror" 
                                       value="{{ old('automation_name', $automation->automation_name) }}" required>
                                @error('automation_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="2">{{ old('description', $automation->description) }}</textarea>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Trigger Type</label>
                                @if($automation->is_system_automation)
                                    <input type="text" class="form-control" value="{{ ucfirst(str_replace('_', ' ', $automation->trigger_type)) }}" disabled>
                                    <small class="text-muted">System automations cannot change trigger type</small>
                                @else
                                    <select name="trigger_type" class="form-select @error('trigger_type') is-invalid @enderror" required>
                                        <option value="">Select Trigger</option>
                                        <option value="broker_registered" {{ old('trigger_type', $automation->trigger_type) === 'broker_registered' ? 'selected' : '' }}>Channel Partner Registered</option>
                                        <option value="broker_verified" {{ old('trigger_type', $automation->trigger_type) === 'broker_verified' ? 'selected' : '' }}>Channel Partner Verified</option>
                                        <option value="broker_rejected" {{ old('trigger_type', $automation->trigger_type) === 'broker_rejected' ? 'selected' : '' }}>Channel Partner Rejected</option>
                                        <option value="site_visit_created" {{ old('trigger_type', $automation->trigger_type) === 'site_visit_created' ? 'selected' : '' }}>Site Visit Created</option>
                                        <option value="customer_lock_in_reminder" {{ old('trigger_type', $automation->trigger_type) === 'customer_lock_in_reminder' ? 'selected' : '' }}>Customer Lock-In Reminder</option>
                                        <option value="customer_won" {{ old('trigger_type', $automation->trigger_type) === 'customer_won' ? 'selected' : '' }}>Customer Won</option>
                                        <option value="customer_lost" {{ old('trigger_type', $automation->trigger_type) === 'customer_lost' ? 'selected' : '' }}>Customer Lost</option>
                                        <option value="rate_revision_broker" {{ old('trigger_type', $automation->trigger_type) === 'rate_revision_broker' ? 'selected' : '' }}>Rate Revision - Channel Partner (Manual)</option>
                                        <option value="rate_revision_customer_alert" {{ old('trigger_type', $automation->trigger_type) === 'rate_revision_customer_alert' ? 'selected' : '' }}>Rate Revision - Customer Alert (Manual)</option>
                                        <option value="custom" {{ old('trigger_type', $automation->trigger_type) === 'custom' ? 'selected' : '' }}>Custom</option>
                                    </select>
                                    @error('trigger_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Template <span class="text-danger">*</span></label>
                                <select name="email_template_id" class="form-select @error('email_template_id') is-invalid @enderror" required>
                                    <option value="">Select Template</option>
                                    @foreach($templates as $template)
                                        <option value="{{ $template->id }}" {{ old('email_template_id', $automation->email_template_id) == $template->id ? 'selected' : '' }}>
                                            {{ $template->template_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('email_template_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Recipients <span class="text-danger">*</span></label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="recipients[]" value="admin" id="recipient_admin" 
                                           {{ in_array('admin', old('recipients', $automation->recipients ?? [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="recipient_admin">Admin</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="recipients[]" value="broker" id="recipient_broker" 
                                           {{ in_array('broker', old('recipients', $automation->recipients ?? [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="recipient_broker">Channel Partner</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="recipients[]" value="customer" id="recipient_customer" 
                                           {{ in_array('customer', old('recipients', $automation->recipients ?? [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="recipient_customer">Customer</label>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Custom Recipients (Email Addresses)</label>
                                <textarea name="custom_recipients" class="form-control" rows="3" placeholder="Enter email addresses, one per line">{{ old('custom_recipients', $automation->custom_recipients ? implode("\n", $automation->custom_recipients) : '') }}</textarea>
                                <small class="text-muted">Enter email addresses separated by new lines</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Priority</label>
                                <input type="number" name="priority" class="form-control" value="{{ old('priority', $automation->priority) }}" min="0">
                                <small class="text-muted">Lower numbers execute first (0 = highest priority)</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch mt-4">
                                    <input class="form-check-input" type="checkbox" name="is_enabled" id="is_enabled" value="1" 
                                           {{ old('is_enabled', $automation->is_enabled) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_enabled">
                                        <strong>Enabled</strong>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.email-automations.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Update Automation
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

