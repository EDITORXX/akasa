@extends('layouts.app')

@section('title', 'Email Templates - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Email Template Management</h2>
                <a href="{{ route('admin.email-templates.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Create New Template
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
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Template Key</th>
                                    <th>Template Name</th>
                                    <th>Subject</th>
                                    <th>Variables</th>
                                    <th>Type</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($templates as $template)
                                    <tr>
                                        <td><code>{{ $template->template_key }}</code></td>
                                        <td><strong>{{ $template->template_name }}</strong></td>
                                        <td>{{ Str::limit($template->subject, 50) }}</td>
                                        <td>
                                            @if($template->variables)
                                                @foreach($template->variables as $variable)
                                                    <span class="badge bg-secondary">{{ $variable }}</span>
                                                @endforeach
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($template->is_system_template)
                                                <span class="badge bg-primary">System</span>
                                            @else
                                                <span class="badge bg-info">Custom</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('admin.email-templates.preview', $template->id) }}" class="btn btn-sm btn-info" title="Preview" target="_blank">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.email-templates.edit', $template->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                @if(!$template->is_system_template)
                                                    <form action="{{ route('admin.email-templates.destroy', $template->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this template?');">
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
                                        <td colspan="6" class="text-center text-muted">
                                            No templates found. <a href="{{ route('admin.email-templates.create') }}">Create your first template</a>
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

