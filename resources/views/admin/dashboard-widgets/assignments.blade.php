@extends('layouts.app')

@section('title', 'Dashboard Layout Assignments - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Dashboard Layout Assignments</h2>
                <div>
                    <a href="{{ route('admin.widgets.layout-designer') }}" class="btn btn-primary">
                        <i class="bi bi-palette"></i> Layout Designer
                    </a>
                    <a href="{{ route('admin.widgets.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Widgets
                    </a>
                </div>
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

            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> <strong>How it works:</strong> Assign dashboard layouts to specific roles or individual users. 
                User-specific assignments take precedence over role assignments. If no assignment exists, the default layout is used.
            </div>

            <!-- Assign to Roles Section -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-people"></i> Assign Layouts to Roles</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.widgets.assign-to-role') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">Role</label>
                                <select name="role" class="form-select" required>
                                    <option value="">Select Role</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role }}" 
                                                {{ old('role') === $role ? 'selected' : '' }}>
                                            {{ ucfirst($role) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Layout Template</label>
                                <select name="layout_id" class="form-select" required>
                                    <option value="">Select Layout</option>
                                    @foreach($layouts as $layout)
                                        <option value="{{ $layout->id }}" 
                                                {{ old('layout_id') == $layout->id ? 'selected' : '' }}>
                                            {{ $layout->layout_name }}
                                            @if($layout->is_default)
                                                (Default)
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-check-circle"></i> Assign
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Current Role Assignments -->
                    <hr>
                    <h6 class="mb-3">Current Role Assignments</h6>
                    @if($roleAssignments->isEmpty())
                        <p class="text-muted">No role assignments yet.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Role</th>
                                        <th>Layout</th>
                                        <th>Description</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($roles as $role)
                                        @php
                                            $assignment = $roleAssignments->get($role);
                                        @endphp
                                        @if($assignment)
                                            <tr>
                                                <td><span class="badge bg-primary">{{ ucfirst($roleKey) }}</span></td>
                                                <td>{{ $assignment->layout->layout_name }}</td>
                                                <td>{{ $assignment->layout->description ?? 'N/A' }}</td>
                                                <td>
                                                    <form action="{{ route('admin.widgets.remove-assignment') }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <input type="hidden" name="assignment_id" value="{{ $assignment->id }}">
                                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                            <i class="bi bi-x-circle"></i> Remove
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @else
                                            <tr>
                                                <td><span class="badge bg-secondary">{{ ucfirst($roleKey) }}</span></td>
                                                <td colspan="3" class="text-muted">No layout assigned (using default)</td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Assign to Users Section -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-person"></i> Assign Layouts to Individual Users</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.widgets.assign-to-user') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">User</label>
                                <select name="user_id" class="form-select" required>
                                    <option value="">Select User</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" 
                                                {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name ?? $user->username }} ({{ ucfirst($user->role) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Layout Template</label>
                                <select name="layout_id" class="form-select" required>
                                    <option value="">Select Layout</option>
                                    @foreach($layouts as $layout)
                                        <option value="{{ $layout->id }}" 
                                                {{ old('layout_id') == $layout->id ? 'selected' : '' }}>
                                            {{ $layout->layout_name }}
                                            @if($layout->is_default)
                                                (Default)
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-check-circle"></i> Assign
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Current User Assignments -->
                    <hr>
                    <h6 class="mb-3">Current User Assignments</h6>
                    @if($userAssignments->isEmpty())
                        <p class="text-muted">No user assignments yet.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Role</th>
                                        <th>Layout</th>
                                        <th>Description</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($userAssignments as $assignment)
                                        <tr>
                                            <td>{{ $assignment->user->name ?? $assignment->user->username }}</td>
                                            <td><span class="badge bg-info">{{ ucfirst($assignment->user->role) }}</span></td>
                                            <td>{{ $assignment->layout->layout_name }}</td>
                                            <td>{{ $assignment->layout->description ?? 'N/A' }}</td>
                                            <td>
                                                <form action="{{ route('admin.widgets.remove-assignment') }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="assignment_id" value="{{ $assignment->id }}">
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                        <i class="bi bi-x-circle"></i> Remove
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
