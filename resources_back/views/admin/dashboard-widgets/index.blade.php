@extends('layouts.app')

@section('title', 'Dashboard Widgets - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Dashboard Widgets Configuration</h2>
                <div>
                    <a href="{{ route('admin.widgets.layout-designer') }}" class="btn btn-success me-2">
                        <i class="bi bi-grid-3x3-gap"></i> Layout Designer (Drag & Drop)
                    </a>
                    <a href="{{ route('admin.widgets.assignments') }}" class="btn btn-info me-2">
                        <i class="bi bi-diagram-3"></i> Layout Assignments
                    </a>
                    <a href="{{ route('admin.widgets.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Add New Widget
                    </a>
                </div>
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
                                    <th>Row</th>
                                    <th>Order</th>
                                    <th>Title</th>
                                    <th>Type</th>
                                    <th>Data Source</th>
                                    <th>Visible To</th>
                                    <th>Column Width</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($widgets as $widget)
                                    <tr>
                                        <td>
                                            <span class="badge bg-primary">Row {{ $widget->row_number }}</span>
                                            @if($widget->start_new_row)
                                                <br><small class="text-muted">New Row</small>
                                            @endif
                                        </td>
                                        <td>{{ $widget->display_order }}</td>
                                        <td>
                                            @if($widget->icon)
                                                <i class="{{ $widget->icon }}"></i>
                                            @endif
                                            {{ $widget->widget_title }}
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $widget->widget_type)) }}</span>
                                        </td>
                                        <td>{{ $widget->data_source }}</td>
                                        <td>
                                            @if($widget->visible_to_roles)
                                                {{ implode(', ', $widget->visible_to_roles) }}
                                            @else
                                                <span class="text-muted">All Roles</span>
                                            @endif
                                        </td>
                                        <td>{{ $widget->column_width }}/12</td>
                                        <td>
                                            @if($widget->is_enabled)
                                                <span class="badge bg-success">Enabled</span>
                                            @else
                                                <span class="badge bg-secondary">Disabled</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <form action="{{ route('admin.widgets.toggle', $widget->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm {{ $widget->is_enabled ? 'btn-warning' : 'btn-success' }}" title="{{ $widget->is_enabled ? 'Disable' : 'Enable' }}">
                                                        <i class="bi bi-{{ $widget->is_enabled ? 'eye-slash' : 'eye' }}"></i>
                                                    </button>
                                                </form>
                                                <a href="{{ route('admin.widgets.edit', $widget->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('admin.widgets.destroy', $widget->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this widget?');">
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
                                            No widgets configured. <a href="{{ route('admin.widgets.create') }}">Create your first widget</a>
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

