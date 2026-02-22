@extends('layouts.app')

@section('title', 'Rate Revision Alert - Send to Visited Customers')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Send Rate Revision Alert to Visited Customers</h2>
                <a href="{{ route('admin.email-automations.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Automations
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card text-center" style="background: #dc3545; color: white;">
                        <div class="card-body">
                            <h5 class="card-title">Visited Customers</h5>
                            <h1 class="display-4 mb-0">{{ $visitedCustomersCount }}</h1>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Rate Revision Alert Details</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.rate-revision.customer-alert.send') }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">New Rate <span class="text-danger">*</span></label>
                                <input type="number" name="new_rate" class="form-control @error('new_rate') is-invalid @enderror" 
                                       value="{{ old('new_rate') }}" required step="0.01" min="0" placeholder="e.g., 5000000">
                                @error('new_rate')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Revision Date (Effective From) <span class="text-danger">*</span></label>
                                <input type="date" name="revision_date" class="form-control @error('revision_date') is-invalid @enderror" 
                                       value="{{ old('revision_date') }}" required min="{{ date('Y-m-d') }}">
                                @error('revision_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label">Additional Notes (Optional)</label>
                                <textarea name="admin_notes" class="form-control @error('admin_notes') is-invalid @enderror" 
                                          rows="3" placeholder="Enter any additional information...">{{ old('admin_notes') }}</textarea>
                                @error('admin_notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label">Filter by Channel Partner (Optional)</label>
                                <select name="broker_id" class="form-select">
                                    <option value="">All Channel Partners</option>
                                    @foreach(\App\Models\Broker::where('verification_status', 'verified')->where('status', 'active')->orderBy('company_name')->get() as $broker)
                                        <option value="{{ $broker->id }}" {{ old('broker_id') == $broker->id ? 'selected' : '' }}>
                                            {{ $broker->company_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Leave empty to send to all visited customers</small>
                            </div>
                        </div>

                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle"></i>
                            <strong>Important:</strong> This will send rate revision alerts to all customers who have at least one site visit record.
                            <br><strong>Total customers to receive email:</strong> {{ $visitedCustomersCount }}
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.email-automations.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary" {{ $visitedCustomersCount == 0 ? 'disabled' : '' }}>
                                <i class="bi bi-send"></i> Send Rate Revision Alert to All Visited Customers
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

