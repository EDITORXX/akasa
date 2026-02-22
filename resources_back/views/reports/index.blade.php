@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h1 class="h3 mb-0">
                <i class="bi bi-file-earmark-text"></i> Reports
            </h1>
            <a href="{{ route('reports.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Create New Report
            </a>
        </div>
    </div>

    <!-- Pre-built Templates Section -->
    @if($reports->where('is_prebuilt', true)->count() > 0)
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-star-fill"></i> Pre-built Templates</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($reports->where('is_prebuilt', true) as $report)
                            <div class="col-md-4 mb-3">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h6 class="card-title">{{ $report->template_name }}</h6>
                                        @if($report->description)
                                            <p class="card-text small text-muted">{{ Str::limit($report->description, 100) }}</p>
                                        @endif
                                        <div class="d-flex gap-2 flex-wrap">
                                            <form action="{{ route('reports.run', $report->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" name="format" value="csv" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-filetype-csv"></i> CSV
                                                </button>
                                                <button type="submit" name="format" value="xlsx" class="btn btn-sm btn-outline-success">
                                                    <i class="bi bi-file-earmark-excel"></i> Excel
                                                </button>
                                                <button type="submit" name="format" value="pdf" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-file-earmark-pdf"></i> PDF
                                                </button>
                                            </form>
                                            @if(auth()->user()->isAdmin() || $report->created_by === auth()->id())
                                                <a href="{{ route('reports.edit', $report->id) }}" class="btn btn-sm btn-outline-secondary">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Custom Reports Section -->
    @if($reports->where('is_prebuilt', false)->count() > 0)
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-folder"></i> My Custom Reports</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Template Name</th>
                                    <th>Columns</th>
                                    <th>Visibility</th>
                                    <th>Last Run</th>
                                    <th>Created By</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reports->where('is_prebuilt', false) as $report)
                                    <tr>
                                        <td>
                                            <strong>{{ $report->template_name }}</strong>
                                            @if($report->description)
                                                <br><small class="text-muted">{{ Str::limit($report->description, 50) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ count($report->selected_columns) }} columns</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $report->visibility === 'private' ? 'secondary' : ($report->visibility === 'team' ? 'warning' : 'success') }}">
                                                {{ ucfirst($report->visibility) }}
                                            </span>
                                        </td>
                                        <td>
                                            {{ $report->last_run_at ? $report->last_run_at->diffForHumans() : 'Never' }}
                                        </td>
                                        <td>{{ $report->creator->username ?? 'N/A' }}</td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <form action="{{ route('reports.run', $report->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" name="format" value="{{ $report->default_format }}" class="btn btn-primary">
                                                        <i class="bi bi-play-fill"></i> Run
                                                    </button>
                                                </form>
                                                <a href="{{ route('reports.edit', $report->id) }}" class="btn btn-outline-secondary">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('reports.destroy', $report->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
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
    @endif

    @if($reports->count() === 0)
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-file-earmark-text" style="font-size: 48px; color: #ccc;"></i>
                <h5 class="mt-3">No Reports Available</h5>
                <p class="text-muted">Create your first report template to get started.</p>
                <a href="{{ route('reports.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Create New Report
                </a>
            </div>
        </div>
    @endif
</div>
@endsection

