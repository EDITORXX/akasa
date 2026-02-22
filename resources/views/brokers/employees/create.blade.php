@extends('layouts.app')

@section('title', 'Add Employee')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">Add New Employee</h1>
            <p class="text-muted">Channel Partner: {{ $broker->company_name }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('brokers.employees.store', $broker->id) }}">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Employee Name <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="employee_name" 
                               class="form-control @error('employee_name') is-invalid @enderror" 
                               value="{{ old('employee_name') }}" 
                               required>
                        @error('employee_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
                        <input type="tel" 
                               name="employee_number" 
                               class="form-control @error('employee_number') is-invalid @enderror" 
                               value="{{ old('employee_number') }}" 
                               required
                               maxlength="20">
                        <small class="form-text text-muted">This will be used for login</small>
                        @error('employee_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email (Optional)</label>
                        <input type="email" 
                               name="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               value="{{ old('email') }}">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">PIN (Optional)</label>
                        <input type="text" 
                               name="pin" 
                               class="form-control @error('pin') is-invalid @enderror" 
                               value="{{ old('pin') }}"
                               minlength="4" 
                               maxlength="10"
                               placeholder="Leave empty for auto-generate">
                        <small class="form-text text-muted">4-10 characters. If empty, system will generate a secure PIN.</small>
                        @error('pin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Notes (Optional)</label>
                    <textarea name="notes" 
                              class="form-control" 
                              rows="3"
                              placeholder="Additional notes about this employee">{{ old('notes') }}</textarea>
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="send_invite" id="send_invite" value="1" {{ old('send_invite') ? 'checked' : '' }}>
                        <label class="form-check-label" for="send_invite">
                            <strong>Send Invite SMS/Email</strong>
                            <br><small class="text-muted">Send login credentials to employee via SMS/Email</small>
                        </label>
                    </div>
                </div>

                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> <strong>Note:</strong> After adding the employee, you will see the generated PIN. Share it securely with the employee for their first login.
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('brokers.employees.index', $broker->id) }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Add Employee</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
@endpush
@endsection
