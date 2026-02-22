@extends('layouts.app')

@section('title', 'Support Dashboard')

@section('content')
<style>
    .support-dashboard-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }
    .support-access-info {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 30px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .module-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: 2px solid transparent;
    }
    .module-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        border-color: #667eea;
    }
    .module-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: white;
        margin-bottom: 15px;
    }
</style>

<div class="support-dashboard-container">
    <!-- Header -->
    <div class="support-access-info">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2 class="mb-2">
                    <i class="bi bi-shield-check me-2"></i>Technical Support Dashboard
                </h2>
                <p class="mb-0">
                    Access valid from <strong>{{ $config->start_date->format('F d, Y') }}</strong> 
                    to <strong>{{ $config->end_date->format('F d, Y') }}</strong>
                    @if($config->getRemainingDays() !== null)
                        - <strong>{{ $config->getRemainingDays() }} days remaining</strong>
                    @endif
                </p>
            </div>
            <div class="col-md-4 text-end">
                <div class="badge bg-light text-dark px-3 py-2" style="font-size: 14px;">
                    <i class="bi bi-clock me-2"></i>Limited Access Mode
                </div>
            </div>
        </div>
    </div>

    <!-- Available Modules -->
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="mb-3">
                <i class="bi bi-grid me-2"></i>Available Settings Modules
            </h4>
        </div>
    </div>

    <!-- Quick Access Cards -->
    <div class="row mb-4">
        <!-- Role Access Management Card -->
        @php
            $user = auth()->user();
            $roleAccessService = app(\App\Services\RoleAccessService::class);
            $canManageRoleAccess = $user->isAdmin() || ($user->role === 'support' && $roleAccessService->canAccessModule($user, 'role_access_management'));
        @endphp
        
        @if($canManageRoleAccess)
            <div class="col-md-6 mb-3">
                <div class="card" style="border: 2px solid #28a745;">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-shield-lock me-2"></i>Role Access Management
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-3">Configure which modules each role can access and enable/disable login for specific roles.</p>
                        <a href="{{ route('admin.role-access.index') }}" class="btn btn-success">
                            <i class="bi bi-gear me-2"></i>Manage Role Access
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <!-- Import/Export Card -->
        <div class="col-md-6 mb-3">
            <div class="card" style="border: 2px solid #667eea;">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-download me-2"></i>Import/Export Configuration
                    </h5>
                </div>
                <div class="card-body">
                    <p class="mb-3">Export or import system configurations (Forms, Automations, Widgets).</p>
                    <a href="{{ route('support.import-export.index') }}" class="btn btn-primary">
                        <i class="bi bi-arrow-right-circle me-2"></i>Go to Import/Export
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if(empty($allowedModules))
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>No modules available:</strong> You don't have access to any settings modules. Please contact administrator.
        </div>
    @else
        <div class="row">
            @foreach($allowedModules as $module)
                @php
                    $moduleInfo = [
                        'lockin_settings' => [
                            'title' => 'Lock-In Configuration',
                            'description' => 'Configure lock-in periods and settings',
                            'icon' => 'bi-lock-fill',
                            'route' => route('support.settings.lockin'),
                        ],
                        'duplicate_notification_settings' => [
                            'title' => 'Duplicate Notification Settings',
                            'description' => 'Configure duplicate lead notifications',
                            'icon' => 'bi-bell-fill',
                            'route' => route('support.settings.duplicate-notification'),
                        ],
                        'color_settings' => [
                            'title' => 'Color Settings',
                            'description' => 'Configure system color themes',
                            'icon' => 'bi-palette',
                            'route' => route('support.settings.color'),
                        ],
                        'system_settings' => [
                            'title' => 'System Settings',
                            'description' => 'System-wide configuration settings',
                            'icon' => 'bi-gear-fill',
                            'route' => route('lockin.settings'),
                        ],
                        'notification_settings' => [
                            'title' => 'Notification Settings',
                            'description' => 'Configure notification preferences',
                            'icon' => 'bi-envelope-fill',
                            'route' => route('admin.duplicate-notification-settings.index'),
                        ],
                        'user_settings' => [
                            'title' => 'User Settings',
                            'description' => 'User-wise visibility configuration',
                            'icon' => 'bi-people-fill',
                            'route' => route('admin.users.index'),
                        ],
                    ];
                    
                    $info = $moduleInfo[$module] ?? [
                        'title' => ucwords(str_replace('_', ' ', $module)),
                        'description' => 'Configuration settings',
                        'icon' => 'bi-gear',
                        'route' => '#',
                    ];
                @endphp

                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="module-card">
                        <div class="module-icon">
                            <i class="bi {{ $info['icon'] }}"></i>
                        </div>
                        <h5 class="mb-2">{{ $info['title'] }}</h5>
                        <p class="text-muted mb-3">{{ $info['description'] }}</p>
                        <a href="{{ $info['route'] }}" class="btn btn-primary w-100">
                            <i class="bi bi-arrow-right me-2"></i>Access Module
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Security Notice -->
    <div class="alert alert-info mt-4">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Security Notice:</strong> You are in a restricted access mode. You can only access the settings modules assigned to you. All your actions are logged for audit purposes.
    </div>
</div>
@endsection

