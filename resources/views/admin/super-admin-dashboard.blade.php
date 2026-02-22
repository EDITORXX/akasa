@extends('layouts.app')

@section('title', 'Super Admin Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="mb-1">
                        <i class="bi bi-shield-check text-danger"></i> Super Admin Dashboard
                    </h1>
                    <p class="text-muted mb-0">Master Control Center - Full System Access</p>
                </div>
                <div>
                    <span class="badge bg-danger px-3 py-2" style="font-size: 14px;">
                        <i class="bi bi-star-fill"></i> Super Admin Mode
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Date Filter -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" action="{{ route('super-admin.dashboard') }}" class="row align-items-end">
                        <div class="col-md-3 mb-2">
                            <label class="form-label">Filter Period</label>
                            <select name="filter" class="form-select" onchange="this.form.submit()">
                                <option value="all" {{ (request('filter', 'all') === 'all') ? 'selected' : '' }}>All Time</option>
                                <option value="week" {{ (request('filter') === 'week') ? 'selected' : '' }}>This Week</option>
                                <option value="month" {{ (request('filter') === 'month') ? 'selected' : '' }}>This Month</option>
                                <option value="year" {{ (request('filter') === 'year') ? 'selected' : '' }}>This Year</option>
                                <option value="custom" {{ (request('filter') === 'custom') ? 'selected' : '' }}>Custom Range</option>
                            </select>
                        </div>
                        @if(request('filter') === 'custom')
                        <div class="col-md-3 mb-2">
                            <label class="form-label">Start Date</label>
                            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                        </div>
                        <div class="col-md-3 mb-2">
                            <button type="submit" class="btn btn-primary w-100">Apply</button>
                        </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- System Statistics -->
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="mb-3"><i class="bi bi-graph-up"></i> System Statistics</h3>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card border-primary">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Total Leads</h6>
                    <h2 class="mb-0 text-primary">{{ number_format($stats['total_leads']) }}</h2>
                    <small class="text-muted">All time</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card border-success">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Total Customers</h6>
                    <h2 class="mb-0 text-success">{{ number_format($stats['total_customers']) }}</h2>
                    <small class="text-muted">Unique customers</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card border-info">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Total Channel Partners</h6>
                    <h2 class="mb-0 text-info">{{ number_format($stats['total_brokers']) }}</h2>
                    <small class="text-muted">{{ $stats['verified_brokers'] }} verified</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card border-warning">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Locked Leads</h6>
                    <h2 class="mb-0 text-warning">{{ number_format($stats['locked_leads']) }}</h2>
                    <small class="text-muted">Active locks</small>
                </div>
            </div>
        </div>
    </div>

    <!-- User Management Statistics -->
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="mb-3"><i class="bi bi-people"></i> User Management</h3>
        </div>
        
        <div class="col-md-2 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-2">Total Users</h6>
                    <h3 class="mb-0">{{ $userStats['total_users'] }}</h3>
                    <small class="text-success">{{ $userStats['active_users'] }} active</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-2 mb-3">
            <div class="card border-danger">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-2">Super Admins</h6>
                    <h3 class="mb-0 text-danger">{{ $userStats['super_admins'] }}</h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-2 mb-3">
            <div class="card border-dark">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-2">Admins</h6>
                    <h3 class="mb-0">{{ $userStats['admins'] }}</h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-2 mb-3">
            <div class="card border-warning">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-2">Managers</h6>
                    <h3 class="mb-0">{{ $userStats['managers'] }}</h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-2 mb-3">
            <div class="card border-info">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-2">CRM Users</h6>
                    <h3 class="mb-0">{{ $userStats['crm_users'] }}</h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-2 mb-3">
            <div class="card border-primary">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-2">Support</h6>
                    <h3 class="mb-0">{{ $userStats['support_users'] }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <!-- Support Access Status -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-headset"></i> Support Access Status</h5>
                </div>
                <div class="card-body">
                    @if($supportAccess)
                        @if($supportAccess['is_active'])
                            <div class="alert alert-success">
                                <i class="bi bi-check-circle"></i> <strong>Active</strong>
                                @if($supportAccess['remaining_days'] !== null)
                                    <br><small>{{ $supportAccess['remaining_days'] }} days remaining</small>
                                @endif
                            </div>
                            <p><strong>Access Period:</strong><br>
                            From: {{ $supportAccess['start_date']->format('M d, Y H:i') }}<br>
                            To: {{ $supportAccess['end_date']->format('M d, Y H:i') }}</p>
                            <p><strong>Allowed Modules:</strong> {{ count($supportAccess['allowed_modules']) }}</p>
                        @else
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle"></i> <strong>Disabled</strong>
                            </div>
                        @endif
                    @else
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> Support Access not configured
                        </div>
                    @endif
                    <a href="{{ route('admin.support-access.index') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-gear"></i> Manage Support Access
                    </a>
                </div>
            </div>
        </div>

        <!-- System Health -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-heart-pulse"></i> System Health</h5>
                </div>
                <div class="card-body">
                    @foreach($systemHealth as $check => $status)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>{{ ucwords(str_replace('_', ' ', $check)) }}</span>
                            <span class="badge bg-{{ $status['status'] === 'ok' ? 'success' : ($status['status'] === 'warning' ? 'warning' : 'danger') }}">
                                {{ $status['message'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Role Access Overview -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-shield-lock"></i> Role Access Overview</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Role</th>
                                    <th>Login Enabled</th>
                                    <th>Allowed Modules</th>
                                    <th>Total Users</th>
                                    <th>Active Users</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($roleAccess as $role => $config)
                                    <tr>
                                        <td><strong>{{ ucfirst($role) }}</strong></td>
                                        <td>
                                            @if($config['login_enabled'])
                                                <span class="badge bg-success">Enabled</span>
                                            @else
                                                <span class="badge bg-danger">Disabled</span>
                                            @endif
                                        </td>
                                        <td>{{ count($config['allowed_modules']) }}</td>
                                        <td>{{ $config['user_count'] }}</td>
                                        <td>{{ $config['active_users'] }}</td>
                                        <td>
                                            <a href="{{ route('admin.role-access.index') }}" class="btn btn-sm btn-primary">
                                                <i class="bi bi-gear"></i> Manage
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Security Alerts -->
    @if(count($securityAlerts) > 0)
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-warning">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Security Alerts</h5>
                </div>
                <div class="card-body">
                    @foreach($securityAlerts as $alert)
                        <div class="alert alert-{{ $alert['type'] }} mb-2">
                            <strong>{{ $alert['title'] }}</strong><br>
                            {{ $alert['message'] }}
                            @if(isset($alert['action']))
                                <br><a href="{{ $alert['action'] }}" class="btn btn-sm btn-outline-{{ $alert['type'] }} mt-2">View Details</a>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Recent Admin Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Admin Actions</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Time</th>
                                    <th>User</th>
                                    <th>Action</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentActions as $action)
                                    <tr>
                                        <td>{{ $action->created_at->format('M d, Y H:i') }}</td>
                                        <td>{{ $action->user->username ?? 'System' }}</td>
                                        <td><span class="badge bg-secondary">{{ $action->action_type }}</span></td>
                                        <td>{{ Str::limit($action->description ?? 'N/A', 60) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No recent actions</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="text-end mt-3">
                        <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-list"></i> View All Activity Logs
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Database Backup Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-primary">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-database"></i> Database Backup</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="mb-3">Create Backup</h6>
                            <p class="text-muted">Create a local backup of the entire database. Backup files are stored in <code>storage/app/backups/</code></p>
                            
                            <form method="POST" action="{{ route('super-admin.database-backup.create') }}" id="backupForm">
                                @csrf
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary" id="backupBtn">
                                        <i class="bi bi-download"></i> Create Database Backup
                                    </button>
                                    <a href="{{ route('super-admin.database-backup.create', ['download' => '1']) }}" class="btn btn-success" id="backupAndDownloadBtn" onclick="event.preventDefault(); document.getElementById('backupForm').action = '{{ route('super-admin.database-backup.create', ['download' => '1']) }}'; document.getElementById('backupForm').submit();">
                                        <i class="bi bi-cloud-download"></i> Backup & Download
                                    </a>
                                </div>
                            </form>
                            
                            @if(session('success') && str_contains(session('success'), 'backup'))
                                <div class="alert alert-success mt-3">
                                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                                </div>
                            @endif
                            
                            @if(session('error'))
                                <div class="alert alert-danger mt-3">
                                    <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
                                </div>
                            @endif
                        </div>
                        
                        <div class="col-md-6">
                            <h6 class="mb-3">Recent Backups</h6>
                            <div id="backupList">
                                <div class="text-center text-muted py-3">
                                    <i class="bi bi-hourglass-split"></i> Loading backups...
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="mb-3"><i class="bi bi-lightning"></i> Quick Actions</h3>
        </div>
        
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.users.index') }}" class="text-decoration-none">
                <div class="card h-100 hover-shadow">
                    <div class="card-body text-center">
                        <i class="bi bi-people fs-1 text-primary"></i>
                        <h5 class="mt-2">Manage Users</h5>
                        <p class="text-muted small mb-0">Create, edit, and manage all users</p>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.role-access.index') }}" class="text-decoration-none">
                <div class="card h-100 hover-shadow">
                    <div class="card-body text-center">
                        <i class="bi bi-shield-check fs-1 text-success"></i>
                        <h5 class="mt-2">Role Access</h5>
                        <p class="text-muted small mb-0">Configure role permissions</p>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.support-access.index') }}" class="text-decoration-none">
                <div class="card h-100 hover-shadow">
                    <div class="card-body text-center">
                        <i class="bi bi-headset fs-1 text-info"></i>
                        <h5 class="mt-2">Support Access</h5>
                        <p class="text-muted small mb-0">Manage technical support access</p>
                    </div>
                </div>
            </a>
        </div>
        
        <div class="col-md-3 mb-3">
            <a href="{{ route('admin.activity-logs.index') }}" class="text-decoration-none">
                <div class="card h-100 hover-shadow">
                    <div class="card-body text-center">
                        <i class="bi bi-clock-history fs-1 text-warning"></i>
                        <h5 class="mt-2">Activity Logs</h5>
                        <p class="text-muted small mb-0">View system activity logs</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
    
    <!-- Admin Permissions Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-danger">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="bi bi-shield-lock"></i> Admin Permissions Configuration</h5>
                </div>
                <div class="card-body">
                    <p class="mb-3">Configure which sections and features Admin users can access. This allows you to granularly control Admin access on a per-section and per-feature basis.</p>
                    
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <h6>Available Sections:</h6>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-check-circle text-success"></i> Lock-In Configuration</li>
                                <li><i class="bi bi-check-circle text-success"></i> Duplicate Notification Settings</li>
                                <li><i class="bi bi-check-circle text-success"></i> Color Settings</li>
                                <li><i class="bi bi-check-circle text-success"></i> User Management</li>
                                <li><i class="bi bi-check-circle text-success"></i> General Settings</li>
                                <li><i class="bi bi-check-circle text-success"></i> Form Configuration</li>
                                <li><i class="bi bi-check-circle text-success"></i> Email Automations & Templates</li>
                                <li><i class="bi bi-check-circle text-success"></i> Activity Logs</li>
                                <li><i class="bi bi-check-circle text-success"></i> Support Access Management</li>
                                <li><i class="bi bi-check-circle text-success"></i> Role Access Management</li>
                            </ul>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('super-admin.admin-permissions.index') }}" class="btn btn-danger btn-lg w-100">
                                <i class="bi bi-gear"></i> Configure Admin Permissions
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.hover-shadow {
    transition: transform 0.2s, box-shadow 0.2s;
}

.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
</style>

<script>
// Get CSRF token
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

// Load backup list on page load
document.addEventListener('DOMContentLoaded', function() {
    loadBackupList();
    
    // Show loading state on backup form submit
    document.getElementById('backupForm').addEventListener('submit', function() {
        const btn = document.getElementById('backupBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Creating Backup...';
    });
});

function loadBackupList() {
    fetch('{{ route('super-admin.database-backup.list') }}')
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('backupList');
            
            if (data.backups.length === 0) {
                container.innerHTML = '<div class="text-center text-muted py-3"><i class="bi bi-inbox"></i> No backups found</div>';
                return;
            }
            
            let html = '<div class="list-group">';
            data.backups.slice(0, 5).forEach(function(backup) {
                html += `
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">${backup.filename}</h6>
                                <small class="text-muted">${backup.size} • ${backup.created_at}</small>
                            </div>
                            <div class="btn-group btn-group-sm">
                                <a href="${backup.download_url}" class="btn btn-outline-primary" title="Download">
                                    <i class="bi bi-download"></i>
                                </a>
                                <button onclick="deleteBackup('${backup.filename}')" class="btn btn-outline-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
            
            if (data.backups.length > 5) {
                html += `<div class="text-center mt-2"><small class="text-muted">Showing 5 of ${data.backups.length} backups</small></div>`;
            }
            
            container.innerHTML = html;
        })
        .catch(error => {
            document.getElementById('backupList').innerHTML = '<div class="text-center text-danger py-3"><i class="bi bi-exclamation-circle"></i> Error loading backups</div>';
        });
}

function deleteBackup(filename) {
    if (!confirm('Are you sure you want to delete this backup: ' + filename + '?')) {
        return;
    }
    
    // Encode filename for URL (handle special characters)
    const encodedFilename = encodeURIComponent(filename);
    // Build URL using base route pattern
    const deleteUrl = '{{ url('/') }}/super-admin/database-backup/delete/' + encodedFilename;
    
    fetch(deleteUrl, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadBackupList();
            // Show success message
            const alert = document.createElement('div');
            alert.className = 'alert alert-success alert-dismissible fade show mt-3';
            alert.innerHTML = '<i class="bi bi-check-circle"></i> ' + data.message + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
            document.querySelector('.card-body').insertBefore(alert, document.querySelector('.card-body').firstChild);
        } else {
            alert('Error: ' + (data.message || 'Failed to delete backup'));
        }
    })
    .catch(error => {
        alert('Error deleting backup: ' + error.message);
    });
}
</script>
@endsection

