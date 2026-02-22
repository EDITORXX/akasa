@extends('layouts.app')

@section('title', 'Rate Revision - Send to Channel Partners')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Send Rate Revision Email to Channel Partners</h2>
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

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Rate Revision Details</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.rate-revision.broker.send') }}">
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
                                <label class="form-label">Select Channel Partners <span class="text-danger">*</span></label>
                                <div class="card" style="max-height: 300px; overflow-y: auto;">
                                    <div class="card-body">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" id="select_all_brokers" onchange="selectAllBrokers(this)">
                                            <label class="form-check-label" for="select_all_brokers">
                                                <strong>Select All</strong>
                                            </label>
                                        </div>
                                        <hr>
                                        @forelse($brokers as $broker)
                                            <div class="form-check mb-2">
                                                <input class="form-check-input broker-checkbox" type="checkbox" name="broker_ids[]" 
                                                       value="{{ $broker->id }}" id="broker_{{ $broker->id }}" 
                                                       {{ in_array($broker->id, old('broker_ids', [])) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="broker_{{ $broker->id }}">
                                                    <strong>{{ $broker->company_name }}</strong>
                                                    @if($broker->email)
                                                        <br><small class="text-muted">{{ $broker->email }}</small>
                                                    @endif
                                                </label>
                                            </div>
                                        @empty
                                            <p class="text-muted">No verified channel partners found.</p>
                                        @endforelse
                                    </div>
                                </div>
                                @error('broker_ids')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i>
                            <strong>Note:</strong> This will send rate revision emails to the selected channel partners using the configured email automation template.
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.email-automations.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary" {{ $brokers->isEmpty() ? 'disabled' : '' }}>
                                <i class="bi bi-send"></i> Send Rate Revision Email
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function selectAllBrokers(checkbox) {
    const brokerCheckboxes = document.querySelectorAll('.broker-checkbox');
    brokerCheckboxes.forEach(cb => {
        cb.checked = checkbox.checked;
    });
}
</script>
@endsection

