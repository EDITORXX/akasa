@extends('layouts.app')

@section('title', 'Role Access Management')

@section('content')
<style>
    .role-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        border: 2px solid #e0e0e0;
        transition: border-color 0.3s ease;
    }
    .role-card:hover {
        border-color: #667eea;
    }
    .role-card.locked {
        border-color: #dc3545;
        background: #fff5f5;
    }
    .role-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f0f0f0;
    }
    .module-checkbox {
        padding: 8px 12px;
        margin: 5px;
        border-radius: 8px;
        background: #f8f9fa;
        display: inline-block;
    }
    .module-checkbox input[type="checkbox"]:checked + label {
        font-weight: 600;
        color: #28a745;
    }
</style>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0">
                        <i class="bi bi-shield-check me-2"></i>Role Access Management
                    </h1>
                    <p class="text-muted mb-0">Configure module access and login status for each role</p>
                </div>
            </div>
        </div>
    </div>

    @foreach($roles as $roleKey => $roleName)
        @php
            // Skip Super Admin role from being configured (always enabled)
            if ($roleKey === 'super_admin') {
                continue;
            }
            
            $config = $configurations[$roleKey] ?? null;
            if (!$config) {
                $roleAccessService = app(\App\Services\RoleAccessService::class);
                $config = $roleAccessService->getConfiguration($roleKey);
            }
        @endphp

        <div class="card role-card {{ !$config->login_enabled ? 'locked' : '' }}">
            <div class="role-header">
                <div>
                    <h4 class="mb-1">
                        {{ $roleName }}
                        @if(!$config->login_enabled)
                            <span class="badge bg-danger ms-2">Login Disabled</span>
                        @else
                            <span class="badge bg-success ms-2">Login Enabled</span>
                        @endif
                    </h4>
                    <small class="text-muted">Role: {{ $roleKey }}</small>
                </div>
                <div>
                    @if($config->configured_by)
                        <small class="text-muted">
                            Configured by: {{ $config->configuredBy->name ?? $config->configuredBy->username ?? 'Unknown' }}
                            @if($config->configured_at)
                                on {{ $config->configured_at->format('M d, Y H:i') }}
                            @endif
                        </small>
                    @endif
                </div>
            </div>

            <form method="POST" action="{{ route('admin.role-access.update', $roleKey) }}" id="form_{{ $roleKey }}">
                @csrf

                <!-- Login Enable/Disable -->
                <div class="mb-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" 
                               name="login_enabled" 
                               id="login_enabled_{{ $roleKey }}" 
                               value="1"
                               {{ $config->login_enabled ? 'checked' : '' }}
                               onchange="toggleModuleAccess('{{ $roleKey }}')">
                        <label class="form-check-label fw-bold" for="login_enabled_{{ $roleKey }}">
                            Enable Login for {{ $roleName }}
                        </label>
                    </div>
                    <small class="form-text text-muted">
                        When disabled, users with this role cannot login. They will see "Module Locked" message.
                    </small>
                </div>

                <!-- Allowed Modules -->
                <div class="mb-4" id="modules_section_{{ $roleKey }}" style="{{ !$config->login_enabled ? 'opacity: 0.5; pointer-events: none;' : '' }}">
                    <label class="form-label fw-bold">Allowed Modules/Tabs</label>
                    <small class="form-text text-muted d-block mb-2">
                        Select which modules/tabs users with this role can access
                    </small>
                    <div class="row">
                        @foreach($modules as $moduleKey => $moduleName)
                            <div class="col-md-6 col-lg-4 mb-2">
                                <div class="module-checkbox">
                                    <input type="checkbox" 
                                           name="allowed_modules[]" 
                                           value="{{ $moduleKey }}" 
                                           id="module_{{ $roleKey }}_{{ $moduleKey }}"
                                           {{ in_array($moduleKey, $config->allowed_modules ?? []) ? 'checked' : '' }}
                                           {{ $moduleKey === 'dashboard' ? 'checked disabled' : '' }}
                                           {{ $moduleKey === 'dashboard' ? 'data-always-enabled="true"' : '' }}>
                                    <input type="hidden" name="allowed_modules[]" value="dashboard" {{ $moduleKey === 'dashboard' ? '' : 'style="display:none;"' }}>
                                    <label class="form-check-label ms-2" for="module_{{ $roleKey }}_{{ $moduleKey }}" {{ $moduleKey === 'dashboard' ? 'style="font-weight: bold; color: #28a745;"' : '' }}>
                                        {{ $moduleName }}
                                        @if($moduleKey === 'dashboard')
                                            <small class="text-muted d-block">(Always Enabled)</small>
                                        @endif
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Notes -->
                <div class="mb-3">
                    <label class="form-label">Notes (Optional)</label>
                    <textarea name="notes" class="form-control" rows="2" 
                              placeholder="Add notes about this configuration...">{{ $config->notes }}</textarea>
                </div>

                <!-- Submit Button -->
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i>Update {{ $roleName }} Access
                    </button>
                </div>
            </form>
        </div>
    @endforeach

    <!-- Information Card -->
    <div class="card">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">
                <i class="bi bi-info-circle me-2"></i>How It Works
            </h5>
        </div>
        <div class="card-body">
            <ul class="list-unstyled mb-0">
                <li class="mb-2">
                    <i class="bi bi-check-circle text-success me-2"></i>
                    <strong>Login Enable/Disable:</strong> When disabled, users with that role cannot login.
                </li>
                <li class="mb-2">
                    <i class="bi bi-check-circle text-success me-2"></i>
                    <strong>Allowed Modules:</strong> Select which tabs/modules each role can access.
                </li>
                <li class="mb-2">
                    <i class="bi bi-check-circle text-success me-2"></i>
                    <strong>Dashboard:</strong> Dashboard is always enabled by default for all users and cannot be disabled.
                </li>
                <li class="mb-2">
                    <i class="bi bi-check-circle text-success me-2"></i>
                    <strong>Module Locked:</strong> If a user tries to access a module they don't have permission for, they'll see "Module Locked" message.
                </li>
                <li class="mb-2">
                    <i class="bi bi-check-circle text-success me-2"></i>
                    <strong>Navigation:</strong> Users will only see menu items for modules they have access to.
                </li>
            </ul>
        </div>
    </div>
</div>

<script>
function toggleModuleAccess(roleKey) {
    const checkbox = document.getElementById('login_enabled_' + roleKey);
    const modulesSection = document.getElementById('modules_section_' + roleKey);
    const roleCard = checkbox.closest('.role-card');
    
    if (checkbox.checked) {
        modulesSection.style.opacity = '1';
        modulesSection.style.pointerEvents = 'auto';
        roleCard.classList.remove('locked');
    } else {
        modulesSection.style.opacity = '0.5';
        modulesSection.style.pointerEvents = 'none';
        roleCard.classList.add('locked');
        // Uncheck all modules when login is disabled
        modulesSection.querySelectorAll('input[type="checkbox"]').forEach(cb => {
            cb.checked = false;
        });
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    @foreach($roles as $roleKey => $roleName)
        toggleModuleAccess('{{ $roleKey }}');
    @endforeach
});
</script>
@endsection

