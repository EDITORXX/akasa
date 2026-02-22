@extends('layouts.app')

@section('title', 'Create User - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Create New User</h2>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Users
                </a>
            </div>

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.users.store') }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Username <span class="text-danger">*</span></label>
                                <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" 
                                       value="{{ old('username') }}" required>
                                @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" name="phone_number" class="form-control @error('phone_number') is-invalid @enderror" 
                                       value="{{ old('phone_number') }}" required>
                                @error('phone_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email (Optional)</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email') }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">PIN <span class="text-danger">*</span></label>
                                <input type="text" name="pin" class="form-control @error('pin') is-invalid @enderror" 
                                       value="{{ old('pin') }}" required minlength="4" maxlength="10">
                                <small class="text-muted">4-10 characters</small>
                                @error('pin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Role <span class="text-danger">*</span></label>
                                <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                                    <option value="">Select Role</option>
                                    @if(isset($allowedRoles))
                                        @if(in_array('admin', $allowedRoles))
                                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                                        @endif
                                        <option value="crm" {{ old('role') === 'crm' ? 'selected' : '' }}>CRM User</option>
                                        <option value="manager" {{ old('role') === 'manager' ? 'selected' : '' }}>Manager</option>
                                        <option value="support" {{ old('role') === 'support' ? 'selected' : '' }}>Technical Support</option>
                                    @else
                                        <option value="crm" {{ old('role') === 'crm' ? 'selected' : '' }}>CRM User</option>
                                        <option value="manager" {{ old('role') === 'manager' ? 'selected' : '' }}>Manager</option>
                                        <option value="support" {{ old('role') === 'support' ? 'selected' : '' }}>Technical Support</option>
                                    @endif
                                </select>
                                <small class="text-muted">
                                    @if(auth()->user()->isSuperAdmin())
                                        Admin, CRM, Manager, and Technical Support roles can be created here
                                    @else
                                        CRM, Manager, and Technical Support roles can be created here
                                    @endif
                                </small>
                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch mt-4">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" 
                                           {{ old('is_active', true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">
                                        <strong>Active</strong>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i>
                            <strong>Note:</strong> Channel Partner employees must be created by channel partners themselves from their own panel.
                            @if(auth()->user()->isSuperAdmin())
                                <strong>Super Admin</strong> can create Admin, CRM, Manager, and Technical Support users. Technical Support users will have restricted access based on Support Access configuration.
                            @else
                                CRM, Manager, and Technical Support users can be created here. Technical Support users will have restricted access based on Support Access configuration.
                            @endif
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Create User
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

