@extends('layouts.app')

@section('title', 'Companies')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h1 class="h3 mb-0">Companies</h1>
            <a href="{{ route('companies.create') }}" class="btn btn-primary">Add New Company</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            @if($companies->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Contact</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($companies as $company)
                                <tr>
                                    <td>{{ $company->id }}</td>
                                    <td>{{ $company->name }}</td>
                                    <td>{{ $company->contact_number ?? 'N/A' }}</td>
                                    <td>{{ $company->email ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $company->is_active ? 'success' : 'secondary' }}">
                                            {{ $company->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('companies.show', $company->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                                        <a href="{{ route('companies.edit', $company->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted text-center">No companies found.</p>
            @endif
        </div>
    </div>
</div>
@endsection

