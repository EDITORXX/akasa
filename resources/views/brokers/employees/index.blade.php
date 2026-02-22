@extends('layouts.app')

@section('title', 'Channel Partner Employees')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h3 mb-0">Team Members</h1>
                <p class="text-muted mb-0">{{ $broker->company_name }}</p>
            </div>
            <a href="{{ route('brokers.employees.create', $broker->id) }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Add Employee
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('brokers.employees.index', $broker->id) }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control" value="{{ $filters['search'] ?? '' }}" placeholder="Name, Mobile, Email">
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All</option>
                        <option value="active" {{ ($filters['status'] ?? '') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ ($filters['status'] ?? '') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="suspended" {{ ($filters['status'] ?? '') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                </div>
                
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">Filter</button>
                    <a href="{{ route('brokers.employees.index', $broker->id) }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Employees Table -->
    <div class="card">
        <div class="card-body">
            @if($employees->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Mobile</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Total Leads</th>
                                <th>Last Login</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($employees as $employee)
                                <tr>
                                    <td>{{ $employee->id }}</td>
                                    <td>
                                        <strong>{{ $employee->employee_name }}</strong>
                                        @if($employee->user)
                                            <br><small class="text-muted">✓ Login Active</small>
                                        @endif
                                    </td>
                                    <td>{{ $employee->employee_number }}</td>
                                    <td>{{ $employee->email ?? 'N/A' }}</td>
                                    <td>
                                        @if($employee->status === 'active')
                                            <span class="badge bg-success">Active</span>
                                        @elseif($employee->status === 'inactive')
                                            <span class="badge bg-secondary">Inactive</span>
                                        @else
                                            <span class="badge bg-danger">Suspended</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('leads.index', ['employee_id' => $employee->id]) }}" class="text-decoration-none">
                                            {{ $employee->customers->count() }}
                                        </a>
                                    </td>
                                    <td>
                                        @if($employee->last_login_at)
                                            {{ $employee->last_login_at->diffForHumans() }}
                                        @else
                                            <span class="text-muted">Never</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('brokers.employees.show', [$broker->id, $employee->id]) }}" class="btn btn-sm btn-outline-primary" title="View">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-warning" title="Reset PIN" onclick="showResetPinModal({{ $employee->id }}, '{{ $employee->employee_name }}')">
                                                <i class="bi bi-key"></i>
                                            </button>
                                            @if($employee->status === 'active')
                                                <form action="{{ route('brokers.employees.deactivate', [$broker->id, $employee->id]) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Deactivate" onclick="return confirm('Deactivate this employee?')">
                                                        <i class="bi bi-x-circle"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('brokers.employees.activate', [$broker->id, $employee->id]) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Activate">
                                                        <i class="bi bi-check-circle"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted text-center py-4">No employees found. <a href="{{ route('brokers.employees.create', $broker->id) }}">Add your first employee</a></p>
            @endif
        </div>
    </div>
</div>

<!-- Reset PIN Modal -->
<div class="modal fade" id="resetPinModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reset PIN</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="resetPinForm" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Reset PIN for <strong id="employeeName"></strong>?</p>
                    <div class="mb-3">
                        <label class="form-label">New PIN (leave empty for auto-generate)</label>
                        <input type="text" name="new_pin" class="form-control" placeholder="4-10 characters" minlength="4" maxlength="10">
                        <small class="form-text text-muted">If empty, system will generate a secure PIN</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Reset PIN</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function showResetPinModal(employeeId, employeeName) {
    document.getElementById('employeeName').textContent = employeeName;
    document.getElementById('resetPinForm').action = '{{ route("brokers.employees.reset-pin", [$broker->id, ":id"]) }}'.replace(':id', employeeId);
    new bootstrap.Modal(document.getElementById('resetPinModal')).show();
}
</script>
@endpush

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
@endpush
@endsection
