@extends('layouts.app')

@section('title', 'Create Channel Partner')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">Create New Channel Partner (Admin Registration)</h1>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('brokers.store') }}" enctype="multipart/form-data">
                @csrf

                <h5 class="mb-3 text-primary">Business Information</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Registration Type <span class="text-danger">*</span></label>
                        <select name="registration_type" class="form-select @error('registration_type') is-invalid @enderror" required>
                            <option value="">Select Type</option>
                            <option value="firm" {{ old('registration_type') === 'firm' ? 'selected' : '' }}>Firm</option>
                            <option value="individual" {{ old('registration_type') === 'individual' ? 'selected' : '' }}>Individual</option>
                        </select>
                        @error('registration_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Company/Firm Name <span class="text-danger">*</span></label>
                        <input type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name') }}" required>
                        @error('company_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Owner Name</label>
                        <input type="text" name="owner_name" class="form-control @error('owner_name') is-invalid @enderror" value="{{ old('owner_name') }}">
                        @error('owner_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Assigned Manager</label>
                        <select name="assigned_manager_id" class="form-select">
                            <option value="">Select Manager (Optional)</option>
                            @foreach($managers as $manager)
                                <option value="{{ $manager->id }}" {{ old('assigned_manager_id') == $manager->id ? 'selected' : '' }}>
                                    {{ $manager->username }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Work Address <span class="text-danger">*</span></label>
                    <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="3" required>{{ old('address') }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
                        <input type="tel" name="contact_number" class="form-control @error('contact_number') is-invalid @enderror" value="{{ old('contact_number') }}" required>
                        @error('contact_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Alternate Number</label>
                        <input type="tel" name="alternate_number" class="form-control @error('alternate_number') is-invalid @enderror" value="{{ old('alternate_number') }}">
                        @error('alternate_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="suspended" {{ old('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Account Details</label>
                    <textarea name="account_details" class="form-control" rows="3" placeholder="Account Number, IFSC Code, Bank Name">{{ old('account_details') }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">GST Number</label>
                        <input type="text" name="gst" class="form-control" value="{{ old('gst') }}" maxlength="50">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">RERA Registration Number</label>
                        <input type="text" name="rera_reg_no" class="form-control" value="{{ old('rera_reg_no') }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Documents (Optional)</label>
                    <input type="file" name="documents" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                    <small class="form-text text-muted">Upload PDF, DOC, DOCX, JPG, PNG (Max 10MB)</small>
                </div>

                <hr class="my-4">

                <h5 class="mb-3 text-primary">Login Account Details</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}" placeholder="Leave empty to use company name">
                        <small class="form-text text-muted">If empty, company name will be used</small>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Phone Number (for login)</label>
                        <input type="tel" name="phone_number" class="form-control @error('phone_number') is-invalid @enderror" value="{{ old('phone_number') }}" placeholder="Leave empty to use contact number">
                        <small class="form-text text-muted">If empty, contact number will be used</small>
                        @error('phone_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">PIN</label>
                        <input type="text" name="pin" class="form-control @error('pin') is-invalid @enderror" value="{{ old('pin') }}" placeholder="4-10 characters" minlength="4" maxlength="10">
                        <small class="form-text text-muted">If empty, a secure random PIN will be auto-generated</small>
                        @error('pin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="auto_verify" id="auto_verify" value="1" {{ old('auto_verify') ? 'checked' : '' }}>
                        <label class="form-check-label" for="auto_verify">
                            <strong>Auto Verify & Activate Login</strong>
                            <br><small class="text-muted">Check this to automatically verify the channel partner and create their login account</small>
                        </label>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('brokers.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Create Channel Partner</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
