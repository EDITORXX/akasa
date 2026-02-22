@extends('layouts.app')

@section('title', 'Edit Channel Partner')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">Edit Channel Partner</h1>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('brokers.update', $broker->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    @if(isset($isSelfEdit) && !$isSelfEdit)
                        <!-- Admin can change registration type -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Registration Type <span class="text-danger">*</span></label>
                            <select name="registration_type" id="registration_type" class="form-select @error('registration_type') is-invalid @enderror" required onchange="toggleIndividualFields()">
                                <option value="firm" {{ $broker->registration_type === 'firm' ? 'selected' : '' }}>Firm</option>
                                <option value="individual" {{ $broker->registration_type === 'individual' ? 'selected' : '' }}>Individual</option>
                            </select>
                            @error('registration_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @else
                        <!-- Self-edit: Show registration type as read-only -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Registration Type</label>
                            <input type="text" class="form-control" value="{{ ucfirst($broker->registration_type) }}" readonly>
                            <input type="hidden" name="registration_type" value="{{ $broker->registration_type }}">
                        </div>
                    @endif

                    <div class="col-md-6 mb-3">
                        <label class="form-label" id="name_label">{{ $broker->registration_type === 'individual' ? 'Name' : 'Company Name' }} <span class="text-danger">*</span></label>
                        <input type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name', $broker->company_name) }}" required>
                        @error('company_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Individual-specific fields (always rendered, visibility controlled by JS) -->
                <div class="row" id="individual_fields" style="display: {{ $broker->registration_type === 'individual' ? 'block' : 'none' }};">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Aadhar Number</label>
                        <input type="text" name="aadhar_number" class="form-control @error('aadhar_number') is-invalid @enderror" value="{{ old('aadhar_number', $broker->aadhar_number) }}" maxlength="12" pattern="[0-9]{12}">
                        @error('aadhar_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">PAN Number</label>
                        <input type="text" name="pan_number" class="form-control @error('pan_number') is-invalid @enderror" value="{{ old('pan_number', $broker->pan_number) }}" maxlength="10" pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}" style="text-transform: uppercase;">
                        @error('pan_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Photo</label>
                        @if($broker->photo)
                            <div class="mb-2">
                                <img src="{{ asset($broker->photo) }}" alt="Current Photo" style="max-width: 100px; max-height: 100px; border-radius: 4px;">
                            </div>
                        @endif
                        <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror" accept="image/*">
                        <small class="form-text text-muted">Upload new photo to replace existing one</small>
                        @error('photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                @if($broker->registration_type === 'firm' && (!isset($isSelfEdit) || !$isSelfEdit))
                    <!-- Owner Name only for Firm -->
                    <div class="mb-3">
                        <label class="form-label">Owner Name</label>
                        <input type="text" name="owner_name" class="form-control" value="{{ old('owner_name', $broker->owner_name) }}">
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label">Address <span class="text-danger">*</span></label>
                    <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="3" required>{{ old('address', $broker->address) }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Contact Number <span class="text-danger">*</span></label>
                        <input type="tel" name="contact_number" class="form-control @error('contact_number') is-invalid @enderror" value="{{ old('contact_number', $broker->contact_number) }}" required>
                        @error('contact_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $broker->email) }}">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Account Details</label>
                    <textarea name="account_details" class="form-control" rows="3">{{ old('account_details', $broker->account_details) }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">GST Number</label>
                        <input type="text" name="gst" class="form-control" value="{{ old('gst', $broker->gst) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">RERA Registration Number</label>
                        <input type="text" name="rera_reg_no" class="form-control" value="{{ old('rera_reg_no', $broker->rera_reg_no) }}">
                    </div>
                </div>

                <!-- Manager Assignment (Admin only, Firm and Individual) -->
                @if(isset($isSelfEdit) && !$isSelfEdit && !empty($managers))
                    @if($broker->registration_type === 'firm' || $broker->registration_type === 'individual')
                    <div class="mb-3">
                        <label class="form-label">Assign Manager</label>
                        <select name="assigned_manager_id" class="form-select">
                            <option value="">None</option>
                            @foreach($managers as $manager)
                                <option value="{{ $manager->id }}" {{ $broker->assigned_manager_id === $manager->id ? 'selected' : '' }}>
                                    {{ $manager->username }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                @endif

                <!-- Status (Admin only) -->
                @if(isset($isSelfEdit) && !$isSelfEdit)
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="active" {{ $broker->status === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ $broker->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="suspended" {{ $broker->status === 'suspended' ? 'selected' : '' }}>Suspended</option>
                        </select>
                    </div>
                @endif

                <div class="d-flex justify-content-between">
                    <a href="{{ route('brokers.show', $broker->id) }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Profile</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleIndividualFields() {
        const registrationType = document.getElementById('registration_type').value;
        const individualFields = document.getElementById('individual_fields');
        const nameLabel = document.getElementById('name_label');
        
        if (registrationType === 'individual') {
            if (individualFields) individualFields.style.display = 'block';
            if (nameLabel) nameLabel.innerHTML = 'Name <span class="text-danger">*</span>';
        } else {
            if (individualFields) individualFields.style.display = 'none';
            if (nameLabel) nameLabel.innerHTML = 'Company Name <span class="text-danger">*</span>';
        }
    }
    
    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        toggleIndividualFields();
    });
</script>
@endpush
@endsection

