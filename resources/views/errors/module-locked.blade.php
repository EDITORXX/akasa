@extends('layouts.app')

@section('title', 'Module Locked')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center align-items-center" style="min-height: 70vh;">
        <div class="col-md-6">
            <div class="card text-center">
                <div class="card-body py-5">
                    <div class="mb-4">
                        <i class="bi bi-shield-x" style="font-size: 80px; color: #dc3545;"></i>
                    </div>
                    <h2 class="mb-3">Module Locked</h2>
                    <p class="text-muted mb-4">
                        You do not have access to this module. Please contact your administrator if you need access.
                    </p>
                    <a href="{{ route('dashboard.index') }}" class="btn btn-primary">
                        <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

