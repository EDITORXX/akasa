@extends('layouts.app')

@section('title', 'Color Settings - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1"><i class="bi bi-palette me-2"></i>Color Settings</h2>
                    <p class="text-muted mb-0">Customize application colors (Universal for all users)</p>
                </div>
                <form action="{{ route('admin.color-settings.reset') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-warning" onclick="return confirm('Are you sure you want to reset all colors to default?');">
                        <i class="bi bi-arrow-counterclockwise me-2"></i>Reset to Default
                    </button>
                </form>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.color-settings.update-bulk') }}" id="colorSettingsForm">
        @csrf
        
        @foreach($colors as $category => $settings)
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-folder me-2"></i>{{ ucfirst($category) }} Colors
                        <span class="badge bg-primary ms-2">{{ $settings->count() }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach($settings as $setting)
                            <div class="col-md-6 col-lg-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div>
                                        <label class="form-label mb-1">
                                            {{ $setting->setting_name }}
                                            @if($setting->description)
                                                <small class="text-muted d-block">{{ $setting->description }}</small>
                                            @endif
                                        </label>
                                        <div class="input-group">
                                            <input type="color" 
                                                   class="form-control form-control-color" 
                                                   id="color_{{ $setting->setting_key }}"
                                                   value="{{ $setting->color_value }}"
                                                   style="width: 60px; height: 38px; cursor: pointer;"
                                                   onchange="updateColorPreview('{{ $setting->setting_key }}', this.value)">
                                            <input type="text" 
                                                   class="form-control" 
                                                   name="colors[{{ $setting->setting_key }}]"
                                                   id="input_{{ $setting->setting_key }}"
                                                   value="{{ $setting->color_value }}"
                                                   pattern="^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$"
                                                   placeholder="#FFFFFF"
                                                   required>
                                        </div>
                                    </div>
                                    <div class="color-preview" 
                                         id="preview_{{ $setting->setting_key }}"
                                         style="width: 60px; height: 60px; background: {{ $setting->color_value }}; border: 2px solid #ddd; border-radius: 8px; flex-shrink: 0;">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach

        <div class="card mb-4 shadow-sm border-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1"><i class="bi bi-info-circle me-2"></i>Color Preview</h5>
                        <p class="text-muted mb-0 small">Changes will apply universally to all users after saving</p>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-save me-2"></i>Save All Colors
                    </button>
                </div>
            </div>
        </div>
    </form>

    <!-- Phone Number Masking Setting -->
    <div class="card mb-4 shadow-sm border-primary">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="bi bi-shield-lock me-2"></i>Phone Number Masking
            </h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.general-settings.update') }}" id="phoneMaskingForm">
                @csrf
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h6 class="mb-1">Enable Phone Number Masking</h6>
                        <p class="text-muted mb-0 small">
                            When enabled, Manager and CRM users will see masked phone numbers (e.g., 98xxxxx210).
                            Admin can always see full phone numbers.
                        </p>
                        <p class="text-muted mb-0 small mt-2">
                            <strong>Mask Format:</strong> First 2 digits + xxxxx + Last 3 digits
                            <br>
                            <strong>Example:</strong> 9876543210 → 98xxxxx210
                        </p>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="form-check form-switch form-switch-lg">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   id="phoneMaskingEnabled"
                                   name="phone_masking_enabled"
                                   value="1"
                                   {{ \App\Models\GeneralSetting::isPhoneMaskingEnabled() ? 'checked' : '' }}
                                   onchange="document.getElementById('phoneMaskingForm').submit();">
                            <label class="form-check-label" for="phoneMaskingEnabled">
                                <strong id="maskingStatus">
                                    {{ \App\Models\GeneralSetting::isPhoneMaskingEnabled() ? 'Enabled' : 'Disabled' }}
                                </strong>
                            </label>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Channel Partner Profile Editing Setting -->
    <div class="card mb-4 shadow-sm border-success">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">
                <i class="bi bi-person-check me-2"></i>Channel Partner Profile Editing
            </h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.general-settings.update') }}" id="brokerProfileForm">
                @csrf
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h6 class="mb-1">Enable Channel Partner Profile Editing</h6>
                        <p class="text-muted mb-0 small">
                            When enabled, verified brokers can edit their own profile information (name, address, contact, etc.).
                            Individual brokers cannot add employees or change manager assignment.
                        </p>
                        <p class="text-muted mb-0 small mt-2">
                            <strong>Note:</strong> Channel Partners can only edit basic information, not registration type, status, or manager assignment.
                            Admin always has full control.
                        </p>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="form-check form-switch form-switch-lg">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   id="brokerProfileEnabled"
                                   name="broker_profile_editing_enabled"
                                   value="1"
                                   {{ \App\Models\GeneralSetting::getValue('broker_profile_editing_enabled', '0') === '1' ? 'checked' : '' }}
                                   onchange="document.getElementById('brokerProfileForm').submit();">
                            <label class="form-check-label" for="brokerProfileEnabled">
                                <strong id="profileStatus">
                                    {{ \App\Models\GeneralSetting::getValue('broker_profile_editing_enabled', '0') === '1' ? 'Enabled' : 'Disabled' }}
                                </strong>
                            </label>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Sync color picker and text input
    document.querySelectorAll('input[type="color"]').forEach(colorPicker => {
        const key = colorPicker.id.replace('color_', '');
        const textInput = document.getElementById('input_' + key);
        const preview = document.getElementById('preview_' + key);
        
        colorPicker.addEventListener('input', function() {
            textInput.value = this.value;
            preview.style.background = this.value;
            applyColorPreview(key, this.value);
        });
        
        textInput.addEventListener('input', function() {
            if (this.value.match(/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/)) {
                colorPicker.value = this.value;
                preview.style.background = this.value;
                applyColorPreview(key, this.value);
            }
        });
    });

    function updateColorPreview(key, color) {
        document.getElementById('input_' + key).value = color;
        document.getElementById('preview_' + key).style.background = color;
        applyColorPreview(key, color);
    }

    function applyColorPreview(key, color) {
        // Apply preview to header elements
        if (key === 'header_text_color') {
            document.querySelectorAll('.navbar .nav-link, .navbar .navbar-brand, .navbar .dropdown-toggle').forEach(el => {
                el.style.color = color + ' !important';
            });
        }
        if (key === 'header_background_color') {
            document.querySelector('.navbar').style.background = color;
        }
        if (key === 'primary_color') {
            document.querySelector(':root').style.setProperty('--primary-color', color);
            document.querySelectorAll('.btn-primary').forEach(el => {
                el.style.backgroundColor = color;
            });
        }
    }
</script>

<style>
    .form-control-color {
        padding: 0;
        border: 2px solid #ddd;
        border-radius: 6px;
    }
    
    .color-preview {
        transition: all 0.3s ease;
    }
    
    .color-preview:hover {
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
</style>
@endsection

