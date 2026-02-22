@extends('layouts.app')

@section('title', 'Users - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>
                    User Management
                    @if(auth()->user()->isSuperAdmin())
                        <span class="badge bg-danger ms-2">Super Admin View</span>
                    @else
                        <span class="text-muted">(CRM, Manager & Technical Support)</span>
                    @endif
                </h2>
                <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Add New User
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        <strong>Note:</strong> 
                        @if(auth()->user()->isSuperAdmin())
                            <strong>Super Admin</strong> can view and manage all users (Admin, Manager, CRM, Support). Channel Partner employees must be created by channel partners themselves from their own panel. Technical Support users need Support Access to be enabled from Settings → Support Access.
                        @else
                            CRM, Manager, and Technical Support users can be created here. Channel Partner employees must be created by channel partners themselves from their own panel. Technical Support users need Support Access to be enabled from Settings → Support Access.
                        @endif
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Username</th>
                                    <th>Phone Number</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Created By</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $user)
                                    <tr>
                                        <td>{{ $user->username }}</td>
                                        <td>{{ $user->phone_number }}</td>
                                        <td>{{ $user->email ?? '-' }}</td>
                                        <td>
                                            @php
                                                $roleColors = [
                                                    'super_admin' => 'danger',
                                                    'admin' => 'dark',
                                                    'crm' => 'info',
                                                    'manager' => 'warning',
                                                    'support' => 'primary'
                                                ];
                                                $roleNames = [
                                                    'super_admin' => 'Super Admin',
                                                    'admin' => 'Admin',
                                                    'crm' => 'CRM User',
                                                    'manager' => 'Manager',
                                                    'support' => 'Technical Support'
                                                ];
                                            @endphp
                                            <span class="badge bg-{{ $roleColors[$user->role] ?? 'secondary' }}">
                                                {{ $roleNames[$user->role] ?? strtoupper($user->role) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($user->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($user->assignedBy)
                                                {{ $user->assignedBy->username }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $user->created_at->format('Y-m-d H:i') }}</td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">
                                            No users found. <a href="{{ route('admin.users.create') }}">Create your first user</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($users->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $users->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

