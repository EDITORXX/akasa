@extends('layouts.app')

@section('title', 'Edit Lead')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">Edit Lead</h1>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('leads.update', $lead->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Registration Type <span class="text-danger">*</span></label>
                        <select name="registration_type" class="form-select @error('registration_type') is-invalid @enderror" required>
                            <option value="company" {{ $lead->registration_type === 'company' ? 'selected' : '' }}>Company</option>
                            <option value="individual" {{ $lead->registration_type === 'individual' ? 'selected' : '' }}>Individual</option>
                        </select>
                        @error('registration_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Client Name <span class="text-danger">*</span></label>
                        <input type="text" name="client_name" class="form-control @error('client_name') is-invalid @enderror" value="{{ old('client_name', $lead->client_name) }}" required>
                        @error('client_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Client Contact Number <span class="text-danger">*</span></label>
                        <input type="tel" name="client_contact_number" class="form-control @error('client_contact_number') is-invalid @enderror" value="{{ old('client_contact_number', $lead->client_contact_number) }}" required>
                        @error('client_contact_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Occupation</label>
                        <input type="text" name="occupation" class="form-control" value="{{ old('occupation', $lead->occupation) }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Current Living City</label>
                        <input type="text" name="current_living_city" class="form-control" value="{{ old('current_living_city', $lead->current_living_city) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Visit Date</label>
                        <input type="date" name="visit_date" class="form-control" value="{{ old('visit_date', $lead->visit_date ? $lead->visit_date->format('Y-m-d') : '') }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Preferred Size</label>
                        <input type="text" name="preferred_size" class="form-control" value="{{ old('preferred_size', $lead->preferred_size) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Client Budget</label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="number" name="client_budget" class="form-control @error('client_budget') is-invalid @enderror" value="{{ old('client_budget', $lead->client_budget) }}" step="0.01" min="0">
                            <select name="budget_currency" class="form-select @error('budget_currency') is-invalid @enderror">
                                @php
                                    $currentCurrency = old('budget_currency', $lead->budget_currency ?? 'lakhs');
                                @endphp
                                <option value="lakhs" {{ $currentCurrency === 'lakhs' ? 'selected' : '' }}>Lakhs</option>
                                <option value="cr" {{ $currentCurrency === 'cr' ? 'selected' : '' }}>CR</option>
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
                        <input type="text" name="finalize_time_period" class="form-control" value="{{ old('finalize_time_period', $lead->finalize_time_period) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Purpose</label>
                        <select name="purpose" class="form-select">
                            <option value="">Select Purpose</option>
                            <option value="investor" {{ old('purpose', $lead->purpose) === 'investor' ? 'selected' : '' }}>Investor</option>
                            <option value="end_user" {{ old('purpose', $lead->purpose) === 'end_user' ? 'selected' : '' }}>End User</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Remark</label>
                    <textarea name="remark" class="form-control" rows="3">{{ old('remark', $lead->remark) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Image</label>
                    @if($lead->image_path)
                        <div class="mb-2">
                            <img src="{{ asset($lead->image_path) }}" alt="Current Image" style="max-height: 100px;" class="img-thumbnail">
                        </div>
                    @endif
                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">Leave empty to keep current image. Max size: 5MB</small>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('leads.show', $lead->id) }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Lead</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

