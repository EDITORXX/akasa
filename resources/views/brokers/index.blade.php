@extends('layouts.app')

@section('title', 'Brokers')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h1 class="h3 mb-0">Brokers</h1>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('brokers.create') }}" class="btn btn-primary">Add New Broker</a>
            @endif
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('brokers.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control" value="{{ $filters['search'] ?? '' }}" placeholder="Company Name, Contact, Email">
                </div>
                
                <div class="col-md-2">
                    <label class="form-label">Verification Status</label>
                    <select name="verification_status" class="form-select">
                        <option value="">All</option>
                        <option value="pending" {{ ($filters['verification_status'] ?? '') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="verified" {{ ($filters['verification_status'] ?? '') === 'verified' ? 'selected' : '' }}>Verified</option>
                        <option value="rejected" {{ ($filters['verification_status'] ?? '') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All</option>
                        <option value="active" {{ ($filters['status'] ?? '') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="suspended" {{ ($filters['status'] ?? '') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label">Registration Type</label>
                    <select name="registration_type" class="form-select">
                        <option value="">All</option>
                        <option value="firm" {{ ($filters['registration_type'] ?? '') === 'firm' ? 'selected' : '' }}>Firm</option>
                        <option value="individual" {{ ($filters['registration_type'] ?? '') === 'individual' ? 'selected' : '' }}>Individual</option>
                    </select>
                </div>

                @if(auth()->user()->isAdmin())
                <div class="col-md-2">
                    <label class="form-label">Manager</label>
                    <select name="manager_id" class="form-select">
                        <option value="">All Managers</option>
                        @foreach($managers as $manager)
                            <option value="{{ $manager->id }}" {{ ($filters['manager_id'] ?? '') == $manager->id ? 'selected' : '' }}>
                                {{ $manager->username }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif
                
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Brokers Table -->
    <div class="card">
        <div class="card-body">
            @if($brokers->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Company Name</th>
                                <th>Owner</th>
                                <th>Type</th>
                                <th>Contact</th>
                                <th>Email</th>
                                <th>Verification</th>
                                <th>Status</th>
                                <th>Manager</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($brokers as $broker)
                                <tr>
                                    <td>{{ $broker->id }}</td>
                                    <td>
                                        <strong>{{ $broker->company_name }}</strong>
                                        @if($broker->user)
                                            <br><small class="text-muted">✓ Login Active</small>
                                        @endif
                                    </td>
                                    <td>{{ $broker->owner_name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ ucfirst($broker->registration_type) }}</span>
                                    </td>
                                    <td>
                                        {{ $broker->contact_number }}
                                        @if($broker->alternate_number)
                                            <br><small class="text-muted">Alt: {{ $broker->alternate_number }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $broker->email ?? 'N/A' }}</td>
                                    <td>
                                        @if($broker->verification_status === 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($broker->verification_status === 'verified')
                                            <span class="badge bg-success">Verified</span>
                                        @else
                                            <span class="badge bg-danger">Rejected</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($broker->status === 'active')
                                            <span class="badge bg-success">Active</span>
                                        @elseif($broker->status === 'inactive')
                                            <span class="badge bg-secondary">Inactive</span>
                                        @else
                                            <span class="badge bg-danger">Suspended</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($broker->assignedManager)
                                            <span class="badge bg-primary">{{ $broker->assignedManager->username }}</span>
                                        @else
                                            <span class="text-muted">Not Assigned</span>
                                        @endif
                                    </td>
                                    <td>{{ $broker->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('brokers.show', $broker->id) }}" class="btn btn-sm btn-outline-primary" title="View">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            @if(auth()->user()->isAdmin())
                                                <a href="{{ route('brokers.edit', $broker->id) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                @if($broker->verification_status === 'pending')
                                                    <form action="{{ route('brokers.verify', $broker->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-success" title="Approve" onclick="return confirm('Approve this broker?')">
                                                            <i class="bi bi-check-circle"></i>
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('brokers.reject', $broker->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-danger" title="Reject" onclick="return confirm('Reject this broker?')">
                                                            <i class="bi bi-x-circle"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted text-center py-4">No brokers found.</p>
            @endif
        </div>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
@endpush
@endsection
