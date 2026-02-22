@extends('layouts.app')

@section('title', 'Create Lead')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">Create New Lead</h1>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('leads.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Registration Type <span class="text-danger">*</span></label>
                        <select name="registration_type" class="form-select @error('registration_type') is-invalid @enderror" required>
                            <option value="">Select Type</option>
                            <option value="company" {{ old('registration_type') === 'company' ? 'selected' : '' }}>Company</option>
                            <option value="individual" {{ old('registration_type') === 'individual' ? 'selected' : '' }}>Individual</option>
                        </select>
                        @error('registration_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Client Name <span class="text-danger">*</span></label>
                        <input type="text" name="client_name" class="form-control @error('client_name') is-invalid @enderror" value="{{ old('client_name') }}" required>
                        @error('client_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Client Contact Number <span class="text-danger">*</span></label>
                        <input type="tel" name="client_contact_number" class="form-control @error('client_contact_number') is-invalid @enderror" value="{{ old('client_contact_number') }}" required>
                        @error('client_contact_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Occupation</label>
                        <input type="text" name="occupation" class="form-control" value="{{ old('occupation') }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Current Living City</label>
                        <input type="text" name="current_living_city" class="form-control" value="{{ old('current_living_city') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Visit Date</label>
                        <input type="date" name="visit_date" class="form-control" value="{{ old('visit_date') }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Preferred Size</label>
                        <input type="text" name="preferred_size" class="form-control" value="{{ old('preferred_size') }}" placeholder="e.g., 2BHK, 3BHK">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Client Budget</label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="number" name="client_budget" class="form-control @error('client_budget') is-invalid @enderror" value="{{ old('client_budget') }}" step="0.01" min="0">
                            <select name="budget_currency" class="form-select @error('budget_currency') is-invalid @enderror">
                                <option value="lakhs" {{ old('budget_currency', 'lakhs') === 'lakhs' ? 'selected' : '' }}>Lakhs</option>
                                <option value="cr" {{ old('budget_currency') === 'cr' ? 'selected' : '' }}>CR</option>
                            </select>
                        </div>
                        @error('client_budget')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        @error('budget_currency')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Finalize Time Period</label>
                        <input type="text" name="finalize_time_period" class="form-control" value="{{ old('finalize_time_period') }}" placeholder="e.g., 2 months">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Purpose</label>
                        <select name="purpose" class="form-select">
                            <option value="">Select Purpose</option>
                            <option value="investor" {{ old('purpose') === 'investor' ? 'selected' : '' }}>Investor</option>
                            <option value="end_user" {{ old('purpose') === 'end_user' ? 'selected' : '' }}>End User</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Remark</label>
                    <textarea name="remark" class="form-control" rows="3">{{ old('remark') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">Max size: 5MB. Supported formats: JPEG, PNG, JPG, GIF, WEBP</small>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('leads.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Create Lead</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

