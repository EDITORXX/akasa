@extends('layouts.app')

@section('title', 'Channel Partner Lock-In Settings')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">Lock-In Settings for {{ $broker->company_name }}</h1>
            <p class="text-muted">Configure lock-in period for this specific broker</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Channel Partner-Specific Lock-In Configuration</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> <strong>Note:</strong> This setting will override the global lock-in period for this broker only. 
                        If not set, the global lock-in period will apply.
                    </div>

                    <form method="POST" action="{{ route('lockin.broker.update', $broker->id) }}">
                        @csrf

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Lock Duration (Days) <span class="text-danger">*</span></label>
                                <input type="number" 
                                       name="lock_duration_days" 
                                       class="form-control @error('lock_duration_days') is-invalid @enderror" 
                                       value="{{ old('lock_duration_days', $brokerConfig->lock_duration_days) }}" 
                                       min="0" 
                                       max="365" 
                                       required>
                                <small class="form-text text-muted">
                                    Number of days a lead is protected for this broker (0 = no lock)
                                    <br>Global setting: {{ $globalConfig->lock_duration_days }} days
                                </small>
                                @error('lock_duration_days')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Start Trigger <span class="text-danger">*</span></label>
                                <select name="start_trigger" class="form-select @error('start_trigger') is-invalid @enderror" required>
                                    <option value="creation" {{ old('start_trigger', $brokerConfig->start_trigger) === 'creation' ? 'selected' : '' }}>On Lead Creation</option>
                                    <option value="first_contact" {{ old('start_trigger', $brokerConfig->start_trigger) === 'first_contact' ? 'selected' : '' }}>On First Contact</option>
                                    <option value="booking" {{ old('start_trigger', $brokerConfig->start_trigger) === 'booking' ? 'selected' : '' }}>On Booking Confirmation</option>
                                </select>
                                <small class="form-text text-muted">
                                    When the lock-in period starts for this broker
                                    <br>Global setting: {{ ucfirst(str_replace('_', ' ', $globalConfig->start_trigger)) }}
                                </small>
                                @error('start_trigger')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           name="is_active" 
                                           id="is_active" 
                                           value="1"
                                           {{ old('is_active', $brokerConfig->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">
                                        <strong>Active</strong>
                                        <br><small class="text-muted">If disabled, global lock-in settings will apply</small>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('brokers.show', $broker->id) }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Save Settings</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Global Settings</h5>
                </div>
                <div class="card-body">
                    <p><strong>Lock Duration:</strong> {{ $globalConfig->lock_duration_days }} days</p>
                    <p><strong>Start Trigger:</strong> {{ ucfirst(str_replace('_', ' ', $globalConfig->start_trigger)) }}</p>
                    <p><strong>Timezone:</strong> {{ $globalConfig->timezone }}</p>
                    <hr>
                    <a href="{{ route('lockin.settings') }}" class="btn btn-sm btn-outline-primary">Edit Global Settings</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

