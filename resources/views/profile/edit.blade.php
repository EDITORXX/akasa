@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-1"><i class="bi bi-person-circle me-2"></i>My Profile</h2>
            <p class="text-muted mb-0">Manage your profile information and settings</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @php
        $profileImageRelative = $user->profile_picture ? 'profiles/' . ltrim($user->profile_picture, '/') : null;
        $hasProfileImage = $profileImageRelative && \Illuminate\Support\Facades\Storage::disk('public')->exists($profileImageRelative);
    @endphp

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Profile</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Profile Picture -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <label class="form-label">Profile Picture</label>
                                <div class="d-flex align-items-center gap-4">
                                    <div>
                                        @if($hasProfileImage)
                                            <img src="{{ asset('storage/' . $profileImageRelative) }}" 
                                                 alt="Profile" 
                                                 class="rounded-circle" 
                                                 style="width: 100px; height: 100px; object-fit: cover; border: 3px solid #ddd;">
                                        @else
                                            <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center" 
                                                 style="width: 100px; height: 100px;">
                                                <i class="bi bi-person fs-1 text-white"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1">
                                        <input type="file" 
                                               class="form-control @error('profile_picture') is-invalid @enderror" 
                                               id="profile_picture"
                                               name="profile_picture"
                                               accept="image/*"
                                               onchange="previewImage(this, 'profilePreview')">
                                        <small class="text-muted">Max size: 2MB. Formats: JPG, PNG, GIF</small>
                                        @error('profile_picture')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div id="profilePreview" class="mt-2"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <!-- Name -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Name</label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       name="name"
                                       value="{{ old('name', $user->name ?? $user->username) }}"
                                       placeholder="Enter your name">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Username</label>
                                <input type="text" 
                                       class="form-control" 
                                       value="{{ $user->username }}"
                                       disabled>
                                <small class="text-muted">Username cannot be changed</small>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Email Address</label>
                                <input type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       name="email"
                                       value="{{ old('email', $user->email) }}"
                                       placeholder="Enter email address">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone Number</label>
                                <input type="text" 
                                       class="form-control" 
                                       value="{{ $user->phone_number }}"
                                       disabled>
                                <small class="text-muted">Phone number cannot be changed</small>
                            </div>
                        </div>

                        <!-- PIN Update Section -->
                        <div class="row mb-3">
                            <div class="col-12">
                                <hr>
                                <h5 class="mb-3"><i class="bi bi-shield-lock me-2"></i>Change PIN</h5>
                                <p class="text-muted small mb-3">To change your PIN, enter your current PIN and choose a new one. Leave fields empty to keep your current PIN.</p>
                            </div>
                        </div>
                        
                        @if(!empty($user->pin))
                        <!-- Current PIN Verification (only if user has a PIN) -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Current PIN <span class="text-danger">*</span></label>
                                <input type="password" 
                                       class="form-control @error('current_pin') is-invalid @enderror" 
                                       name="current_pin"
                                       id="current_pin"
                                       placeholder="Enter your current PIN"
                                       maxlength="10"
                                       autocomplete="off">
                                <small class="text-muted">Required to change PIN</small>
                                @error('current_pin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Role</label>
                                <input type="text" 
                                       class="form-control" 
                                       value="{{ ucfirst($user->role) }}"
                                       disabled>
                            </div>
                        </div>
                        @endif
                        
                        <!-- New PIN and Confirmation -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">New PIN</label>
                                <input type="password" 
                                       class="form-control @error('new_pin') is-invalid @enderror" 
                                       name="new_pin"
                                       id="new_pin"
                                       placeholder="Enter new PIN (4-10 digits)"
                                       minlength="4"
                                       maxlength="10"
                                       autocomplete="new-password">
                                <small class="text-muted">4-10 digits. Leave empty to keep current PIN</small>
                                @error('new_pin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Confirm New PIN</label>
                                <input type="password" 
                                       class="form-control @error('new_pin_confirmation') is-invalid @enderror" 
                                       name="new_pin_confirmation"
                                       id="new_pin_confirmation"
                                       placeholder="Confirm new PIN"
                                       minlength="4"
                                       maxlength="10"
                                       autocomplete="new-password">
                                <small class="text-muted">Re-enter new PIN to confirm</small>
                                @error('new_pin_confirmation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        @if(empty($user->pin))
                        <!-- If user doesn't have a PIN, show role field here -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Role</label>
                                <input type="text" 
                                       class="form-control" 
                                       value="{{ ucfirst($user->role) }}"
                                       disabled>
                            </div>
                        </div>
                        @endif

                        @if($user->isBroker() && $broker)
                            <hr>
                            <h5 class="mb-3"><i class="bi bi-building me-2"></i>Channel Partner Information</h5>
                            
                            @if($broker->registration_type === 'firm')
                                <!-- Firm Logo -->
                                <div class="row mb-3">
                                    <div class="col-12">
                                        <label class="form-label">Company Logo</label>
                                        <div class="d-flex align-items-center gap-4">
                                            <div>
                                                @if($broker->logo)
                                                    <img src="{{ asset('storage/brokers/logos/' . $broker->logo) }}" 
                                                         alt="Logo" 
                                                         style="width: 100px; height: 100px; object-fit: contain; border: 2px solid #ddd; padding: 5px;">
                                                @else
                                                    <div class="bg-light d-flex align-items-center justify-content-center" 
                                                         style="width: 100px; height: 100px; border: 2px dashed #ddd;">
                                                        <i class="bi bi-image fs-3 text-muted"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="flex-grow-1">
                                                <input type="file" 
                                                       class="form-control @error('logo') is-invalid @enderror" 
                                                       id="logo"
                                                       name="logo"
                                                       accept="image/*"
                                                       onchange="previewImage(this, 'logoPreview')">
                                                <small class="text-muted">Max size: 2MB. Formats: JPG, PNG, GIF</small>
                                                @error('logo')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div id="logoPreview" class="mt-2"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <!-- Individual Photo -->
                                <div class="row mb-3">
                                    <div class="col-12">
                                        <label class="form-label">Your Photo</label>
                                        <div class="d-flex align-items-center gap-4">
                                            <div>
                                                @if($broker->photo)
                                                    <img src="{{ asset('storage/brokers/photos/' . $broker->photo) }}" 
                                                         alt="Photo" 
                                                         class="rounded-circle" 
                                                         style="width: 100px; height: 100px; object-fit: cover; border: 3px solid #ddd;">
                                                @else
                                                    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center" 
                                                         style="width: 100px; height: 100px;">
                                                        <i class="bi bi-person fs-1 text-white"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="flex-grow-1">
                                                <input type="file" 
                                                       class="form-control @error('photo') is-invalid @enderror" 
                                                       id="photo"
                                                       name="photo"
                                                       accept="image/*"
                                                       onchange="previewImage(this, 'photoPreview')">
                                                <small class="text-muted">Max size: 2MB. Formats: JPG, PNG, GIF</small>
                                                @error('photo')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div id="photoPreview" class="mt-2"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endif

                        <div class="row mt-4">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-save me-2"></i>Save Changes
                                </button>
                                <a href="{{ route('dashboard.index') }}" class="btn btn-secondary btn-lg ms-2">
                                    <i class="bi bi-x-circle me-2"></i>Cancel
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Profile Summary Card -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Profile Summary</h5>
                </div>
                <div class="card-body text-center">
                    @if($hasProfileImage)
                        <img src="{{ asset('storage/' . $profileImageRelative) }}" 
                             alt="Profile" 
                             class="rounded-circle mb-3" 
                             style="width: 120px; height: 120px; object-fit: cover; border: 4px solid #0dcaf0;">
                    @else
                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center mx-auto mb-3" 
                             style="width: 120px; height: 120px;">
                            <i class="bi bi-person fs-1 text-white"></i>
                        </div>
                    @endif
                    <h4>{{ $user->name ?? $user->username }}</h4>
                    <p class="text-muted mb-2">{{ ucfirst($user->role) }}</p>
                    <hr>
                    <div class="text-start">
                        <p class="mb-2"><strong>Username:</strong> {{ $user->username }}</p>
                        <p class="mb-2"><strong>Email:</strong> {{ $user->email ?? 'Not set' }}</p>
                        <p class="mb-2"><strong>Phone:</strong> {{ $user->phone_number ?? 'Not set' }}</p>
                        @if($user->isBroker() && $broker)
                            <hr>
                            <p class="mb-2"><strong>Channel Partner Type:</strong> {{ ucfirst($broker->registration_type) }}</p>
                            <p class="mb-2"><strong>Company:</strong> {{ $broker->company_name ?? $broker->owner_name }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function previewImage(input, previewId) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById(previewId);
                preview.innerHTML = '<img src="' + e.target.result + '" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    // PIN validation - require current PIN if new PIN is entered (for users with existing PIN)
    document.addEventListener('DOMContentLoaded', function() {
        const currentPinField = document.getElementById('current_pin');
        const newPinField = document.getElementById('new_pin');
        const confirmPinField = document.getElementById('new_pin_confirmation');
        const form = document.querySelector('form[action*="profile.update"]');
        
        if (form && currentPinField && newPinField) {
            form.addEventListener('submit', function(e) {
                // If new PIN is entered and user has an existing PIN, current PIN is required
                if (newPinField.value && currentPinField && currentPinField.value === '') {
                    e.preventDefault();
                    currentPinField.focus();
                    currentPinField.classList.add('is-invalid');
                    alert('Please enter your current PIN to change it.');
                    return false;
                }
                
                // Validate PIN confirmation match
                if (newPinField.value && newPinField.value !== confirmPinField.value) {
                    e.preventDefault();
                    confirmPinField.focus();
                    confirmPinField.classList.add('is-invalid');
                    alert('New PIN and confirmation do not match.');
                    return false;
                }
                
                // Validate PIN length
                if (newPinField.value && (newPinField.value.length < 4 || newPinField.value.length > 10)) {
                    e.preventDefault();
                    newPinField.focus();
                    newPinField.classList.add('is-invalid');
                    alert('PIN must be between 4 and 10 digits.');
                    return false;
                }
            });
            
            // Real-time PIN confirmation validation
            if (confirmPinField) {
                confirmPinField.addEventListener('input', function() {
                    if (newPinField.value && this.value && newPinField.value !== this.value) {
                        this.classList.add('is-invalid');
                    } else {
                        this.classList.remove('is-invalid');
                    }
                });
                
                newPinField.addEventListener('input', function() {
                    if (this.value && confirmPinField.value && this.value !== confirmPinField.value) {
                        confirmPinField.classList.add('is-invalid');
                    } else {
                        confirmPinField.classList.remove('is-invalid');
                    }
                });
            }
        }
    });
</script>
@endsection

