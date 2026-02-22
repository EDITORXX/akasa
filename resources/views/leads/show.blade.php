@extends('layouts.app')

@section('title', 'Customer Details')

@push('styles')
<style>
    :root {
        --accent-red: #D22027;
        --accent-red-hover: #B01D23;
        --status-new: #ffc107;
        --status-follow-up: #17a2b8;
        --status-visit-done: #28a745;
        --status-negotiation: #ff9800;
        --lock-green: #d4edda;
        --lock-green-border: #28a745;
    }

    .customer-details-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    .customer-details-header {
        background: var(--accent-red);
        color: white;
        padding: 20px 30px;
        border-radius: 10px 10px 0 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .customer-details-header h1 {
        margin: 0;
        font-size: 24px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .customer-details-header .btn-close {
        filter: invert(1);
        opacity: 1;
    }

    .customer-details-body {
        background: white;
        padding: 30px;
        border-radius: 0 0 10px 10px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }

    .lead-info-section {
        margin-bottom: 30px;
    }

    .lead-info-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }

    .lead-info-header h5 {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
        color: #333;
    }

    .status-tag {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 15px;
        font-size: 11px;
        font-weight: 600;
        background: var(--status-new);
        color: #000;
    }

    .status-tag.new {
        background: var(--status-new);
        color: #000;
    }

    .status-tag.follow-up {
        background: var(--status-follow-up);
        color: #fff;
    }

    .status-tag.visit-done {
        background: var(--status-visit-done);
        color: #fff;
    }

    .status-tag.negotiation {
        background: var(--status-negotiation);
        color: #fff;
    }

    .status-tag.in-progress {
        background: #17a2b8;
        color: #fff;
    }

    .status-tag.completed {
        background: #28a745;
        color: #fff;
    }

    .info-field {
        background: rgba(0, 0, 0, 0.02);
        border: 1px solid rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 15px;
        position: relative;
        padding-left: 50px;
    }

    .info-field::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 15px;
        bottom: 15px;
        width: 4px;
        background: var(--accent-red);
        border-radius: 2px;
    }

    .info-field-label {
        color: #666;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 5px;
        letter-spacing: 0.5px;
    }

    .info-field-value {
        color: #333;
        font-size: 16px;
        font-weight: 500;
    }

    .lock-in-section {
        background: var(--lock-green);
        border: 2px solid var(--lock-green-border);
        border-radius: 10px;
        padding: 20px;
        margin-top: 30px;
    }

    .lock-in-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }

    .lock-in-header h5 {
        margin: 0;
        color: #155724;
        font-weight: 600;
    }

    .lock-in-field {
        background: white;
        border-radius: 8px;
        padding: 12px 15px;
        margin-bottom: 10px;
    }

    .lock-in-field-label {
        color: #666;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 3px;
    }

    .lock-in-field-value {
        color: #333;
        font-size: 14px;
        font-weight: 500;
    }

    .lock-status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 15px;
        font-size: 11px;
        font-weight: 600;
        background: #ff9800;
        color: #000;
    }

    .customer-details-footer {
        margin-top: 30px;
        display: flex;
        justify-content: flex-end;
        gap: 15px;
    }

    .btn-close-details {
        background: #6c757d;
        border: none;
        color: white;
        padding: 10px 30px;
        border-radius: 8px;
        font-weight: 500;
    }

    .btn-close-details:hover {
        background: #5a6268;
        color: white;
    }

    .btn-edit-lead {
        background: var(--accent-red);
        border: none;
        color: white;
        padding: 10px 30px;
        border-radius: 8px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-edit-lead:hover {
        background: var(--accent-red-hover);
        color: white;
    }

    /* Additional Info Sections */
    .additional-section {
        background: rgba(0, 0, 0, 0.02);
        border-radius: 8px;
        padding: 20px;
        margin-top: 20px;
    }

    .additional-section-label {
        color: #666;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .additional-section-value {
        color: #333;
        font-size: 14px;
    }

    /* Dark Mode Support */
    body.dark-mode .customer-details-body {
        background: #2d2d2d;
    }

    body.dark-mode .info-field {
        background: rgba(255, 255, 255, 0.05);
        border-color: rgba(255, 255, 255, 0.1);
    }

    body.dark-mode .info-field-label {
        color: #aaa;
    }

    body.dark-mode .info-field-value {
        color: #fff;
    }

    body.dark-mode .lead-info-header h5 {
        color: #fff;
    }

    body.dark-mode .lock-in-field {
        background: rgba(255, 255, 255, 0.1);
    }

    body.dark-mode .lock-in-field-label {
        color: #aaa;
    }

    body.dark-mode .lock-in-field-value {
        color: #fff;
    }

    body.dark-mode .additional-section {
        background: rgba(255, 255, 255, 0.05);
    }

    body.dark-mode .additional-section-label {
        color: #aaa;
    }

    body.dark-mode .additional-section-value {
        color: #fff;
    }

    /* Dark Mode Toggle */
    .dark-mode-toggle {
        position: fixed;
        top: 80px;
        right: 20px;
        z-index: 1000;
        display: flex;
        align-items: center;
        gap: 10px;
        background: white;
        padding: 8px 15px;
        border-radius: 25px;
        border: 1px solid #e0e0e0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    body.dark-mode .dark-mode-toggle {
        background: #2d2d2d;
        border: 1px solid #404040;
    }

    .dark-mode-toggle label {
        color: #333;
        margin: 0;
        font-size: 14px;
        cursor: pointer;
    }

    body.dark-mode .dark-mode-toggle label {
        color: #fff;
    }

    .dark-mode-toggle .form-switch {
        margin: 0;
    }

    .dark-mode-toggle .form-check-input {
        width: 50px;
        height: 25px;
        cursor: pointer;
    }

    .dark-mode-toggle .form-check-input:checked {
        background-color: var(--accent-red);
        border-color: var(--accent-red);
    }

    /* Status Update Panel */
    .status-update-panel {
        background: rgba(255, 240, 245, 0.5);
        border-radius: 10px;
        padding: 20px;
        margin-top: 30px;
        border: 1px solid rgba(210, 32, 39, 0.2);
    }

    .status-update-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }

    .status-update-header i {
        color: #8B5CF6;
        font-size: 20px;
    }

    .status-update-header h5 {
        margin: 0;
        color: #333;
        font-weight: 600;
    }

    .status-update-form .form-group {
        margin-bottom: 15px;
    }

    .status-update-form .form-label {
        color: #666;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .status-update-form .form-select,
    .status-update-form .form-control {
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 10px;
    }

    .status-update-actions {
        margin-top: 20px;
        display: flex;
        justify-content: flex-end;
    }

    .btn-add-status {
        background: var(--accent-red);
        border: none;
        color: white;
        padding: 10px 25px;
        border-radius: 8px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-add-status:hover {
        background: var(--accent-red-hover);
        color: white;
    }

    .status-history-section {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid rgba(0, 0, 0, 0.1);
    }

    .status-history-title {
        color: #333;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .status-history-list {
        max-height: 300px;
        overflow-y: auto;
    }

    .status-history-item {
        background: white;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 10px;
        border-left: 3px solid var(--accent-red);
    }

    .status-history-status {
        margin-bottom: 5px;
    }

    .status-history-date {
        color: #666;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .status-history-notes {
        color: #333;
        font-size: 14px;
        margin-top: 5px;
    }

    .status-history-empty {
        text-align: center;
        padding: 20px;
        color: #999;
        font-style: italic;
    }

    /* Dark Mode for Status Update Panel */
    body.dark-mode .status-update-panel {
        background: rgba(255, 255, 255, 0.05);
        border-color: rgba(255, 255, 255, 0.1);
    }

    body.dark-mode .status-update-header h5 {
        color: #fff;
    }

    body.dark-mode .status-update-form .form-label {
        color: #aaa;
    }

    body.dark-mode .status-update-form .form-select,
    body.dark-mode .status-update-form .form-control {
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.2);
        color: #fff;
    }

    body.dark-mode .status-history-title {
        color: #fff;
    }

    body.dark-mode .status-history-item {
        background: rgba(255, 255, 255, 0.05);
        border-left-color: var(--accent-red);
    }

    body.dark-mode .status-history-date {
        color: #aaa;
    }

    body.dark-mode .status-history-notes {
        color: #fff;
    }

    body.dark-mode .status-history-empty {
        color: #666;
    }

    /* Status History Button */
    .status-history-button-section {
        margin-top: 20px;
        text-align: center;
    }

    .btn-view-status-history {
        background: var(--accent-red);
        border: none;
        color: white;
        padding: 10px 25px;
        border-radius: 8px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-view-status-history:hover {
        background: var(--accent-red-hover);
        color: white;
    }

    /* Status History Modal */
    .status-history-modal .modal-content {
        border-radius: 10px;
        overflow: hidden;
    }

    .status-history-modal .modal-header {
        background: var(--accent-red);
        color: white;
        border: none;
        padding: 20px 30px;
    }

    .status-history-modal .modal-header .modal-title {
        font-weight: 700;
        font-size: 20px;
    }

    .status-history-modal .modal-header .btn-close {
        filter: invert(1);
        opacity: 1;
    }

    .status-history-modal .modal-body {
        padding: 30px;
        background: white;
    }

    .status-history-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 25px;
    }

    .status-history-header i {
        font-size: 24px;
        background: linear-gradient(135deg, #8B5CF6 0%, #28a745 25%, #D22027 50%, #ffc107 75%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .status-history-header h5 {
        margin: 0;
        font-weight: 600;
        color: #333;
        font-size: 18px;
    }

    .status-history-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .status-history-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        border: 2px solid;
        position: relative;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .status-history-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    /* Status-based border colors */
    .status-history-card.status-negotiation {
        border-color: #28a745;
        background: rgba(40, 167, 69, 0.05);
    }

    .status-history-card.status-on-hold,
    .status-history-card.status-visit-scheduled {
        border-color: #6c757d;
        background: rgba(108, 117, 125, 0.05);
    }

    .status-history-card.status-new {
        border-color: #ffc107;
        background: rgba(255, 193, 7, 0.05);
    }

    .status-history-card.status-follow-up {
        border-color: #17a2b8;
        background: rgba(23, 162, 184, 0.05);
    }

    .status-history-card.status-in-progress {
        border-color: #17a2b8;
        background: rgba(23, 162, 184, 0.05);
    }

    .status-history-card.status-completed {
        border-color: #28a745;
        background: rgba(40, 167, 69, 0.05);
    }

    .status-history-card .status-badge-card {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .status-history-card.status-negotiation .status-badge-card {
        background: #28a745;
        color: white;
    }

    .status-history-card.status-on-hold .status-badge-card,
    .status-history-card.status-visit-scheduled .status-badge-card {
        background: #6c757d;
        color: white;
    }

    .status-history-card.status-new .status-badge-card {
        background: #ffc107;
        color: #000;
    }

    .status-history-card.status-follow-up .status-badge-card {
        background: #17a2b8;
        color: white;
    }

    .status-history-card.status-in-progress .status-badge-card {
        background: #17a2b8;
        color: white;
    }

    .status-history-card.status-completed .status-badge-card {
        background: #28a745;
        color: white;
    }

    .status-history-card .status-date {
        color: #333;
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 8px;
    }

    .status-history-card .status-notes {
        color: #666;
        font-size: 13px;
        margin-bottom: 10px;
        line-height: 1.5;
    }

    .status-history-card .status-user {
        color: #999;
        font-size: 12px;
        margin-top: 8px;
    }

    .status-history-card .status-user strong {
        color: #666;
    }

    /* Dark Mode for Status History Modal */
    body.dark-mode .status-history-modal .modal-content {
        background: #2d2d2d;
        border: 1px solid #404040;
    }

    body.dark-mode .status-history-modal .modal-body {
        background: #2d2d2d;
        color: #fff;
    }

    body.dark-mode .status-history-modal .modal-footer {
        background: #2d2d2d;
        border-top: 1px solid #404040;
    }

    body.dark-mode .status-history-modal .modal-footer .btn-close-details {
        background: #404040;
        border-color: #404040;
        color: #fff;
    }

    body.dark-mode .status-history-modal .modal-footer .btn-close-details:hover {
        background: #505050;
        color: #fff;
    }

    body.dark-mode .status-history-header h5 {
        color: #fff;
    }

    body.dark-mode .status-history-card {
        background: rgba(255, 255, 255, 0.05);
        border-color: rgba(255, 255, 255, 0.2) !important;
    }

    body.dark-mode .status-history-card .status-date {
        color: #fff;
    }

    body.dark-mode .status-history-card .status-notes {
        color: #ccc;
    }

    body.dark-mode .status-history-card .status-user {
        color: #aaa;
    }

    body.dark-mode .status-history-card .status-user strong {
        color: #ccc;
    }

    body.dark-mode .status-history-empty {
        color: #999;
    }

    /* Modal backdrop dark mode */
    body.dark-mode .modal-backdrop {
        background-color: rgba(0, 0, 0, 0.8);
    }

    /* Ensure modal respects dark mode */
    .status-history-modal .modal-content {
        transition: background 0.3s ease, color 0.3s ease;
    }
</style>
@endpush

@section('content')
<!-- Dark Mode Toggle -->
<div class="dark-mode-toggle">
    <label for="darkModeToggle">Light</label>
    <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" id="darkModeToggle" onchange="toggleDarkMode()">
    </div>
    <label for="darkModeToggle">Dark</label>
</div>

<div class="customer-details-container">
    <!-- Header -->
    <div class="customer-details-header">
        <h1>
            <i class="bi bi-person-circle"></i> Customer Details
        </h1>
        <a href="{{ route('leads.index') }}" class="btn-close" aria-label="Close"></a>
    </div>

    <!-- Body -->
    <div class="customer-details-body">
        <!-- Lead Information Section -->
        <div class="lead-info-section">
            <div class="lead-info-header">
                <i class="bi bi-info-circle"></i>
                <h5>Lead Information</h5>
                <span class="status-tag {{ str_replace('_', '-', $lead->status) }}">
                    {{ ucfirst(str_replace('-', ' ', $lead->status)) }}
                </span>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="info-field">
                        <div class="info-field-label">Registration Type</div>
                        <div class="info-field-value">{{ ucfirst($lead->registration_type ?? 'N/A') }}</div>
                    </div>
                    <div class="info-field">
                        <div class="info-field-label">Contact Number</div>
                        <div class="info-field-value">
                            @php
                                $phoneMaskingService = app(\App\Services\PhoneMaskingService::class);
                                echo $phoneMaskingService->getMaskedPhone($lead, auth()->user());
                            @endphp
                        </div>
                    </div>
                    <div class="info-field">
                        <div class="info-field-label">Channel Partner Name</div>
                        <div class="info-field-value">{{ $lead->broker->company_name ?? 'N/A' }}</div>
                    </div>
                    <div class="info-field">
                        <div class="info-field-label">Current City</div>
                        <div class="info-field-value">{{ $lead->current_living_city ?? 'N/A' }}</div>
                    </div>
                    <div class="info-field">
                        <div class="info-field-label">Preferred Size</div>
                        <div class="info-field-value">{{ $lead->preferred_size ?? 'N/A' }}</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-field">
                        <div class="info-field-label">Client Name</div>
                        <div class="info-field-value">{{ $lead->client_name ?? 'N/A' }}</div>
                    </div>
                    <div class="info-field">
                        <div class="info-field-label">Employee Name</div>
                        <div class="info-field-value">{{ $lead->employee_name ?? ($lead->employee->employee_name ?? 'N/A') }}</div>
                    </div>
                    <div class="info-field">
                        <div class="info-field-label">Occupation</div>
                        <div class="info-field-value">{{ $lead->occupation ?? 'N/A' }}</div>
                    </div>
                    <div class="info-field">
                        <div class="info-field-label">Visit Date</div>
                        <div class="info-field-value">
                            @if($lead->visit_date)
                                {{ $lead->visit_date->format('F d, Y') }}
                            @else
                                N/A
                            @endif
                        </div>
                    </div>
                    <div class="info-field">
                        <div class="info-field-label">Budget</div>
                        <div class="info-field-value">
                            {{ $lead->formatted_budget ?? 'N/A' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

                <!-- Additional Information (Remark, Purpose, Finalize Time Period) -->
                @if($lead->remark)
                    <div class="info-field">
                        <div class="info-field-label">REMARK</div>
                        <div class="info-field-value">{{ $lead->remark }}</div>
                    </div>
                @endif
                
                @if($lead->purpose)
                    <div class="info-field">
                        <div class="info-field-label">PURPOSE</div>
                        <div class="info-field-value">{{ ucfirst($lead->purpose) }}</div>
                    </div>
                @endif
                
                @if($lead->finalize_time_period)
                    <div class="info-field">
                        <div class="info-field-label">FINALIZE TIME PERIOD</div>
                        <div class="info-field-value">{{ $lead->finalize_time_period }}</div>
                    </div>
                @endif

        <!-- Customer Photo -->
        @if($lead->image_path || ($lead->images && count($lead->images) > 0))
            <div class="additional-section">
                <div class="additional-section-label">Customer Photo</div>
                <div class="additional-section-value">
                    @if($lead->image_path)
                        <img src="{{ asset($lead->image_path) }}" alt="Customer Photo" class="img-thumbnail" style="max-width: 200px;">
                    @elseif($lead->images && count($lead->images) > 0)
                        @foreach($lead->images as $image)
                            <img src="{{ asset($image) }}" alt="Customer Photo" class="img-thumbnail me-2" style="max-width: 200px;">
                        @endforeach
                    @endif
                </div>
            </div>
        @else
            <div class="additional-section">
                <div class="additional-section-label">Customer Photo</div>
                <div class="additional-section-value text-muted">No photo available</div>
            </div>
        @endif

        <!-- Lock-In Period Information -->
        <div class="lock-in-section">
            <div class="lock-in-header">
                <i class="bi bi-lock-fill" style="color: #155724; font-size: 20px;"></i>
                <h5>Lock-In Period Information</h5>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="lock-in-field">
                        <div class="lock-in-field-label">Site Visit Date</div>
                        <div class="lock-in-field-value">
                            @if($lead->visit_date)
                                {{ $lead->visit_date->format('F d, Y') }}
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </div>
                    </div>
                    <div class="lock-in-field">
                        <div class="lock-in-field-label">Lock-In Period</div>
                        <div class="lock-in-field-value">
                            @if(isset($effectiveLockInConfig) && $effectiveLockInConfig['lock_duration_days'])
                                <strong>{{ $effectiveLockInConfig['lock_duration_days'] }} Days</strong>
                            @elseif($lead->lock_effective_days)
                                <strong>{{ $lead->lock_effective_days }} Days</strong>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </div>
                    </div>
                    <div class="lock-in-field">
                        <div class="lock-in-field-label">Lock-In End Date</div>
                        <div class="lock-in-field-value">
                            @if($lead->lockin_end)
                                <strong>{{ $lead->lockin_end->format('F d, Y') }}</strong>
                            @elseif($lead->lockin_start && $lead->lock_effective_days)
                                @php
                                    $calculatedEndDate = $lead->lockin_start->copy()->addDays($lead->lock_effective_days);
                                @endphp
                                <strong>{{ $calculatedEndDate->format('F d, Y') }}</strong>
                            @elseif(isset($effectiveLockInConfig) && $effectiveLockInConfig['lock_duration_days'] && $lead->visit_date)
                                @php
                                    $calculatedEndDate = \Carbon\Carbon::parse($lead->visit_date)->addDays($effectiveLockInConfig['lock_duration_days']);
                                @endphp
                                <strong>{{ $calculatedEndDate->format('F d, Y') }}</strong>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="lock-in-field">
                        <div class="lock-in-field-label">Locked By</div>
                        <div class="lock-in-field-value">
                            @php
                                $lockedByName = 'N/A';
                                $lockedByType = '';
                                
                                if ($lead->lock_owner_type && $lead->lock_owner_id) {
                                    if ($lead->lock_owner_type === 'associate') {
                                        $employee = \App\Models\BrokerEmployee::find($lead->lock_owner_id);
                                        if ($employee) {
                                            $lockedByName = $employee->employee_name;
                                            $lockedByType = 'Individual/Associate';
                                        } else {
                                            $lockedByName = 'N/A';
                                            $lockedByType = 'Individual/Associate (Not Found)';
                                        }
                                    } elseif ($lead->lock_owner_type === 'broker') {
                                        $broker = \App\Models\Broker::find($lead->lock_owner_id);
                                        if ($broker) {
                                            $lockedByName = $broker->company_name;
                                            $lockedByType = 'Channel Partner';
                                        } else {
                                            $lockedByName = 'N/A';
                                            $lockedByType = 'Channel Partner (Not Found)';
                                        }
                                    } elseif ($lead->lock_owner_type === 'manager') {
                                        $manager = \App\Models\User::find($lead->lock_owner_id);
                                        if ($manager) {
                                            $lockedByName = $manager->name ?? $manager->username;
                                            $lockedByType = 'Manager';
                                        } else {
                                            $lockedByName = 'N/A';
                                            $lockedByType = 'Manager (Not Found)';
                                        }
                                    } elseif ($lead->lock_owner_type === 'system') {
                                        $lockedByName = 'System';
                                        $lockedByType = 'System';
                                    }
                                } elseif ($lead->is_direct_visit && $lead->assigned_manager_id) {
                                    $manager = \App\Models\User::find($lead->assigned_manager_id);
                                    if ($manager) {
                                        $lockedByName = $manager->name ?? $manager->username;
                                        $lockedByType = 'Direct Visit (Manager)';
                                    }
                                } elseif ($lead->employee_id) {
                                    // Fallback: if employee exists but no lock owner set
                                    $employee = $lead->employee;
                                    if ($employee) {
                                        $lockedByName = $employee->employee_name;
                                        $lockedByType = 'Individual/Associate';
                                    }
                                } elseif ($lead->broker_id) {
                                    // Fallback: if broker exists but no lock owner set
                                    $broker = $lead->broker;
                                    if ($broker) {
                                        $lockedByName = $broker->company_name;
                                        $lockedByType = 'Channel Partner';
                                    }
                                }
                            @endphp
                            @if($lockedByName !== 'N/A')
                                <strong style="font-size: 16px; color: #155724;">{{ $lockedByName }}</strong>
                                @if($lockedByType)
                                    <br><small class="text-muted" style="font-size: 12px;">{{ $lockedByType }}</small>
                                @endif
                            @else
                                <span class="text-muted">Not Locked</span>
                            @endif
                        </div>
                    </div>
                    <div class="lock-in-field">
                        <div class="lock-in-field-label">Remaining Days</div>
                        <div class="lock-in-field-value">
                            @php
                                $calculatedRemainingDays = null;
                                if (isset($daysRemaining) && $daysRemaining !== null) {
                                    $calculatedRemainingDays = $daysRemaining;
                                } elseif ($lead->lockin_end) {
                                    $calculatedRemainingDays = $lead->getDaysUntilExpiry();
                                } elseif (isset($effectiveLockInConfig) && $effectiveLockInConfig['lock_duration_days'] && $lead->visit_date) {
                                    $lockEndDate = \Carbon\Carbon::parse($lead->visit_date)->addDays($effectiveLockInConfig['lock_duration_days']);
                                    $today = \Carbon\Carbon::now('Asia/Kolkata')->startOfDay();
                                    $lockEndDateStart = $lockEndDate->copy()->startOfDay();
                                    $diffDays = $today->diffInDays($lockEndDateStart, false);
                                    $calculatedRemainingDays = $diffDays >= 0 ? $diffDays : null;
                                }
                            @endphp
                            @if($calculatedRemainingDays !== null && $calculatedRemainingDays > 0)
                                <span class="lock-status-badge" style="background: #28a745; color: #fff; font-weight: bold; padding: 6px 12px; border-radius: 15px; font-size: 13px;">
                                    {{ $calculatedRemainingDays }} {{ $calculatedRemainingDays == 1 ? 'Day' : 'Days' }} Remaining
                                </span>
                            @elseif($calculatedRemainingDays !== null && $calculatedRemainingDays == 0)
                                <span class="lock-status-badge" style="background: #ffc107; color: #000; font-weight: bold; padding: 6px 12px; border-radius: 15px; font-size: 13px;">
                                    0 Days Remaining
                                </span>
                            @elseif(isset($lockStatus) && $lockStatus === 'expired')
                                <span class="lock-status-badge" style="background: #6c757d; color: #fff; padding: 6px 12px; border-radius: 15px; font-size: 13px;">Expired</span>
                            @else
                                <span class="lock-status-badge" style="background: #6c757d; color: #fff; padding: 6px 12px; border-radius: 15px; font-size: 13px;">Not Locked</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Update Panel -->
        @if($lead->isLocked() && !(auth()->user()->isBroker() && $lead->isExpired()))
        <div class="status-update-panel">
            <div class="status-update-header">
                <i class="bi bi-plus-circle"></i>
                <h5>Add New Status</h5>
            </div>
            <form method="POST" action="{{ route('leads.status', $lead->id) }}" class="status-update-form">
                @csrf
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="">Select Status</option>
                                <option value="new" {{ $lead->status === 'new' ? 'selected' : '' }}>New</option>
                                <option value="follow-up" {{ $lead->status === 'follow-up' ? 'selected' : '' }}>Follow-up</option>
                                <option value="visit-done" {{ $lead->status === 'visit-done' ? 'selected' : '' }}>Visit Done</option>
                                <option value="revisit" {{ $lead->status === 'revisit' ? 'selected' : '' }}>Revisit</option>
                                <option value="negotiation" {{ $lead->status === 'negotiation' ? 'selected' : '' }}>Negotiation</option>
                                <option value="in-progress" {{ $lead->status === 'in-progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ $lead->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="lost" {{ $lead->status === 'lost' ? 'selected' : '' }}>Lost</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Date & Time</label>
                            <input type="datetime-local" name="status_date" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Notes (Optional)</label>
                            <textarea name="notes" class="form-control" rows="1" placeholder="Add any notes about this status update..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="status-update-actions">
                    <button type="submit" class="btn btn-add-status">
                        <i class="bi bi-check-circle"></i> Add Status
                    </button>
                </div>
            </form>

            <!-- Status History Button -->
            <div class="status-history-button-section">
                <button type="button" class="btn btn-view-status-history" data-bs-toggle="modal" data-bs-target="#statusHistoryModal">
                    <i class="bi bi-clock-history"></i> View Status History
                </button>
            </div>
        </div>
        @endif
    </div>

    <!-- Footer -->
    <div class="customer-details-footer">
        <a href="{{ route('leads.index') }}" class="btn btn-close-details">Close</a>
        @if(auth()->user()->isAdmin() || auth()->user()->isCrm())
            <a href="{{ route('leads.edit', $lead->id) }}" class="btn btn-edit-lead">
                <i class="bi bi-pencil"></i> Edit Lead
            </a>
        @endif
    </div>
</div>

<!-- Status History Modal -->
<div class="modal fade status-history-modal" id="statusHistoryModal" tabindex="-1" aria-labelledby="statusHistoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="statusHistoryModalLabel">Customer Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="status-history-header">
                    <i class="bi bi-bar-chart-fill"></i>
                    <h5>Status History (Date-wise)</h5>
                </div>

                @if($lead->statusHistory && $lead->statusHistory->count() > 0)
                    <div class="status-history-grid">
                        @foreach($lead->statusHistory->sortByDesc('created_at') as $history)
                            @php
                                $statusLower = strtolower($history->status);
                                $statusClass = str_replace(['_', ' '], '-', $statusLower);
                                
                                // Map status to card class - handle special cases
                                $cardClass = 'status-' . $statusClass;
                                
                                // Handle "visit scheduled" and "on hold" statuses
                                if (str_contains($statusLower, 'visit') || str_contains($statusLower, 'scheduled')) {
                                    $cardClass = 'status-visit-scheduled';
                                } elseif (str_contains($statusLower, 'hold')) {
                                    $cardClass = 'status-on-hold';
                                }
                            @endphp
                            <div class="status-history-card {{ $cardClass }}">
                                <div class="status-badge-card">
                                    {{ ucfirst(str_replace(['-', '_'], ' ', $history->status)) }}
                                </div>
                                <div class="status-date">
                                    {{ $history->created_at->format('F d, Y') }}
                                </div>
                                @if($history->notes)
                                    <div class="status-notes">
                                        {{ $history->notes }}
                                    </div>
                                @endif
                                <div class="status-user">
                                    By: <strong>{{ $history->createdBy?->username ?? 'System' }}</strong>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="status-history-empty">
                        <p>No status history available. Add the first status above.</p>
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-close-details" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Initialize tooltips if any
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Dark Mode Toggle Function
    function toggleDarkMode() {
        const toggle = document.getElementById('darkModeToggle');
        const body = document.body;
        
        if (toggle.checked) {
            body.classList.add('dark-mode');
            localStorage.setItem('darkMode', 'enabled');
        } else {
            body.classList.remove('dark-mode');
            localStorage.setItem('darkMode', 'disabled');
        }
    }

    // Load dark mode preference on page load
    document.addEventListener('DOMContentLoaded', function() {
        const darkMode = localStorage.getItem('darkMode');
        const toggle = document.getElementById('darkModeToggle');
        
        if (darkMode === 'enabled') {
            if (toggle) toggle.checked = true;
            document.body.classList.add('dark-mode');
        } else {
            if (toggle) toggle.checked = false;
            document.body.classList.remove('dark-mode');
        }
    });

    // Listen for dark mode changes from other pages
    window.addEventListener('storage', function(e) {
        if (e.key === 'darkMode') {
            const toggle = document.getElementById('darkModeToggle');
            if (e.newValue === 'enabled') {
                if (toggle) toggle.checked = true;
                document.body.classList.add('dark-mode');
            } else {
                if (toggle) toggle.checked = false;
                document.body.classList.remove('dark-mode');
            }
        }
    });

    // Update modal when dark mode changes
    const statusHistoryModal = document.getElementById('statusHistoryModal');
    if (statusHistoryModal) {
        statusHistoryModal.addEventListener('show.bs.modal', function() {
            // Ensure dark mode is applied when modal opens
            const darkMode = localStorage.getItem('darkMode');
            if (darkMode === 'enabled') {
                document.body.classList.add('dark-mode');
            } else {
                document.body.classList.remove('dark-mode');
            }
        });
    }
</script>
@endpush
