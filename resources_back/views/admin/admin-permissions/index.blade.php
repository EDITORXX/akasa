@extends('layouts.app')

@section('title', 'Admin Permissions Configuration - Super Admin')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="mb-1">
                        <i class="bi bi-shield-lock text-danger"></i> Admin Permissions Configuration
                    </h1>
                    <p class="text-muted mb-0">Control which sections and features Admin users can access</p>
                </div>
                <div>
                    <form method="POST" action="{{ route('super-admin.admin-permissions.initialize') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-info" onclick="return confirm('This will reset all permissions to default values. Continue?')">
                            <i class="bi bi-arrow-clockwise"></i> Initialize Defaults
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        @foreach($availableSections as $section => $config)
            @php
                $permission = $permissions[$section] ?? null;
                $isEnabled = $permission ? $permission->is_enabled : true;
                $allowedActions = $permission ? ($permission->allowed_actions ?? $config['default_actions']) : $config['default_actions'];
                $allowedFeatures = $permission ? ($permission->allowed_features ?? $config['default_features']) : $config['default_features'];
            @endphp

            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 {{ $isEnabled ? 'border-success' : 'border-secondary' }}">
                    <div class="card-header {{ $isEnabled ? 'bg-success text-white' : 'bg-secondary text-white' }}">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">{{ $config['label'] }}</h5>
                            <div class="form-check form-switch">
                                <input class="form-check-input section-toggle" 
                                       type="checkbox" 
                                       data-section="{{ $section }}"
                                       {{ $isEnabled ? 'checked' : '' }}
                                       onchange="toggleSection('{{ $section }}', this.checked)">
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="text-muted small mb-3">{{ $config['description'] }}</p>

                        <form method="POST" action="{{ route('super-admin.admin-permissions.update', $section) }}" class="permission-form" data-section="{{ $section }}">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="is_enabled" value="{{ $isEnabled ? '1' : '0' }}" id="enabled_{{ $section }}">

                            <!-- Allowed Actions -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Allowed Actions:</label>
                                <div class="border rounded p-2" style="max-height: 150px; overflow-y: auto;">
                                    @foreach($config['default_actions'] as $action)
                                        <div class="form-check">
                                            <input class="form-check-input" 
                                                   type="checkbox" 
                                                   name="allowed_actions[]" 
                                                   value="{{ $action }}"
                                                   id="action_{{ $section }}_{{ $action }}"
                                                   {{ in_array($action, $allowedActions) ? 'checked' : '' }}
                                                   {{ !$isEnabled ? 'disabled' : '' }}>
                                            <label class="form-check-label small" for="action_{{ $section }}_{{ $action }}">
                                                {{ ucwords(str_replace('_', ' ', $action)) }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Allowed Features -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Allowed Features:</label>
                                <div class="border rounded p-2" style="max-height: 150px; overflow-y: auto;">
                                    @foreach($config['default_features'] as $feature)
                                        <div class="form-check">
                                            <input class="form-check-input" 
                                                   type="checkbox" 
                                                   name="allowed_features[]" 
                                                   value="{{ $feature }}"
                                                   id="feature_{{ $section }}_{{ $feature }}"
                                                   {{ in_array($feature, $allowedFeatures) ? 'checked' : '' }}
                                                   {{ !$isEnabled ? 'disabled' : '' }}>
                                            <label class="form-check-label small" for="feature_{{ $section }}_{{ $feature }}">
                                                {{ ucwords(str_replace('_', ' ', $feature)) }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-sm w-100" {{ !$isEnabled ? 'disabled' : '' }}>
                                <i class="bi bi-save"></i> Save Changes
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<script>
function toggleSection(section, enabled) {
    const form = document.querySelector(`form[data-section="${section}"]`);
    const enabledInput = document.getElementById(`enabled_${section}`);
    const checkboxes = form.querySelectorAll('input[type="checkbox"]:not(.section-toggle)');
    
    enabledInput.value = enabled ? '1' : '0';
    
    // Enable/disable checkboxes based on section state
    checkboxes.forEach(checkbox => {
        checkbox.disabled = !enabled;
        if (!enabled) {
            checkbox.checked = false;
        }
    });
    
    // Auto-save when toggling
    form.requestSubmit();
}

// Auto-save on checkbox change
document.querySelectorAll('.permission-form input[type="checkbox"]:not(.section-toggle)').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        const form = this.closest('form');
        const section = form.dataset.section;
        
        // Debounce: wait 1 second before saving
        clearTimeout(form.saveTimeout);
        form.saveTimeout = setTimeout(() => {
            form.requestSubmit();
        }, 1000);
    });
});
</script>
@endsection
