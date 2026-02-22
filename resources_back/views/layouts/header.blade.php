<nav class="navbar navbar-expand-lg navbar-dark mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('dashboard.index') }}">
            <img src="{{ asset('logo.png') }}" alt="Logo" height="30" class="me-2">
            Akasa Group
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                @if(auth()->user()->role === 'support')
                    <!-- Support User Navigation (Restricted) -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('support.dashboard') }}">
                            <i class="bi bi-speedometer2"></i> Support Dashboard
                        </a>
                    </li>
                @else
                    <!-- Regular User Navigation (Dynamic based on role access) -->
                    @php
                        $roleAccessService = app(\App\Services\RoleAccessService::class);
                        $user = auth()->user();
                    @endphp
                    
                    @if($user->isSuperAdmin())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('super-admin.dashboard') }}">
                                <i class="bi bi-speedometer2"></i> Super Admin Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dashboard.index') }}">
                                <i class="bi bi-grid"></i> Regular Dashboard
                            </a>
                        </li>
                    @elseif($roleAccessService->canAccessModule($user, 'dashboard'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dashboard.index') }}">Dashboard</a>
                        </li>
                    @endif
                    
                    @if($roleAccessService->canAccessModule($user, 'leads'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('leads.index') }}">Leads</a>
                        </li>
                    @endif
                    
                    @if($roleAccessService->canAccessModule($user, 'visits'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('visits.index') }}">Visits</a>
                        </li>
                    @endif
                    
                    @if($roleAccessService->canAccessModule($user, 'reports'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('reports.index') }}">
                                <i class="bi bi-file-earmark-text"></i> Reports
                            </a>
                        </li>
                    @endif
                @endif
                
                @if(($user->isAdmin() || $user->isManager()) && $roleAccessService->canAccessModule($user, 'brokers'))
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('brokers.index') }}">Brokers</a>
                    </li>
                @endif
                
                @if(auth()->user()->isBroker() && auth()->user()->broker_id)
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('brokers.employees.index', auth()->user()->broker_id) }}">My Team</a>
                    </li>
                @endif
                
                @if(auth()->user()->isAdmin())
                    <li class="nav-item">
                        {{-- <a class="nav-link" href="{{ route('companies.index') }}">Companies</a> --}}
                        {{-- Companies link removed - companies table doesn't exist --}}
                    </li>
                @endif
                
                @if(($user->isSuperAdmin() || $user->isAdmin()) && ($user->isSuperAdmin() || $roleAccessService->canAccessModule($user, 'settings')))
                    <!-- Settings Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="settingsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-gear"></i> Settings
                            @if($user->isSuperAdmin())
                                <span class="badge bg-danger ms-1" style="font-size: 8px;">SA</span>
                            @endif
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="settingsDropdown">
                            <li><h6 class="dropdown-header">System Settings</h6></li>
                            <li><a class="dropdown-item" href="{{ route('admin.users.index') }}">
                                <i class="bi bi-people me-2"></i> Users
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.forms.index') }}">
                                <i class="bi bi-file-earmark-text me-2"></i> Form Builder
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.widgets.index') }}">
                                <i class="bi bi-grid-3x3-gap me-2"></i> Dashboard Widgets
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('lockin.settings') }}">
                                <i class="bi bi-lock me-2"></i> Lock-In Settings
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.duplicate-notification-settings.index') }}">
                                <i class="bi bi-bell-fill me-2"></i> Duplicate Notification Settings
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.activity-logs.index') }}">
                                <i class="bi bi-clock-history me-2"></i> Activity Logs
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.support-access.index') }}">
                                <i class="bi bi-shield-lock me-2"></i> Support Access
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.role-access.index') }}">
                                <i class="bi bi-shield-check me-2"></i> Role Access Management
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.color-settings.index') }}">
                                <i class="bi bi-palette me-2"></i> Color Settings
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('admin.email-automations.index') }}">
                                <i class="bi bi-envelope me-2"></i> Email Automation
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><h6 class="dropdown-header">Rate Management</h6></li>
                            <li><a class="dropdown-item" href="{{ route('admin.rate-revision.broker') }}">
                                <i class="bi bi-currency-exchange me-2"></i> Rate Revision
                            </a></li>
                            @if(auth()->user()->isAdmin() || auth()->user()->isManager())
                                <li><a class="dropdown-item" href="{{ route('admin.rate-revision.customer-alert') }}">
                                    <i class="bi bi-bell me-2"></i> Rate Alert
                                </a></li>
                            @endif
                        </ul>
                    </li>
                @elseif(auth()->user()->isManager())
                    <!-- Manager Settings Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="settingsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-gear"></i> Settings
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="settingsDropdown">
                            <li><h6 class="dropdown-header">Dashboard Settings</h6></li>
                            <li><a class="dropdown-item" href="{{ route('admin.widgets.index') }}">
                                <i class="bi bi-grid-3x3-gap me-2"></i> Dashboard Widgets
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><h6 class="dropdown-header">Rate Management</h6></li>
                            <li><a class="dropdown-item" href="{{ route('admin.rate-revision.customer-alert') }}">
                                <i class="bi bi-bell me-2"></i> Rate Alert
                            </a></li>
                        </ul>
                    </li>
                @elseif(auth()->user()->isBroker() && auth()->user()->broker_id)
                    <!-- Broker Settings Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="settingsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-gear"></i> Settings
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="settingsDropdown">
                            <li><h6 class="dropdown-header">Dashboard Settings</h6></li>
                            <li><a class="dropdown-item" href="{{ route('admin.widgets.index') }}">
                                <i class="bi bi-grid-3x3-gap me-2"></i> Dashboard Widgets
                            </a></li>
                        </ul>
                    </li>
                @endif
            </ul>
            
            <ul class="navbar-nav">
                <!-- Global Dark Mode Toggle -->
                <li class="nav-item">
                    <div class="dark-mode-toggle-header d-flex align-items-center px-2">
                        <label for="darkModeToggleHeader" class="me-2 mb-0" style="color: white; font-size: 12px; cursor: pointer;">Light</label>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="darkModeToggleHeader" onchange="toggleDarkMode()" style="cursor: pointer;">
                        </div>
                        <label for="darkModeToggleHeader" class="ms-2 mb-0" style="color: white; font-size: 12px; cursor: pointer;">Dark</label>
                    </div>
                </li>

                @if(auth()->user()->isBroker() && auth()->user()->broker_id)
                    <!-- Notification Bell -->
                    <li class="nav-item dropdown">
                        <a class="nav-link position-relative" href="#" id="notificationDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-bell fs-5"></i>
                            <span id="notificationBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display: none;">
                                0
                            </span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end notification-dropdown" style="width: 350px; max-height: 400px; overflow-y: auto;">
                            <li><h6 class="dropdown-header">Notifications</h6></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <div id="notificationsList" class="px-3 py-2 text-center text-muted">
                                    <small>Loading notifications...</small>
                                </div>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <div class="d-flex justify-content-between px-3 py-2">
                                    <a href="#" class="text-decoration-none" id="markAllRead" style="display: none;">Mark all as read</a>
                                    <a href="{{ route('notifications.preferences') }}" class="text-decoration-none ms-auto">Settings</a>
                                </div>
                            </li>
                        </ul>
                    </li>
                @endif
                
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        {{ auth()->user()->username }} 
                        @if(auth()->user()->isSuperAdmin())
                            <span class="badge bg-danger ms-1" style="font-size: 10px;">Super Admin</span>
                        @else
                            ({{ ucfirst(auth()->user()->role) }})
                        @endif
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}">
                            <i class="bi bi-person-circle me-2"></i> My Profile
                        </a></li>
                        @if(auth()->user()->isBroker() && auth()->user()->broker_id)
                            <li><a class="dropdown-item" href="{{ route('notifications.preferences') }}">
                                <i class="bi bi-bell me-2"></i> Notification Settings
                            </a></li>
                        @endif
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="#" id="clearCacheBtn" onclick="event.preventDefault(); clearCache();">
                                <i class="bi bi-arrow-clockwise me-2"></i> Clear Cache
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Cache Clear Script -->
<script>
function clearCache() {
    const clearCacheBtn = document.getElementById('clearCacheBtn');
    
    if (!clearCacheBtn) return;
    
    // Disable button and show loading state
    const originalText = clearCacheBtn.innerHTML;
    clearCacheBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Clearing...';
    clearCacheBtn.style.pointerEvents = 'none';
    
    // Get CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
    
    // Submit request via AJAX
    fetch('{{ route("cache.clear") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({})
    })
    .then(response => response.json())
    .then(data => {
        // Reset button
        clearCacheBtn.innerHTML = originalText;
        clearCacheBtn.style.pointerEvents = 'auto';
        
        if (data.success) {
            // Show success message
            showNotification('success', data.message || 'Cache cleared successfully!');
            
            // Reload the page after a short delay
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            showNotification('error', data.message || 'Failed to clear cache.');
        }
    })
    .catch(error => {
        // Reset button
        clearCacheBtn.innerHTML = originalText;
        clearCacheBtn.style.pointerEvents = 'auto';
        
        showNotification('error', 'Failed to clear cache. Please try again.');
        console.error('Cache clear error:', error);
    });
}

// Simple notification function
function showNotification(type, message) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const alertHtml = `
        <div class="alert ${alertClass} alert-dismissible fade show position-fixed top-0 end-0 m-3" role="alert" style="z-index: 9999; min-width: 300px;">
            <strong>${type === 'success' ? 'Success!' : 'Error!'}</strong> ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', alertHtml);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        if (alerts.length > 0) {
            alerts[alerts.length - 1].remove();
        }
    }, 5000);
}
</script>

