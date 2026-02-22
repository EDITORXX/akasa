@extends('layouts.app')

@section('title', 'System Updater')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><i class="bi bi-arrow-repeat me-2"></i>System Updater</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="bi bi-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show">
                            <strong><i class="bi bi-exclamation-triangle"></i> Update Failed:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="bi bi-info-circle me-2"></i>Current Version</h5>
                                    <p class="card-text">
                                        <strong>Version:</strong> {{ $currentVersion }}<br>
                                        <strong>Last Updated:</strong> {{ isset($updateHistory[0]) ? $updateHistory[0]['updated_at'] : 'N/A' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="bi bi-upload me-2"></i>Upload Update</h5>
                                    <form method="POST" action="{{ route('updater.update') }}" enctype="multipart/form-data">
                                        @csrf
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Update ZIP File <span class="text-danger">*</span></label>
                                            <input type="file" name="update_file" class="form-control @error('update_file') is-invalid @enderror" 
                                                   accept=".zip" required>
                                            @error('update_file')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="text-muted">Upload a ZIP file containing updated files (max 100MB)</small>
                                        </div>

                                        <div class="mb-3 form-check">
                                            <input type="checkbox" name="backup_database" class="form-check-input" id="backup_database" checked>
                                            <label class="form-check-label" for="backup_database">
                                                Create database backup before update (Recommended)
                                            </label>
                                        </div>

                                        <button type="submit" class="btn btn-primary" id="updateBtn">
                                            <i class="bi bi-upload me-2"></i>Upload and Update
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h5><i class="bi bi-clock-history me-2"></i>Update History</h5>
                        @if(empty($updateHistory))
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> No update history available.
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Filename</th>
                                            <th>Version</th>
                                            <th>Updated By</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($updateHistory as $update)
                                            <tr>
                                                <td>{{ $update['updated_at'] }}</td>
                                                <td>{{ $update['filename'] }}</td>
                                                <td>{{ $update['version'] ?? 'N/A' }}</td>
                                                <td>
                                                    @php
                                                        $user = \App\Models\User::find($update['updated_by'] ?? null);
                                                    @endphp
                                                    {{ $user ? $user->name : 'Unknown' }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>

                    <div class="alert alert-warning mt-4">
                        <i class="bi bi-exclamation-triangle"></i> <strong>Important:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Always create a backup before updating</li>
                            <li>Ensure the ZIP file contains the correct file structure</li>
                            <li>Do not close this page during the update process</li>
                            <li>The update process may take several minutes</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelector('form').addEventListener('submit', function(e) {
        const btn = document.getElementById('updateBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Updating...';
    });
</script>
@endsection
