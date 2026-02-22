@extends('layouts.app')

@section('title', 'Import/Export Configuration')

@section('content')
<style>
    .import-export-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        border: 2px solid #e0e0e0;
    }
    .import-export-card:hover {
        border-color: #667eea;
    }
    .action-buttons {
        display: flex;
        gap: 10px;
        margin-top: 15px;
    }
</style>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0">
                <i class="bi bi-download me-2"></i>Import/Export Configuration
            </h1>
            <p class="text-muted mb-0">Export or import system configurations (Forms, Automations, Widgets)</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Form Configurations -->
    <div class="card import-export-card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="bi bi-file-earmark-text me-2"></i>Form Configurations
            </h5>
        </div>
        <div class="card-body">
            <p class="mb-3">Export or import form field configurations for customer and broker registration forms.</p>
            
            <div class="row">
                <div class="col-md-6">
                    <h6 class="mb-3">Export Forms</h6>
                    <form action="{{ route('support.import-export.export.forms') }}" method="GET" class="mb-3">
                        <div class="mb-3">
                            <label class="form-label">Form Type</label>
                            <select name="form_type" class="form-select">
                                <option value="all">All Forms</option>
                                <option value="customer_registration">Customer Registration</option>
                                <option value="broker_registration">Channel Partner Registration</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-download me-2"></i>Export Forms
                        </button>
                    </form>
                </div>
                
                <div class="col-md-6">
                    <h6 class="mb-3">Import Forms</h6>
                    <form action="{{ route('support.import-export.import.forms') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Import File (JSON)</label>
                            <input type="file" name="file" class="form-control" accept=".json" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Import Mode</label>
                            <select name="mode" class="form-select" required>
                                <option value="merge">Merge (Add/Update existing)</option>
                                <option value="replace">Replace (Delete existing and import new)</option>
                            </select>
                            <small class="form-text text-muted">
                                <strong>Merge:</strong> Updates existing forms and adds new ones.<br>
                                <strong>Replace:</strong> Deletes all forms of the same type and imports from file.
                            </small>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-upload me-2"></i>Import Forms
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Email Automations -->
    <div class="card import-export-card">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">
                <i class="bi bi-envelope me-2"></i>Email Automations
            </h5>
        </div>
        <div class="card-body">
            <p class="mb-3">Export or import email automation configurations (triggers, templates, recipients).</p>
            
            <div class="row">
                <div class="col-md-6">
                    <h6 class="mb-3">Export Automations</h6>
                    <p class="text-muted">Export all email automation configurations to a JSON file.</p>
                    <form action="{{ route('support.import-export.export.automations') }}" method="GET">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-download me-2"></i>Export Automations
                        </button>
                    </form>
                </div>
                
                <div class="col-md-6">
                    <h6 class="mb-3">Import Automations</h6>
                    <form action="{{ route('support.import-export.import.automations') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Import File (JSON)</label>
                            <input type="file" name="file" class="form-control" accept=".json" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Import Mode</label>
                            <select name="mode" class="form-select" required>
                                <option value="merge">Merge (Add/Update existing)</option>
                                <option value="replace">Replace (Delete non-system automations and import new)</option>
                            </select>
                            <small class="form-text text-muted">
                                <strong>Note:</strong> System automations are never deleted, only custom automations are affected.
                            </small>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-upload me-2"></i>Import Automations
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Dashboard Widgets -->
    <div class="card import-export-card">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">
                <i class="bi bi-grid-3x3-gap me-2"></i>Dashboard Widgets
            </h5>
        </div>
        <div class="card-body">
            <p class="mb-3">Export or import dashboard widget configurations (charts, cards, layouts).</p>
            
            <div class="row">
                <div class="col-md-6">
                    <h6 class="mb-3">Export Widgets</h6>
                    <p class="text-muted">Export all dashboard widget configurations to a JSON file.</p>
                    <form action="{{ route('support.import-export.export.widgets') }}" method="GET">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-download me-2"></i>Export Widgets
                        </button>
                    </form>
                </div>
                
                <div class="col-md-6">
                    <h6 class="mb-3">Import Widgets</h6>
                    <form action="{{ route('support.import-export.import.widgets') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Import File (JSON)</label>
                            <input type="file" name="file" class="form-control" accept=".json" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Import Mode</label>
                            <select name="mode" class="form-select" required>
                                <option value="merge">Merge (Add/Update existing)</option>
                                <option value="replace">Replace (Delete all and import from file)</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-upload me-2"></i>Import Widgets
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Information Card -->
    <div class="card">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0">
                <i class="bi bi-info-circle me-2"></i>Important Notes
            </h5>
        </div>
        <div class="card-body">
            <ul class="list-unstyled mb-0">
                <li class="mb-2">
                    <i class="bi bi-check-circle text-success me-2"></i>
                    <strong>Export Format:</strong> All exports are in JSON format for easy editing and version control.
                </li>
                <li class="mb-2">
                    <i class="bi bi-check-circle text-success me-2"></i>
                    <strong>Import Modes:</strong>
                    <ul>
                        <li><strong>Merge:</strong> Updates existing configurations and adds new ones. Safe for incremental updates.</li>
                        <li><strong>Replace:</strong> Deletes existing configurations and imports new ones. Use with caution.</li>
                    </ul>
                </li>
                <li class="mb-2">
                    <i class="bi bi-exclamation-triangle text-warning me-2"></i>
                    <strong>Backup:</strong> Always export your current configurations before importing new ones to prevent data loss.
                </li>
                <li class="mb-2">
                    <i class="bi bi-shield-check text-info me-2"></i>
                    <strong>System Configurations:</strong> System automations are protected and cannot be deleted during import.
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection

