@extends('layouts.app')

@section('title', 'System Update - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-arrow-up-circle me-2"></i>System Update</h2>
                <a href="{{ route('dashboard.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Dashboard
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error') || $errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i> 
                    {{ session('error') ?? $errors->first() }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="bi bi-cloud-upload me-2"></i>Upload Update Package</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i>
                                <strong>Important:</strong> Before updating, make sure you have a full backup. The system will create an automatic backup, but manual backup is recommended.
                            </div>

                            <form method="POST" action="{{ route('admin.update.apply') }}" id="updateForm" enctype="multipart/form-data">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label">Update ZIP File <span class="text-danger">*</span></label>
                                    <input type="file" name="update_file" class="form-control @error('update_file') is-invalid @enderror" 
                                           accept=".zip" required>
                                    @error('update_file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Maximum file size: 100MB. ZIP file should contain updated project files.</small>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        <input type="checkbox" name="include_vendor" value="1" class="form-check-input" id="include_vendor">
                                        <label class="form-check-label" for="include_vendor">
                                            <strong>Include vendor folder in backup</strong>
                                        </label>
                                    </div>
                                    <small class="text-muted">If checked, vendor folder will be included in backup. Otherwise, run <code>composer install</code> after update.</small>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        <input type="checkbox" name="confirm" value="1" class="form-check-input" id="confirm" required>
                                        <label class="form-check-label" for="confirm">
                                            <strong>I confirm that I have a backup and want to proceed with the update</strong> <span class="text-danger">*</span>
                                        </label>
                                    </div>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary" id="updateBtn">
                                        <i class="bi bi-upload me-2"></i>Apply Update
                                    </button>
                                    <button type="button" class="btn btn-outline-info" onclick="showPreviewForm()">
                                        <i class="bi bi-eye me-2"></i>Preview Update (Dry Run)
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Update Instructions</h5>
                        </div>
                        <div class="card-body">
                            <ol class="mb-0">
                                <li class="mb-2">Create a full backup of your database and files</li>
                                <li class="mb-2">Download the update ZIP file</li>
                                <li class="mb-2">Upload the ZIP file using the form</li>
                                <li class="mb-2">Review the changes (dry-run mode)</li>
                                <li class="mb-2">Confirm and apply the update</li>
                                <li class="mb-2">Verify your application is working</li>
                            </ol>
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header bg-warning">
                            <h5 class="mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Safety Tips</h5>
                        </div>
                        <div class="card-body">
                            <ul class="mb-0">
                                <li>Always backup before updating</li>
                                <li>Test on staging first</li>
                                <li>Check update logs after completion</li>
                                <li>Verify all features after update</li>
                            </ul>
                        </div>
                    </div>

                    @php
                        $updateLogPath = storage_path('updates.log');
                        $logExists = file_exists($updateLogPath);
                    @endphp
                    @if($logExists)
                    <div class="card mt-3">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Recent Updates</h5>
                        </div>
                        <div class="card-body">
                            @php
                                $logLines = file($updateLogPath);
                                $logLines = array_slice(array_reverse($logLines), 0, 5);
                            @endphp
                            @foreach($logLines as $line)
                                @php
                                    $log = json_decode($line, true);
                                @endphp
                                @if($log)
                                    <div class="mb-2">
                                        <small class="text-muted">{{ $log['date'] ?? 'Unknown' }}</small><br>
                                        <strong>{{ $log['data']['files_changed'] ?? 0 }} files changed</strong>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Show loading state on form submit
    document.getElementById('updateForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('updateBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Updating...';
        
        if (!confirm('Are you sure you want to proceed with the update? Make sure you have a backup.')) {
            e.preventDefault();
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-upload me-2"></i>Apply Update';
        }
    });
</script>
@endsection

