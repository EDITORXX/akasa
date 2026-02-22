@extends('layouts.app')

@section('title', 'Update Preview - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-eye me-2"></i>Update Preview (Dry Run)</h2>
                <a href="{{ route('admin.update.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>

            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Preview Update: {{ $filename ?? 'update.zip' }}</h5>
                </div>
                <div class="card-body">
                    @if(isset($preview))
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body text-center">
                                        <h3>{{ $preview['total_files'] ?? 0 }}</h3>
                                        <p class="mb-0">Total Files</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <h3>{{ $preview['new_files'] ?? 0 }}</h3>
                                        <p class="mb-0">New Files</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body text-center">
                                        <h3>{{ $preview['updated_files'] ?? 0 }}</h3>
                                        <p class="mb-0">Updated Files</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-{{ ($preview['has_migrations'] ?? false) ? 'info' : 'secondary' }} text-white">
                                    <div class="card-body text-center">
                                        <h3><i class="bi bi-{{ ($preview['has_migrations'] ?? false) ? 'check' : 'x' }}"></i></h3>
                                        <p class="mb-0">Migrations</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($preview['has_migrations'] ?? false)
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> This update contains database migrations. They will run automatically when you apply the update.
                            </div>
                        @endif

                        <h5 class="mb-3">Files to be Changed:</h5>
                        <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                            <table class="table table-sm table-hover">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th width="60%">File Path</th>
                                        <th width="15%">Status</th>
                                        <th width="15%">Size</th>
                                        <th width="10%">Type</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($preview['files'] ?? [] as $file)
                                        <tr>
                                            <td><code>{{ $file['path'] }}</code></td>
                                            <td>
                                                @if($file['is_new'] ?? false)
                                                    <span class="badge bg-success">New</span>
                                                @else
                                                    <span class="badge bg-warning">Update</span>
                                                @endif
                                            </td>
                                            <td>{{ number_format(($file['size'] ?? 0) / 1024, 2) }} KB</td>
                                            <td>
                                                @if(strpos($file['path'], 'migrations/') !== false)
                                                    <span class="badge bg-info">Migration</span>
                                                @elseif(strpos($file['path'], 'vendor/') !== false)
                                                    <span class="badge bg-secondary">Vendor</span>
                                                @else
                                                    <span class="badge bg-primary">App</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="alert alert-warning mt-4">
                            <i class="bi bi-exclamation-triangle"></i>
                            <strong>Dry Run Mode:</strong> This is a preview only. No changes have been made. To apply the update, go back and use the "Apply Update" form.
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.update.index') }}" class="btn btn-primary">
                                <i class="bi bi-arrow-left me-2"></i>Back to Update
                            </a>
                            @if(isset($preview) && isset($filename))
                            <form method="POST" action="{{ route('admin.update.apply') }}" enctype="multipart/form-data" class="d-inline" onsubmit="return confirm('Are you sure you want to apply this update? Make sure you have a backup.')">
                                @csrf
                                <input type="hidden" name="update_file_name" value="{{ $filename }}">
                                <input type="hidden" name="confirm" value="1">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle me-2"></i>Apply This Update
                                </button>
                            </form>
                            @endif
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle"></i> No preview data available.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

