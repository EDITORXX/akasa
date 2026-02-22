@extends('layouts.app')

@section('title', 'Email Automations - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Email Automation Management</h2>
                <a href="{{ route('admin.email-automations.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Create New Automation
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Automation Name</th>
                                    <th>Trigger Type</th>
                                    <th>Email Template</th>
                                    <th>Recipients</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Priority</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($automations as $automation)
                                    <tr>
                                        <td>
                                            <strong>{{ $automation->automation_name }}</strong>
                                            @if($automation->description)
                                                <br><small class="text-muted">{{ $automation->description }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                {{ ucfirst(str_replace('_', ' ', $automation->trigger_type)) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($automation->emailTemplate)
                                                {{ $automation->emailTemplate->template_name }}
                                            @else
                                                <span class="text-muted">Template not found</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($automation->recipients)
                                                {{ implode(', ', $automation->recipients) }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($automation->is_system_automation)
                                                <span class="badge bg-primary">System</span>
                                            @else
                                                <span class="badge bg-info">Custom</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($automation->is_enabled)
                                                <span class="badge bg-success">Enabled</span>
                                            @else
                                                <span class="badge bg-secondary">Disabled</span>
                                            @endif
                                        </td>
                                        <td>{{ $automation->priority }}</td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('admin.email-automations.preview', $automation->id) }}" class="btn btn-sm btn-info" title="Preview" target="_blank">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <form action="{{ route('admin.email-automations.toggle', $automation->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm {{ $automation->is_enabled ? 'btn-warning' : 'btn-success' }}" title="{{ $automation->is_enabled ? 'Disable' : 'Enable' }}">
                                                        <i class="bi bi-{{ $automation->is_enabled ? 'eye-slash' : 'eye' }}"></i>
                                                    </button>
                                                </form>
                                                <a href="{{ route('admin.email-automations.edit', $automation->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                @if(!$automation->is_system_automation)
                                                    <form action="{{ route('admin.email-automations.duplicate', $automation->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-secondary" title="Duplicate">
                                                            <i class="bi bi-files"></i>
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('admin.email-automations.destroy', $automation->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this automation?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">
                                            No automations configured. <a href="{{ route('admin.email-automations.create') }}">Create your first automation</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

